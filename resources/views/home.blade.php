@extends('layouts.app')
@section('title', 'Beranda')
@section('body-class', 'page-home')

@section('content')
<div class="home">
    <section class="hero" style="--img:url('{{ asset('images/hero-ubhinus.jpg') }}')">
        @include('partials.navbar', ['variant' => 'dark'])
        <div class="container hero-body">
            <span class="pill">Sistem Informasi Pengelolaan Data Alumni</span>
            <h1>Terhubung,<br>Berkembang,<br>Bersama UBHINUS</h1>
            <p>Bangun koneksi, perbarui profil, dan jadilah bagian dari keluarga besar UBHINUS Malang.</p>
            <div class="hero-actions">
                <a href="{{ route('alumni.index') }}" class="btn btn-white">Jelajahi Direktori Alumni <span>→</span></a>
                <a href="{{ route('login') }}" class="btn btn-ghost">Masuk ke Alumni Portal</a>
            </div>
        </div>
    </section>

    <div class="container">
        <form class="search-card" action="{{ route('alumni.index') }}" method="get">
            <label class="field"><small>Nama atau NIM</small><input type="text" name="q" placeholder="Cari alumni..."></label>
            <label class="field"><small>Program studi</small>
                <select name="prodi"><option value="">Semua program studi</option>@foreach(\App\Models\Alumni::PRODI as $p)<option value="{{ $p }}">{{ $p }}</option>@endforeach</select></label>
            <label class="field"><small>Angkatan</small>
                <select name="angkatan"><option value="">Semua angkatan</option>@for($t=date('Y');$t>=2010;$t--)<option value="{{ $t }}">{{ $t }}</option>@endfor</select></label>
            <button class="btn btn-navy" type="submit">Cari alumni</button>
        </form>

        <div class="stats">
            @foreach($statistik as $s)
                <div class="stat"><strong>{{ $s[0] }}</strong><span>{{ $s[1] }}</span></div>
            @endforeach
        </div>

        <section class="section">
            <div class="section-head">
                <h2>Layanan Utama</h2>
                <p>Semua kebutuhan alumni dan kampus dalam satu platform yang rapi dan mudah dipakai.</p>
            </div>
            <div class="grid-4">
                <article class="service service-primary">
                    <span class="service-icon"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3.2"/><path d="M3 19c0-3.3 2.7-5.5 6-5.5s6 2.2 6 5.5"/><path d="M16 5.5a3 3 0 0 1 0 5.5M18.5 14c1.6.8 2.5 2.4 2.5 5"/></svg></span>
                    <h3>Direktori Alumni</h3><p>Cari dan temukan alumni UBHINUS.</p><a href="{{ route('alumni.index') }}">Buka direktori →</a>
                </article>
                <article class="service">
                    <span class="service-icon"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 20h4L19 9l-4-4L4 16z"/></svg></span>
                    <h3>Pembaruan Data</h3><p>Perbarui informasi profil Anda.</p><a href="{{ route('login') }}">Perbarui profil →</a>
                </article>
                <article class="service">
                    <span class="service-icon"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3 5 6v5c0 4.5 3 8 7 10 4-2 7-5.5 7-10V6z"/><path d="m9 12 2 2 4-4"/></svg></span>
                    <h3>Verifikasi Alumni</h3><p>Pastikan data alumni selalu valid.</p><a href="{{ route('dashboard') }}">Cek status →</a>
                </article>
                <article class="service">
                    <span class="service-icon"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10 12 4l9 6M5 10v8M9.5 10v8M14.5 10v8M19 10v8M3 20h18"/></svg></span>
                    <h3>Informasi Kampus</h3><p>Ikuti perkembangan terbaru UBHINUS.</p><a href="{{ route('informasi') }}">Lihat informasi →</a>
                </article>
            </div>
        </section>

        <section class="about" id="tentang">
            <div class="about-text">
                <h2>Tentang Alumni Portal</h2>
                <p>Portal Alumni UBHINUS hadir sebagai wadah untuk mengelola data alumni, memperkuat jejaring, dan menjaga hubungan baik antara alumni dengan kampus.</p>
                <ul class="checks">
                    <li><span class="chip-icon"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3 5 6v5c0 4.5 3 8 7 10 4-2 7-5.5 7-10V6z"/></svg></span><div><strong>Data tervalidasi</strong><small>Setiap profil diverifikasi oleh admin kampus.</small></div></li>
                    <li><span class="chip-icon"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="8" r="3"/><path d="M3 19c0-3 2.7-5 6-5s6 2 6 5"/></svg></span><div><strong>Jejaring lintas angkatan</strong><small>Termasuk alumni STIKI Malang.</small></div></li>
                    <li><span class="chip-icon"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 20h4L19 9l-4-4L4 16z"/></svg></span><div><strong>Profil selalu terkini</strong><small>Perbarui pekerjaan dan kontak kapan saja.</small></div></li>
                </ul>
                <a href="{{ route('tentang') }}" class="btn btn-navy">Pelajari lebih lanjut</a>
            </div>
            <div class="about-visual">
                <div class="photo photo-lg" style="--img:url('{{ asset('images/tentang.jpg') }}')">
                    <span class="photo-badge"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3 5 6v5c0 4.5 3 8 7 10 4-2 7-5.5 7-10V6z"/></svg> Data diperbarui hari ini</span>
                </div>
                <div class="mini-profile">
                    <span class="avatar avatar-sm">BS</span>
                    <div><strong>Budi Santoso</strong><small>Teknik Informatika · 2019</small><span class="tag tag-green">Terverifikasi</span></div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-head"><h2>Direktori Alumni</h2><p>Temukan alumni dari berbagai angkatan dan program studi.</p></div>
            <div class="grid-4">
                @foreach($direktori as $d)
                <article class="card card-photo">
                    <div class="card-img" style="--img:url('{{ asset('images/'.$d[3]) }}')"></div>
                    <div class="card-body"><h3>{{ $d[0] }}</h3><small>Angkatan {{ $d[1] }}</small>
                        <div class="card-foot"><span class="tag tag-blue">{{ $d[2] }} alumni</span><a href="{{ route('alumni.index') }}">Lihat →</a></div></div>
                </article>
                @endforeach
            </div>
        </section>

        <section class="section" id="informasi">
            <div class="section-head"><h2>Informasi Kampus</h2><p>Fasilitas dan kegiatan di kampus UBHINUS Malang.</p></div>
            <div class="grid-4">
                @foreach($kampus as $k)
                <article class="card card-photo">
                    <div class="card-img" style="--img:url('{{ asset('images/'.$k[2]) }}')"></div>
                    <div class="card-body"><h3>{{ $k[0] }}</h3><p>{{ $k[1] }}</p><a class="link-blue" href="{{ route('informasi') }}">Selengkapnya →</a></div>
                </article>
                @endforeach
            </div>
        </section>

        <section class="cta">
            <div><h2>Mari bergabung dengan UBHINUS</h2><p>Perbarui data Anda dan tetap terhubung dengan almamater tercinta.</p></div>
            <a href="{{ route('login') }}" class="btn btn-white">Masuk sekarang <span>→</span></a>
        </section>
    </div>
    @include('partials.footer')
</div>
@endsection
