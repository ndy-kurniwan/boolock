@extends('layouts.app')
@section('title', 'Ubah Jam Operasional | Boolock')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
    <h1 class="h2 mb-4">Ubah jam operasional</h1>
    <div class="card border-0 shadow-sm"><div class="card-body p-4">@include('admin.operating-hours._form')</div></div>
</div></div>
@endsection
