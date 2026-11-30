<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class PaymentController extends Controller
{
    public function store(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->getKey(), 404);

        $validated = $request->validate([
            'payment_method_id' => [
                'required',
                'integer',
                Rule::exists('payment_methods', 'id')->where('status', 'active'),
            ],
        ]);

        $paymentMethod = PaymentMethod::findOrFail($validated['payment_method_id']);
        $manual = $paymentMethod->type === 'manual';
        $paymentData = $request->validate([
            'proof_image' => [
                Rule::requiredIf($manual),
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],
            'transaction_reference' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($booking, $paymentData, $paymentMethod, $manual, $request): void {
            $lockedBooking = Booking::query()->lockForUpdate()->findOrFail($booking->getKey());
            $lockedPaymentMethod = PaymentMethod::query()
                ->lockForUpdate()
                ->findOrFail($paymentMethod->getKey());

            if ($lockedPaymentMethod->status !== 'active' || $lockedPaymentMethod->type !== $paymentMethod->type) {
                throw ValidationException::withMessages([
                    'payment_method_id' => 'Metode pembayaran sudah tidak tersedia. Silakan muat ulang halaman.',
                ]);
            }

            if (! in_array($lockedBooking->status, ['pending', 'confirmed'], true)) {
                throw ValidationException::withMessages([
                    'payment' => 'Pemesanan ini tidak dapat dibayar.',
                ]);
            }

            if ($lockedBooking->payments()->whereIn('payment_status', ['pending', 'paid'])->exists()) {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran untuk pemesanan ini sudah dikirim atau dikonfirmasi.',
                ]);
            }

            $proofPath = null;

            if ($request->hasFile('proof_image')) {
                $storedPath = $request->file('proof_image')->store('payment-proofs', 'local');

                if (! is_string($storedPath)) {
                    throw new RuntimeException('Bukti pembayaran gagal disimpan.');
                }

                $proofPath = $storedPath;
            }

            Payment::create([
                'booking_id' => $lockedBooking->getKey(),
                'payment_method_id' => $lockedPaymentMethod->getKey(),
                'amount' => $lockedBooking->total_price,
                'payment_status' => $manual ? 'pending' : 'paid',
                'proof_image' => $proofPath,
                'transaction_reference' => $manual
                    ? ($paymentData['transaction_reference'] ?? null)
                    : 'SIM-'.Str::upper(Str::random(12)),
                'payment_date' => now(),
                'notes' => $paymentData['notes'] ?? null,
            ]);

            if (! $manual) {
                $lockedBooking->update(['status' => 'confirmed']);
            }
        }, 3);

        return redirect()->route('customer.bookings.show', $booking)
            ->with('status', $manual ? 'Bukti pembayaran dikirim untuk diverifikasi.' : 'Pembayaran simulasi berhasil.');
    }
}
