<form method="POST" action="{{ $setting->exists ? route('admin.settings.update', $setting) : route('admin.settings.store') }}">
    @csrf
    @if ($setting->exists) @method('PUT') @endif
    <div class="mb-3"><label class="form-label" for="setting_key">Kunci</label><input class="form-control" id="setting_key" name="setting_key" value="{{ old('setting_key', $setting->setting_key) }}" maxlength="100" required><div class="form-text">Gunakan huruf, angka, titik, garis bawah, atau tanda hubung.</div></div>
    <div class="mb-4"><label class="form-label" for="setting_value">Nilai</label><textarea class="form-control" id="setting_value" name="setting_value" rows="5">{{ old('setting_value', $setting->setting_value) }}</textarea></div>
    <button class="btn btn-primary" type="submit">{{ $setting->exists ? 'Simpan perubahan' : 'Tambah pengaturan' }}</button>
    <a class="btn btn-outline-secondary" href="{{ route('admin.settings.index') }}">Batal</a>
</form>
