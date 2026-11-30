@extends('layouts.app')
@section('title', 'Tambah Akun | Boolock')
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <h1 class="h2 mb-4">Tambah akun</h1>
    <div class="card border-0 shadow-sm"><div class="card-body p-4">@include('admin.users._form')</div></div>
</div></div>
@endsection
