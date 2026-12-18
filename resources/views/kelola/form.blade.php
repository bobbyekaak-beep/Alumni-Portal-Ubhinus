@extends('layouts.app')
@php $edit = $alumni->exists; @endphp
@section('title', $edit ? 'Edit Alumni' : 'Tambah Alumni')

@section('content')
@include('partials.navbar', ['variant' => 'light', 'admin' => true])
<main class="container dash">
    <div class="dash-title">
        <div><h1>{{ $edit ? 'Edit Data Alumni' : 'Tambah Data Alumni' }}</h1><small>Kolom bertanda * wajib diisi</small></div>
    </div>

    <form class="panel form-grid" method="post" enctype="multipart/form-data"
          action="{{ $edit ? route('alumni.update', $alumni) : route('alumni.store') }}">
        @csrf
        @if($edit) @method('PUT') @endif

        @php
            $teks = [
                ['nim', 'NIM *', 'text'], ['nama', 'Nama lengkap *', 'text'],
                ['email', 'Email', 'email'], ['telepon', 'Telepon', 'text'],
                ['posisi', 'Posisi / jabatan', 'text'], ['perusahaan', 'Perusahaan / instansi', 'text'],
                ['kota', 'Kota', 'text'], ['keahlian', 'Keahlian (pisahkan dengan koma)', 'text'],
            ];
        @endphp

        @foreach($teks as [$nama, $label, $tipe])
        <label class="form-field">
            <span>{{ $label }}</span>
            <input class="input" type="{{ $tipe }}" name="{{ $nama }}" value="{{ old($nama, $alumni->$nama) }}">
            @error($nama)<span class="field-error">{{ $message }}</span>@enderror
        </label>
        @endforeach

        <label class="form-field">
            <span>Program studi *</span>
            <select class="input" name="prodi">
                <option value="">Pilih program studi</option>
                @foreach(\App\Models\Alumni::PRODI as $p)
                    <option value="{{ $p }}" @selected(old('prodi', $alumni->prodi) === $p)>{{ $p }}</option>
                @endforeach
            </select>
            @error('prodi')<span class="field-error">{{ $message }}</span>@enderror
        </label>

        <label class="form-field">
            <span>Angkatan *</span>
            <input class="input" type="number" name="angkatan" min="2000" max="{{ date('Y') }}" value="{{ old('angkatan', $alumni->angkatan) }}">
            @error('angkatan')<span class="field-error">{{ $message }}</span>@enderror
        </label>

        <label class="form-field">
            <span>Status *</span>
            <select class="input" name="status">
                @foreach(\App\Models\Alumni::STATUS as $s)
                    <option value="{{ $s }}" @selected(old('status', $alumni->status) === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            @error('status')<span class="field-error">{{ $message }}</span>@enderror
        </label>

        <label class="form-field">
            <span>Foto (jpg, png, webp, maks. 2 MB)</span>
            <input class="input" type="file" name="foto" accept="image/png,image/jpeg,image/webp">
            @error('foto')<span class="field-error">{{ $message }}</span>@enderror
            @if($alumni->foto)<img class="foto-lama" src="{{ asset('foto/'.$alumni->foto) }}" alt="Foto saat ini">@endif
        </label>

        <div class="form-actions">
            <a href="{{ route('alumni.kelola') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-navy">{{ $edit ? 'Simpan perubahan' : 'Simpan' }}</button>
        </div>
    </form>
</main>
@include('partials.footer')
@endsection
