<form method="POST" action="{{ $court->exists ? route('admin.courts.update', $court) : route('admin.courts.store') }}" enctype="multipart/form-data">
    @csrf
    @if ($court->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label" for="name">Nama lapangan</label>
        <input class="form-control" id="name" name="name" value="{{ old('name', $court->name) }}" maxlength="100" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="description">Deskripsi</label>
        <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $court->description) }}</textarea>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label" for="price_per_hour">Harga per jam (Rp)</label>
            <input class="form-control" id="price_per_hour" name="price_per_hour" type="number" min="0.01" step="0.01" value="{{ old('price_per_hour', $court->price_per_hour) }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label" for="status">Status</label>
            <select class="form-select" id="status" name="status" required>
                @foreach (['available' => 'Tersedia', 'maintenance' => 'Perawatan', 'inactive' => 'Nonaktif'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $court->status ?? 'available') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="image">Foto lapangan</label>
        <input class="form-control" id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp">
        @if ($court->image)<div class="form-text">Foto saat ini: {{ basename($court->image) }}</div>@endif
    </div>
    <button class="btn btn-primary" type="submit">{{ $court->exists ? 'Simpan perubahan' : 'Tambah lapangan' }}</button>
    <a class="btn btn-outline-secondary" href="{{ route('admin.courts.index') }}">Batal</a>
</form>
