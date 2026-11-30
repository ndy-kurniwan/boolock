@extends('layouts.app')
@section('title', 'Buat Pemesanan | Boolock')
@section('content')
<div class="row justify-content-center"><div class="col-lg-8"><h1 class="h2 mb-4">Buat pemesanan</h1><div class="card border-0 shadow-sm"><div class="card-body p-4">@include('admin.bookings._create-form')</div></div></div></div>
@endsection
