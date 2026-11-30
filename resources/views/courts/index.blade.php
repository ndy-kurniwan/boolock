@extends('layouts.app')

@section('title', 'Pilih Lapangan | Boolock')

@section('content')
<div class="mb-4">
    <h1 class="h2 mb-1">Pilih lapangan</h1>
    <p class="text-secondary mb-0">Lihat lapangan yang tersedia dan jadwalkan permainan Anda.</p>
</div>
<div class="row g-4">
    @forelse ($courts as $court)
        <div class="col-md-6 col-xl-4">
            <div class="card h-100 border-0 shadow-sm">
                @if ($court->image)
                    <img class="card-img-top object-fit-cover" src="{{ asset('storage/'.$court->image) }}" alt="{{ $court->name }}" style="height: 210px">
                @else
                    <div class="bg-primary-subtle d-flex align-items-center justify-content-center text-primary" style="height: 210px"><span class="h4 mb-0">Boolock Court</span></div>
                @endif
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between gap-2">
                        <h2 class="h5">{{ $court->name }}</h2>
                        @if ($court->reviews_avg_rating)
                            <span class="badge text-bg-warning align-self-start">★ {{ number_format($court->reviews_avg_rating, 1) }}</span>
                        @endif
                    </div>
                    <p class="text-secondary flex-grow-1">{{ \Illuminate\Support\Str::limit($court->description, 110) }}</p>
                    <p class="fw-semibold">Rp {{ number_format((float) $court->price_per_hour, 0, ',', '.') }} / jam</p>
                    <a class="btn btn-outline-primary mt-auto" href="{{ route('courts.show', $court) }}">Lihat jadwal & detail</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">Belum ada lapangan yang tersedia.</div></div>
    @endforelse
</div>
<div class="mt-4">{{ $courts->links() }}</div>
@endsection
