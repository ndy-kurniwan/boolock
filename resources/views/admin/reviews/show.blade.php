@extends('layouts.app')
@section('title', 'Detail Ulasan | Boolock')
@section('content')
<h1 class="h2 mb-4">Detail ulasan</h1>
<div class="card border-0 shadow-sm"><div class="card-body">
    <p><strong>Customer:</strong> {{ $review->user->name }}</p><p><strong>Lapangan:</strong> {{ $review->booking->court->name }}</p>
    <p><strong>Booking:</strong> {{ $review->booking->booking_code }}</p><p class="text-warning"><strong>Rating:</strong> {{ str_repeat('★', $review->rating) }}</p>
    <p class="mb-0"><strong>Komentar:</strong> {{ $review->comment ?: '—' }}</p>
</div></div>
@endsection
