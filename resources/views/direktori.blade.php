@extends('layouts.app')
@section('title', 'Direktori Alumni')

@section('content')
@include('partials.navbar', ['variant' => 'light', 'admin' => auth()->check() && auth()->user()->isStaff()])
<form action="{{ route('alumni.index') }}" method="get">
<section class="band" style="--img:url('{{ asset('images/hero-ubhinus.jpg') }}')">
    <div class="container">
        <h1>Direktori Alumni</h1>
        <p>Temukan alumni berbagai angkatan dan program studi, termasuk alumni STIKI Malang.</p>
        <div class="band-search">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, NIM, atau program studi">
            <button class="btn btn-navy" type="submit">Cari</button>
        </div>
    </div>
</section>
<main class="container">
    <div class="filters">
        <select name="prodi" class="filter" onchange="this.form.submit()">
            <option value="">Semua program studi</option>
            @foreach(\App\Models\Alumni::PRODI as $p)
                <option value="{{ $p }}" @selected(request('prodi') === $p)>{{ $p }}</option>
            @endforeach
        </select>
        <select name="angkatan" class="filter" onchange="this.form.submit()">
            <option value="">Semua angkatan</option>
            @foreach($angkatan as $th)
                <option value="{{ $th }}" @selected((string) request('angkatan') === (string) $th)>{{ $th }}</option>
            @endforeach
        </select>
        @if(request()->hasAny(['q', 'prodi', 'angkatan']))
            <a href="{{ route('alumni.index') }}" class="link-blue filter-reset">Reset</a>
        @endif
    </div>
</form>

    @if($alumni->isEmpty())
        <p class="empty">Tidak ada alumni yang cocok dengan pencarian Anda.</p>
    @else
    <div class="grid-3 alumni-grid">
        @foreach($alumni as $a)
        <a class="alumni-card" href="{{ route('alumni.show', $a) }}">
            @if($a->foto)
                <img class="avatar avatar-img" src="{{ asset('foto/'.$a->foto) }}" alt="Foto {{ $a->nama }}">
            @else
                <span class="avatar">{{ $a->inisial }}</span>
            @endif
            <strong>{{ $a->nama }}</strong>
            <small>{{ $a->info }}</small>
            @if($a->posisi)<span class="tag tag-blue">{{ $a->posisi }}</span>@endif
            <span class="tag tag-green">Terverifikasi</span>
        </a>
        @endforeach
    </div>
    {{ $alumni->links('pagination.ringkas') }}
    @endif
</main>
@include('partials.footer')
@endsection
