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
        <form class="login-card" action="#" method="post">
            @csrf
            <h2>Selamat datang di Alumni Portal</h2>
            <p class="muted">Masuk untuk mengakses layanan pengelolaan data alumni.</p>
            <input class="input" type="text" name="email" placeholder="Email atau NIM" autocomplete="username">
            <input class="input" type="password" name="password" placeholder="Password" autocomplete="current-password">
            <div class="row-between"><label class="check"><input type="checkbox" name="remember"> Ingat saya</label><a class="link-blue" href="#">Lupa password?</a></div>
            <button class="btn btn-navy btn-block" type="submit">Masuk</button>
            <p class="muted center sm">atau masuk dengan</p>
            <a class="btn btn-outline btn-block" href="#">Masuk dengan Google</a>
            <p class="muted center sm">Belum punya akun? <a class="link-blue" href="#">Daftar di sini</a></p>
        </form>
    </section>
</main>
@endsection
