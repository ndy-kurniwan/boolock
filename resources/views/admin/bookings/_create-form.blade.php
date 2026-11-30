<form method="POST" action="{{ route('admin.bookings.store') }}">
    @csrf
    <div class="mb-3"><label class="form-label" for="user_id">Customer</label><select class="form-select" id="user_id" name="user_id" required>
        <option value="">Pilih customer</option>@foreach ($users as $user)<option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->name }} ({{ $user->email }})</option>@endforeach
    </select></div>
    <div class="mb-3"><label class="form-label" for="court_id">Lapangan</label><select class="form-select" id="court_id" name="court_id" required>
        <option value="">Pilih lapangan</option>@foreach ($courts as $court)<option value="{{ $court->id }}" @selected(old('court_id') == $court->id)>{{ $court->name }} · Rp {{ number_format((float) $court->price_per_hour, 0, ',', '.') }}/jam</option>@endforeach
    </select></div>
    <div class="row"><div class="col-md-6 mb-3"><label class="form-label" for="booking_date">Tanggal</label><input class="form-control" id="booking_date" name="booking_date" type="date" min="{{ today()->toDateString() }}" value="{{ old('booking_date') }}" required></div>
        <div class="col-md-6 mb-3"><label class="form-label" for="start_time">Jam mulai</label><input class="form-control" id="start_time" name="start_time" type="time" value="{{ old('start_time') }}" required></div></div>
    <div class="mb-3"><label class="form-label" for="duration">Durasi (jam)</label><input class="form-control" id="duration" name="duration" type="number" min="1" max="12" value="{{ old('duration', 1) }}" required></div>
    <div class="mb-4"><label class="form-label" for="notes">Catatan</label><textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea></div>
    <button class="btn btn-primary" type="submit">Buat pemesanan</button><a class="btn btn-outline-secondary" href="{{ route('admin.bookings.index') }}">Batal</a>
</form>
