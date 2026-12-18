<?php

namespace App\Http\Controllers;

use App\Models\Alumni;

class DashboardController extends Controller
{
    public function index()
    {
        $total = Alumni::count();
        $terverifikasi = Alumni::terverifikasi()->count();
        $menunggu = Alumni::where('status', 'menunggu')->count();
        $bulanIni = Alumni::where('updated_at', '>=', now()->startOfMonth())->count();

        // grafik: jumlah data alumni yang diperbarui per bulan (6 bulan terakhir)
        $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $nilai = [];
        $label = [];
        for ($i = 5; $i >= 0; $i--) {
            $awal = now()->subMonths($i)->startOfMonth();
            $nilai[] = Alumni::whereBetween('updated_at', [$awal, $awal->copy()->endOfMonth()])->count();
            $label[] = $namaBulan[$awal->month - 1];
        }
        $batas = max(5, (int) (ceil(max($nilai) / 5) * 5));
        $titik = [];
        foreach ($nilai as $i => $n) {
            $titik[] = [60 + $i * 86, round(190 - $n / $batas * 170)];
        }

        $perProdi = Alumni::selectRaw('prodi, count(*) as jumlah')
            ->groupBy('prodi')->orderByDesc('jumlah')->limit(5)->get();

        return view('dashboard', [
            'kartu' => [
                ['Total alumni', number_format($total, 0, ',', '.'), 'data tercatat', 'ok', 'users'],
                ['Terverifikasi', number_format($terverifikasi, 0, ',', '.'), ($total ? round($terverifikasi / $total * 100) : 0).'% dari total', 'ok', 'shield'],
                ['Menunggu', $menunggu, 'Perlu ditinjau', 'warn', 'clipboard'],
                ['Diperbarui', $bulanIni, 'bulan ini', 'ok', 'edit'],
            ],
            'titik' => $titik,
            'label' => $label,
            'batas' => $batas,
            'total' => $total,
            'prodi' => $perProdi,
            'antrean' => Alumni::where('status', 'menunggu')->latest('updated_at')->limit(5)->get(),
        ]);
    }
}
