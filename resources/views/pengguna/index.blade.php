@extends('layouts.app')
@section('title', 'Pengguna')

@section('content')
@include('partials.navbar', ['variant' => 'light', 'admin' => true])
<main class="container dash">
    <div class="dash-title">
        <div><h1>Pengguna &amp; Role</h1><small>Hanya admin yang dapat mengubah role</small></div>
    </div>
    <section class="panel">
        <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th class="right">Aksi</th></tr></thead>
            <tbody>
            @foreach($users as $u)
            <tr>
                <td><strong>{{ $u->name }}</strong></td>
                <td class="muted">{{ $u->email }}</td>
                <td colspan="2" class="right">
                    <form action="{{ route('pengguna.update', $u) }}" method="post" class="actions">
                        @csrf @method('PATCH')
                        <select name="role" class="filter" @disabled($u->id === auth()->id())>
                            @foreach(\App\Models\User::ROLES as $r)
                                <option value="{{ $r }}" @selected($u->role === $r)>{{ ucfirst($r) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-outline btn-sm" @disabled($u->id === auth()->id())>Simpan</button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    </section>
</main>
@include('partials.footer')
@endsection
