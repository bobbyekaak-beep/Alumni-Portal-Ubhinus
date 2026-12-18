@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@include('partials.navbar', ['variant' => 'light', 'admin' => true])
<main class="container dash">
    <form class="dash-top" action="{{ route('alumni.kelola') }}" method="get">
        <input class="input input-search" type="text" name="q" placeholder="Cari nama, NIM, atau program studi">
        <div class="dash-user"><span class="avatar avatar-xs">{{ strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}</span></div>
    </form>
    <div class="dash-title">
        <div><h1>Ringkasan Data Alumni</h1><small>Diperbarui {{ now()->translatedFormat('j F Y') }}</small></div>
        <div class="dash-actions"><a href="{{ route('alumni.create') }}" class="btn btn-navy btn-sm">Tambah alumni</a></div>
    </div>

    <div class="grid-4 kpis">
        @foreach($kartu as $k)
        <div class="kpi">
            <div class="kpi-head"><small>{{ $k[0] }}</small><span class="kpi-icon {{ $k[3] }}">▣</span></div>
            <strong>{{ $k[1] }}</strong>
            <span class="kpi-note {{ $k[3] }}">{{ $k[2] }}</span>
        </div>
        @endforeach
    </div>

    <div class="dash-grid">
        <section class="panel">
            <h3>Pembaruan data alumni</h3><small>6 bulan terakhir</small>
            <svg class="chart" viewBox="0 0 520 220" role="img" aria-label="Grafik pembaruan data alumni">
                <defs><linearGradient id="area" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#3b5bdb" stop-opacity=".28"/><stop offset="1" stop-color="#3b5bdb" stop-opacity="0"/></linearGradient></defs>
                @foreach(range(0, 5) as $i)
                    <line x1="40" x2="510" y1="{{ 190 - $i*34 }}" y2="{{ 190 - $i*34 }}" stroke="#e5e9f5"/>
                    <text x="28" y="{{ 194 - $i*34 }}" font-size="9" fill="#94a3b8" text-anchor="end">{{ $i * $batas / 5 }}</text>
                @endforeach
                @php
                    $garis = collect($titik)->map(fn ($p) => $p[0].','.$p[1])->implode(' ');
                    $area = 'M'.collect($titik)->map(fn ($p) => $p[0].' '.$p[1])->implode(' L').' L'.end($titik)[0].' 190 L'.$titik[0][0].' 190Z';
                @endphp
                <path d="{{ $area }}" fill="url(#area)"/>
                <polyline points="{{ $garis }}" fill="none" stroke="#2f4fd6" stroke-width="2"/>
                @foreach($titik as $p)
                    <circle cx="{{ $p[0] }}" cy="{{ $p[1] }}" r="3.2" fill="#fff" stroke="#2f4fd6" stroke-width="1.6"/>
                @endforeach
                @foreach($label as $i => $b)
                    <text x="{{ 60 + $i*86 }}" y="210" font-size="9" fill="#94a3b8" text-anchor="middle">{{ $b }}</text>
                @endforeach
            </svg>
        </section>
        <section class="panel">
            <h3>Alumni per program studi</h3><small>Total {{ $total }} alumni</small>
            <ul class="bars">
                @forelse($prodi as $p)
                <li><div><span>{{ $p->prodi }}</span><b>{{ $p->jumlah }}</b></div><i><u style="width:{{ round($p->jumlah / $prodi->max('jumlah') * 100) }}%"></u></i></li>
                @empty
                <li class="muted sm">Belum ada data.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <section class="panel">
        <div class="panel-head"><h3>Menunggu verifikasi</h3><span class="tag tag-amber">{{ $antrean->count() }} data</span></div>
        <table class="table">
            @forelse($antrean as $r)
            <tr>
                <td><span class="avatar avatar-xs">{{ $r->inisial }}</span></td>
                <td><strong>{{ $r->nama }}</strong><small>NIM {{ $r->nim }}</small></td>
                <td class="muted">{{ $r->prodi }}</td>
                <td class="muted">{{ $r->updated_at->translatedFormat('j M Y') }}</td>
                <td class="right actions">
                    <a href="{{ route('alumni.show', $r) }}" class="btn btn-outline btn-sm">Tinjau</a>
                    <form action="{{ route('alumni.verifikasi', $r) }}" method="post" class="inline">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-navy btn-sm">Verifikasi</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td class="muted">Tidak ada data yang menunggu verifikasi.</td></tr>
            @endforelse
        </table>
    </section>
</main>
@include('partials.footer')
@endsection
