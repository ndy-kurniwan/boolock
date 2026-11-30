@extends('layouts.app')
@section('title', 'Ulasan Customer | Boolock')
@section('content')
<h1 class="h2 mb-4">Ulasan customer</h1>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Customer</th><th>Lapangan</th><th>Rating</th><th>Ulasan</th><th></th></tr></thead>
    <tbody>
    @forelse ($reviews as $review)
        <tr><td>{{ $review->user->name }}</td><td>{{ $review->booking->court->name }}</td><td class="text-warning">{{ str_repeat('★', $review->rating) }}</td>
            <td>{{ \Illuminate\Support\Str::limit($review->comment, 90) }}</td><td class="text-end text-nowrap">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.reviews.show', $review) }}">Detail</a>
                <form class="d-inline" method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Hapus ulasan ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
            </td></tr>
    @empty
        <tr><td class="text-center text-secondary py-4" colspan="5">Belum ada ulasan.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $reviews->links() }}</div>
@endsection
