@extends('layouts.app')
@section('title', 'Tambah Metode Pembayaran | Boolock')
@section('content')
<div class="row justify-content-center"><div class="col-lg-8"><h1 class="h2 mb-4">Tambah metode pembayaran</h1><div class="card border-0 shadow-sm"><div class="card-body p-4">@include('admin.payment-methods._form')</div></div></div></div>
@endsection
