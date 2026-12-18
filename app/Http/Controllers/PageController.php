<?php

namespace App\Http\Controllers;

use App\Models\Alumni;

class PageController extends Controller
{
    public function home()
    {
        $total = Alumni::count();
        $terverifikasi = Alumni::terverifikasi()->count();

        $gambar = [
            'Teknik Informatika' => 'gedung-a.jpg',
            'Sistem Informasi' => 'gedung-b.jpg',
            'Desain Komunikasi Visual' => 'gedung-c.jpg',
            'Manajemen' => 'gedung-d.jpg',
        ];

        $direktori = [];
        foreach ($gambar as $prodi => $foto) {
            $query = Alumni::terverifikasi()->where('prodi', $prodi);
            $direktori[] = [$prodi, $query->max('angkatan') ?? '-', $query->count(), $foto];
        }

        return view('home', [
            'statistik' => [
                [number_format($total, 0, ',', '.'), 'Alumni terdata'],
                [Alumni::distinct()->count('prodi'), 'Program studi'],
                [Alumni::distinct()->count('angkatan'), 'Angkatan'],
                [($total ? round($terverifikasi / $total * 100) : 0).'%', 'Data terverifikasi'],
            ],
            'direktori' => $direktori,
            'kampus' => [
                ['Perpustakaan', 'Ruang baca dan kerja bersama.', 'perpustakaan.jpg'],
                ['Creative Zone', 'Ruang kolaborasi mahasiswa.', 'creative-zone.jpg'],
                ['Stikiverse', 'Pengalaman teknologi imersif.', 'stikiverse.jpg'],
                ['Gedung Olahraga', 'Pusat kegiatan olahraga kampus.', 'gor.jpg'],
            ],
        ]);
    }
}
