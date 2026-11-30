@extends('layouts.app')

@section('title', $court->name.' | Boolock')

@section('content')
<a class="link-secondary text-decoration-none" href="{{ route('courts.index') }}">← Semua lapangan</a>
<div class="row g-4 mt-1">
    <div class="col-lg-7">
        @if ($court->image)
            <img class="img-fluid rounded-3 shadow-sm w-100 object-fit-cover" src="{{ asset('storage/'.$court->image) }}" alt="{{ $court->name }}" style="max-height: 430px">
        @else
            <div class="rounded-3 bg-primary-subtle d-flex align-items-center justify-content-center text-primary" style="height: 340px"><span class="h3">Boolock Court</span></div>
        @endif
        <div class="mt-4">
            <h1 class="h2">{{ $court->name }}</h1>
            <p class="text-secondary">{{ $court->description ?: 'Informasi lapangan belum tersedia.' }}</p>
            <p class="h5 text-primary">Rp {{ number_format((float) $court->price_per_hour, 0, ',', '.') }} / jam</p>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h5">Jam operasional</h2>
                <ul class="list-group list-group-flush mb-3">
                    @php($dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'])
                    @forelse ($court->operatingHours as $hours)
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span>{{ $dayNames[$hours->day_of_week] }}</span>
                            <span>{{ $hours->is_closed ? 'Tutup' : substr($hours->open_time, 0, 5).'–'.substr($hours->close_time, 0, 5) }}</span>
                        </li>
                    @empty
                        <li class="list-group-item px-0 text-secondary">Jadwal belum tersedia.</li>
                    @endforelse
                </ul>
                @auth
                    @if (auth()->user()->role === 'customer')
                        <a class="btn btn-primary w-100" href="{{ route('customer.bookings.create', ['court_id' => $court->id]) }}">Pesan lapangan</a>
                    @else
                        <div class="alert alert-info mb-0">Akun admin digunakan untuk mengelola lapangan.</div>
                    @endif
                @else
                    <a class="btn btn-primary w-100" href="{{ route('login') }}">Masuk untuk memesan</a>
                @endauth
            </div>
        </div>
    </div>
</div>
<section class="mt-5">
    <h2 class="h4 mb-3">Ulasan customer</h2>
    @forelse ($reviews as $review)
        <div class="card border-0 shadow-sm mb-3"><div class="card-body">
            <div class="d-flex justify-content-between"><strong>{{ $review->user->name }}</strong><span class="text-warning">{{ str_repeat('★', $review->rating) }}</span></div>
            <p class="mb-0 mt-2">{{ $review->comment }}</p>
        </div></div>
    @empty
        <p class="text-secondary">Belum ada ulasan untuk lapangan ini.</p>
    @endforelse
    {{ $reviews->links() }}
</section>
@endsection
