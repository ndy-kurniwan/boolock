@extends('layouts.app')
@section('title', 'Detail Pengaturan | Boolock')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h2 mb-0">{{ $setting->setting_key }}</h1><a class="btn btn-primary" href="{{ route('admin.settings.edit', $setting) }}">Ubah</a></div>
<div class="card border-0 shadow-sm"><div class="card-body"><pre class="mb-0 text-wrap">{{ $setting->setting_value }}</pre></div></div>
@endsection
