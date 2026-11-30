<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    public function index(): View
    {
        return view('admin.payment-methods.index', [
            'paymentMethods' => PaymentMethod::query()->withCount('payments')->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.payment-methods.create', ['paymentMethod' => new PaymentMethod]);
    }

    public function store(Request $request): RedirectResponse
    {
        PaymentMethod::create($request->validate($this->rules($request)));

        return redirect()->route('admin.payment-methods.index')->with('status', 'Metode pembayaran berhasil ditambahkan.');
    }

    public function show(PaymentMethod $paymentMethod): View
    {
        return view('admin.payment-methods.show', [
            'paymentMethod' => $paymentMethod->loadCount('payments'),
        ]);
    }

    public function edit(PaymentMethod $paymentMethod): View
    {
        return view('admin.payment-methods.edit', compact('paymentMethod'));
    }

    public function update(Request $request, PaymentMethod $paymentMethod): RedirectResponse
    {
        $paymentMethod->update($request->validate($this->rules($request)));

        return redirect()->route('admin.payment-methods.index')->with('status', 'Metode pembayaran berhasil diperbarui.');
    }

    public function destroy(PaymentMethod $paymentMethod): RedirectResponse
    {
        if ($paymentMethod->payments()->exists()) {
            return back()->withErrors([
                'payment_method' => 'Metode pembayaran yang memiliki riwayat tidak dapat dihapus. Nonaktifkan metode tersebut.',
            ]);
        }

        $paymentMethod->delete();

        return redirect()->route('admin.payment-methods.index')->with('status', 'Metode pembayaran berhasil dihapus.');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(Request $request): array
    {
        $manual = $request->input('type') === 'manual';

        return [
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(['manual', 'gateway'])],
            'account_number' => [Rule::requiredIf($manual), 'nullable', 'string', 'max:100'],
            'account_name' => [Rule::requiredIf($manual), 'nullable', 'string', 'max:150'],
            'provider' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}
