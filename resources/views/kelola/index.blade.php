@extends('layouts.app')
@section('title', 'Data Alumni')

@section('content')
@include('partials.navbar', ['variant' => 'light', 'admin' => true])
<main class="container dash">
    <div class="dash-title">
        <div><h1>{{ request('status') === 'menunggu' ? 'Verifikasi Data Alumni' : 'Data Alumni' }}</h1><small>{{ $alumni->total() }} data ditemukan</small></div>
        <div class="dash-actions"><a href="{{ route('alumni.create') }}" class="btn btn-navy btn-sm">Tambah alumni</a></div>
    </div>

    <form class="toolbar" action="{{ route('alumni.kelola') }}" method="get">
        <input class="input input-search" type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, NIM, atau program studi">
        <select name="status" class="filter">
            <option value="">Semua status</option>
            @foreach(\App\Models\Alumni::STATUS as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline btn-sm" type="submit">Terapkan</button>
    </form>

    <section class="panel">
        <div class="table-wrap">
        <table class="table">
            <thead><tr><th></th><th>Nama</th><th>Program studi</th><th>Angkatan</th><th>Status</th><th class="right">Aksi</th></tr></thead>
            <tbody>
            @forelse($alumni as $a)
            <tr>
                <td>
                    @if($a->foto)<img class="avatar avatar-xs avatar-img" src="{{ asset('foto/'.$a->foto) }}" alt="">
                    @else<span class="avatar avatar-xs">{{ $a->inisial }}</span>@endif
                </td>
                <td><strong>{{ $a->nama }}</strong><small>NIM {{ $a->nim }}</small></td>
                <td class="muted">{{ $a->prodi }}</td>
                <td class="muted">{{ $a->angkatan }}</td>
                <td><span class="tag {{ $a->status === 'terverifikasi' ? 'tag-green' : 'tag-amber' }}">{{ ucfirst($a->status) }}</span></td>
                <td class="right actions">
                    <a href="{{ route('alumni.show', $a) }}" class="btn btn-outline btn-sm">Lihat</a>
                    <a href="{{ route('alumni.edit', $a) }}" class="btn btn-outline btn-sm">Edit</a>
                    @if($a->status === 'menunggu')
                        <form action="{{ route('alumni.verifikasi', $a) }}" method="post" class="inline">@csrf @method('PATCH')
                            <button type="submit" class="btn btn-navy btn-sm">Verifikasi</button></form>
                    @endif
                    @if(auth()->user()->hasRole('admin'))
                        <form action="{{ route('alumni.destroy', $a) }}" method="post" class="inline" onsubmit="return confirm('Yakin ingin menghapus data {{ addslashes($a->nama) }}?')">@csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button></form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="muted center">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </section>
    {{ $alumni->links('pagination.ringkas') }}
</main>
@include('partials.footer')
@endsection
