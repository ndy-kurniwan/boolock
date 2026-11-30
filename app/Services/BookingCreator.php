<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Court;
use App\Models\OperatingHour;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingCreator
{
    /**
     * Create a booking after checking the court's schedule and existing reservations.
     *
     * @param  array{court_id: int, booking_date: string, start_time: string, duration: int, notes?: ?string}  $data
     */
    public function create(User $user, array $data): Booking
    {
        return DB::transaction(function () use ($user, $data): Booking {
            $court = Court::query()->lockForUpdate()->findOrFail($data['court_id']);

            if ($court->status !== 'available') {
                throw ValidationException::withMessages([
                    'court_id' => 'Lapangan tidak tersedia untuk pemesanan.',
                ]);
            }

            $date = CarbonImmutable::parse($data['booking_date']);

            if ($date->startOfDay()->isBefore(today())) {
                throw ValidationException::withMessages([
                    'booking_date' => 'Tanggal pemesanan tidak boleh sudah lewat.',
                ]);
            }

            $operatingHour = OperatingHour::query()
                ->where('court_id', $court->getKey())
                ->where('day_of_week', $date->dayOfWeek)
                ->lockForUpdate()
                ->first();

            if ($operatingHour === null || $operatingHour->is_closed) {
                throw ValidationException::withMessages([
                    'booking_date' => 'Lapangan tutup pada hari yang dipilih.',
                ]);
            }

            $start = CarbonImmutable::parse($data['start_time']);
            $end = $start->addHours($data['duration']);
            $opening = CarbonImmutable::parse($operatingHour->open_time);
            $closing = CarbonImmutable::parse($operatingHour->close_time);

            $bookingStart = CarbonImmutable::parse($date->toDateString().' '.$start->format('H:i:s'));

            if ($bookingStart->isBefore(now())) {
                throw ValidationException::withMessages([
                    'start_time' => 'Waktu pemesanan tidak boleh sudah lewat.',
                ]);
            }

            if ($start->lt($opening) || $end->gt($closing) || $end->toDateString() !== $start->toDateString()) {
                throw ValidationException::withMessages([
                    'start_time' => 'Waktu pemesanan harus berada dalam jam operasional lapangan.',
                ]);
            }

            $hasConflict = Booking::query()
                ->where('court_id', $court->getKey())
                ->whereDate('booking_date', $date->toDateString())
                ->whereNotIn('status', ['cancelled', 'expired'])
                ->where('start_time', '<', $end->format('H:i:s'))
                ->where('end_time', '>', $start->format('H:i:s'))
                ->exists();

            if ($hasConflict) {
                throw ValidationException::withMessages([
                    'start_time' => 'Jadwal tersebut bertabrakan dengan pemesanan lain.',
                ]);
            }

            do {
                $bookingCode = 'BK-'.Str::upper(Str::random(8));
            } while (Booking::query()->where('booking_code', $bookingCode)->exists());

            $hourlyCents = (int) round((float) $court->price_per_hour * 100);

            return Booking::create([
                'booking_code' => $bookingCode,
                'user_id' => $user->getKey(),
                'court_id' => $court->getKey(),
                'booking_date' => $date->toDateString(),
                'start_time' => $start->format('H:i:s'),
                'end_time' => $end->format('H:i:s'),
                'duration' => $data['duration'],
                'total_price' => number_format($hourlyCents * $data['duration'] / 100, 2, '.', ''),
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,
            ]);
        }, 3);
    }
}
