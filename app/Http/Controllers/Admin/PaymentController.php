<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentController extends Controller
{
    public function index(): View
    {
        return view('admin.payments.index', [
            'payments' => Payment::query()
                ->with(['booking.user', 'booking.court', 'paymentMethod'])
                ->latest()
                ->paginate(15),
        ]);
    }

    public function show(Payment $payment): View
    {
        return view('admin.payments.show', [
            'payment' => $payment->load(['booking.user', 'booking.court', 'paymentMethod']),
        ]);
    }

    public function edit(Payment $payment): View
    {
        return view('admin.payments.edit', [
            'payment' => $payment->load(['booking.user', 'booking.court', 'paymentMethod']),
        ]);
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'payment_status' => ['required', Rule::in(['pending', 'paid', 'failed', 'rejected', 'refunded'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($payment, $validated): void {
            $booking = $payment->booking()->lockForUpdate()->firstOrFail();

            if ($validated['payment_status'] === 'paid' && in_array($booking->status, ['cancelled', 'expired'], true)) {
                throw ValidationException::withMessages([
                    'payment_status' => 'Pembayaran tidak dapat disetujui untuk pemesanan yang dibatalkan atau kedaluwarsa.',
                ]);
            }

            $payment->update([
                ...$validated,
                'payment_date' => $validated['payment_status'] === 'paid'
                    ? ($payment->payment_date ?? now())
                    : $payment->payment_date,
            ]);

            if ($validated['payment_status'] === 'paid' && $booking->status === 'pending') {
                $booking->update(['status' => 'confirmed']);
            }
        }, 3);

        return redirect()->route('admin.payments.show', $payment)->with('status', 'Status pembayaran berhasil diperbarui.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        if (in_array($payment->payment_status, ['paid', 'refunded'], true)) {
            return back()->withErrors([
                'payment' => 'Pembayaran yang sudah lunas atau dikembalikan tidak dapat dihapus.',
            ]);
        }

        if ($payment->proof_image !== null) {
            if (Storage::disk('local')->exists($payment->proof_image)
                && ! Storage::disk('local')->delete($payment->proof_image)) {
                throw new RuntimeException('Bukti pembayaran gagal dihapus.');
            }
        }

        $payment->delete();

        return redirect()->route('admin.payments.index')->with('status', 'Catatan pembayaran berhasil dihapus.');
    }

    public function proof(Payment $payment): StreamedResponse
    {
        abort_if($payment->proof_image === null, 404);
        abort_unless(Storage::disk('local')->exists($payment->proof_image), 404);

        return Storage::disk('local')->response($payment->proof_image);
    }
}
