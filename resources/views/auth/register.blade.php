@extends('layouts.app')
@section('title', 'Daftar')
@section('body-class', 'page-light page-login')

@section('content')
<main class="login">
    <section class="login-visual" style="--img:url('{{ asset('images/hero-ubhinus.jpg') }}')">
        @include('partials.logo')
        <div>
            <h1>Bergabung dengan keluarga besar alumni.</h1>
            <p>Buat akun untuk melihat direktori lengkap dan kontak rekan seangkatan.</p>
        </div>
    </section>
    <section class="login-panel">
        <form class="login-card" action="{{ route('register') }}" method="post">
            @csrf
            <h2>Buat akun baru</h2>
            <p class="muted">Akun baru otomatis berstatus alumni.</p>

            <div>
                <input class="input" type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required autofocus>
                @error('name')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div>
                <input class="input" type="email" name="email" value="{{ old('email') }}" placeholder="Email" autocomplete="username" required>
                @error('email')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div>
                <input class="input" type="password" name="password" placeholder="Password (minimal 6 karakter)" autocomplete="new-password" required>
                @error('password')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <input class="input" type="password" name="password_confirmation" placeholder="Ulangi password" autocomplete="new-password" required>
            <button class="btn btn-navy btn-block" type="submit">Daftar</button>
            <p class="muted center sm">Sudah punya akun? <a class="link-blue" href="{{ route('login') }}">Login di sini</a></p>
        </form>
    </section>
</main>
@endsection
