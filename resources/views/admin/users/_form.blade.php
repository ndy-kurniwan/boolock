<form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
    @csrf
    @if ($user->exists) @method('PUT') @endif
    <div class="mb-3"><label class="form-label" for="name">Nama</label><input class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="100" required></div>
    <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" maxlength="150" required></div>
    <div class="mb-3"><label class="form-label" for="phone">Telepon</label><input class="form-control" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="20"></div>
    <div class="mb-3">
        <label class="form-label" for="role">Role</label>
        <select class="form-select" id="role" name="role" required>
            @foreach (['customer' => 'Customer', 'admin' => 'Admin'] as $value => $label)
                <option value="{{ $value }}" @selected(old('role', $user->role ?? 'customer') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3"><label class="form-label" for="password">Password {{ $user->exists ? '(kosongkan jika tidak diubah)' : '' }}</label><input class="form-control" id="password" name="password" type="password" minlength="8" @required(! $user->exists) autocomplete="new-password"></div>
    <div class="mb-4"><label class="form-label" for="password_confirmation">Ulangi password</label><input class="form-control" id="password_confirmation" name="password_confirmation" type="password" minlength="8" @required(! $user->exists) autocomplete="new-password"></div>
    <button class="btn btn-primary" type="submit">{{ $user->exists ? 'Simpan perubahan' : 'Tambah akun' }}</button>
    <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">Batal</a>
</form>
