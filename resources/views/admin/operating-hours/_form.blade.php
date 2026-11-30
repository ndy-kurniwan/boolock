<form method="POST" action="{{ $operatingHour->exists ? route('admin.operating-hours.update', $operatingHour) : route('admin.operating-hours.store') }}">
    @csrf
    @if ($operatingHour->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label" for="court_id">Lapangan</label>
        <select class="form-select" id="court_id" name="court_id" required>
            <option value="">Pilih lapangan</option>
            @foreach ($courts as $court)
                <option value="{{ $court->id }}" @selected((string) old('court_id', $operatingHour->court_id) === (string) $court->id)>{{ $court->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="day_of_week">Hari</label>
        <select class="form-select" id="day_of_week" name="day_of_week" required>
            @foreach (['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $day => $name)
                <option value="{{ $day }}" @selected((string) old('day_of_week', $operatingHour->day_of_week ?? 1) === (string) $day)>{{ $name }}</option>
            @endforeach
        </select>
    </div>
    <div class="row">
        <div class="col-sm-6 mb-3"><label class="form-label" for="open_time">Jam buka</label><input class="form-control" id="open_time" name="open_time" type="time" value="{{ old('open_time', $operatingHour->open_time ? substr($operatingHour->open_time, 0, 5) : '08:00') }}" required></div>
        <div class="col-sm-6 mb-3"><label class="form-label" for="close_time">Jam tutup</label><input class="form-control" id="close_time" name="close_time" type="time" value="{{ old('close_time', $operatingHour->close_time ? substr($operatingHour->close_time, 0, 5) : '22:00') }}" required></div>
    </div>
    <div class="form-check mb-4">
        <input type="hidden" name="is_closed" value="0">
        <input class="form-check-input" id="is_closed" name="is_closed" type="checkbox" value="1" @checked(old('is_closed', $operatingHour->is_closed ?? false))>
        <label class="form-check-label" for="is_closed">Lapangan tutup pada hari ini (jam akan diabaikan)</label>
    </div>
    <button class="btn btn-primary" type="submit">{{ $operatingHour->exists ? 'Simpan perubahan' : 'Tambah jadwal' }}</button>
    <a class="btn btn-outline-secondary" href="{{ route('admin.operating-hours.index') }}">Batal</a>
</form>
