@extends('layouts.app')
@section('title', $a->nama)

@section('content')
@include('partials.navbar', ['variant' => 'light', 'admin' => auth()->check() && auth()->user()->isStaff()])
<div class="cover" style="--img:url('{{ asset('images/hero-ubhinus.jpg') }}')"></div>
<main class="container profile">
    <div class="profile-head">
        @if($a->foto)
            <img class="avatar avatar-xl avatar-img" src="{{ asset('foto/'.$a->foto) }}" alt="Foto {{ $a->nama }}">
        @else
            <span class="avatar avatar-xl">{{ $a->inisial }}</span>
        @endif
        <div class="profile-id">
            <h1>{{ $a->nama }}</h1>
            <p>NIM {{ $a->nim }} · {{ $a->prodi }}
                <span class="tag {{ $a->status === 'terverifikasi' ? 'tag-green' : 'tag-amber' }}">{{ $a->status === 'terverifikasi' ? 'Terverifikasi' : 'Menunggu verifikasi' }}</span>
            </p>
        </div>
        @auth
            @if(auth()->user()->isStaff())
                <a href="{{ route('alumni.edit', $a) }}" class="btn btn-navy btn-sm">Edit profil</a>
            @endif
        @endauth
    </div>

    <div class="tabs" role="tablist">
        <button class="tab active" data-tab="profil">Profil</button>
        <button class="tab" data-tab="pendidikan">Pendidikan</button>
        <button class="tab" data-tab="pekerjaan">Pekerjaan</button>
        <button class="tab" data-tab="keahlian">Keahlian</button>
    </div>

    <div class="tab-panel active" id="tab-profil">
        <div class="grid-2">
            <section class="panel"><h3>Informasi pribadi</h3>
                <dl>
                    <dt>Email</dt><dd>{{ $a->email ?: '-' }}</dd>
                    <dt>Telepon</dt>
                    <dd>@auth {{ $a->telepon ?: '-' }} @else <a class="link-blue" href="{{ route('login') }}">Login untuk melihat</a> @endauth</dd>
                    <dt>Kota</dt><dd>{{ $a->kota ?: '-' }}</dd>
                </dl></section>
            <section class="panel"><h3>Pendidikan &amp; pekerjaan</h3>
                <dl><dt>Prodi</dt><dd>{{ $a->prodi }}</dd><dt>Angkatan</dt><dd>{{ $a->angkatan }}</dd><dt>Posisi</dt><dd>{{ $a->posisi ?: '-' }}</dd></dl></section>
        </div>
    </div>
    <div class="tab-panel" id="tab-pendidikan"><section class="panel"><h3>Pendidikan</h3>
        <dl><dt>Kampus</dt><dd>Universitas Bhinneka Nusantara</dd><dt>Prodi</dt><dd>{{ $a->prodi }}</dd><dt>Masuk</dt><dd>{{ $a->angkatan }}</dd></dl></section></div>
    <div class="tab-panel" id="tab-pekerjaan"><section class="panel"><h3>Pekerjaan saat ini</h3>
        <dl><dt>Posisi</dt><dd>{{ $a->posisi ?: '-' }}</dd><dt>Instansi</dt><dd>{{ $a->perusahaan ?: '-' }}</dd><dt>Lokasi</dt><dd>{{ $a->kota ?: '-' }}</dd></dl></section></div>
    <div class="tab-panel" id="tab-keahlian"><section class="panel"><h3>Keahlian</h3>
        <div class="tags">
            @forelse($a->daftar_keahlian as $k)<span class="tag tag-blue">{{ $k }}</span>@empty<span class="muted sm">Belum diisi.</span>@endforelse
        </div></section></div>
</main>
@include('partials.footer')
@endsection
