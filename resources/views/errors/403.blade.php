@extends('layouts.app')
@section('title', 'Akses ditolak')

@section('content')
@include('partials.navbar', ['variant' => 'light'])
<main class="container notice">
    <h1>403</h1>
    <p>{{ $exception->getMessage() ?: 'Anda tidak memiliki akses ke halaman ini.' }}</p>
    <a href="{{ route('home') }}" class="btn btn-navy">Kembali ke beranda</a>
</main>
@include('partials.footer')
@endsection
