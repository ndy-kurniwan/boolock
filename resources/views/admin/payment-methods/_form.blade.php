<form method="POST" action="{{ $paymentMethod->exists ? route('admin.payment-methods.update', $paymentMethod) : route('admin.payment-methods.store') }}">
    @csrf
    @if ($paymentMethod->exists) @method('PUT') @endif
    <div class="mb-3"><label class="form-label" for="name">Nama metode</label><input class="form-control" id="name" name="name" value="{{ old('name', $paymentMethod->name) }}" maxlength="100" required></div>
    <div class="mb-3"><label class="form-label" for="type">Tipe</label><select class="form-select" id="type" name="type" required>
        @foreach (['manual' => 'Transfer manual', 'gateway' => 'Simulasi gateway'] as $value => $label)
            <option value="{{ $value }}" @selected(old('type', $paymentMethod->type ?? 'manual') === $value)>{{ $label }}</option>
        @endforeach
    </select></div>
    <div class="mb-3"><label class="form-label" for="provider">Bank/provider</label><input class="form-control" id="provider" name="provider" value="{{ old('provider', $paymentMethod->provider) }}" maxlength="100"></div>
    <div class="row"><div class="col-md-6 mb-3"><label class="form-label" for="account_number">Nomor rekening</label><input class="form-control" id="account_number" name="account_number" value="{{ old('account_number', $paymentMethod->account_number) }}" maxlength="100"></div>
        <div class="col-md-6 mb-3"><label class="form-label" for="account_name">Nama pemilik rekening</label><input class="form-control" id="account_name" name="account_name" value="{{ old('account_name', $paymentMethod->account_name) }}" maxlength="150"></div></div>
    <div class="mb-4"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status" required>
        @foreach (['active' => 'Aktif', 'inactive' => 'Nonaktif'] as $value => $label)
            <option value="{{ $value }}" @selected(old('status', $paymentMethod->status ?? 'active') === $value)>{{ $label }}</option>
        @endforeach
    </select></div>
    <button class="btn btn-primary" type="submit">{{ $paymentMethod->exists ? 'Simpan perubahan' : 'Tambah metode' }}</button>
    <a class="btn btn-outline-secondary" href="{{ route('admin.payment-methods.index') }}">Batal</a>
</form>
