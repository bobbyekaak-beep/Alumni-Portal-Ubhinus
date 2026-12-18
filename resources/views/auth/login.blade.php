@extends('layouts.app')
@section('title', 'Masuk')
@section('body-class', 'page-light page-login')

@section('content')
<main class="login">
    <section class="login-visual" style="--img:url('{{ asset('images/hero-ubhinus.jpg') }}')">
        @include('partials.logo')
        <div>
            <h1>Satu akun untuk semua layanan alumni.</h1>
            <p>Perbarui data, cari rekan seangkatan, dan ajukan verifikasi dari satu tempat.</p>
        </div>
    </section>
    <section class="login-panel">
        <form class="login-card" action="{{ route('login') }}" method="post">
            @csrf
            <h2>Selamat datang di Alumni Portal</h2>
            <p class="muted">Masuk untuk mengakses layanan pengelolaan data alumni.</p>

            <div>
                <input class="input" type="email" name="email" value="{{ old('email') }}" placeholder="Email" autocomplete="username" required autofocus>
                @error('email')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div>
                <input class="input" type="password" name="password" placeholder="Password" autocomplete="current-password" required>
                @error('password')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div class="row-between"><label class="check"><input type="checkbox" name="remember"> Ingat saya</label></div>
            <button class="btn btn-navy btn-block" type="submit">Masuk</button>
            <p class="muted center sm">Belum punya akun? <a class="link-blue" href="{{ route('register') }}">Daftar di sini</a></p>
        </form>
    </section>
</main>
@endsection
