<?php

namespace Database\Seeders;

use App\Models\Alumni;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['Admin Portal',   'admin@ubhinus.test',   'admin123',   'admin'],
            ['Petugas Alumni', 'petugas@ubhinus.test', 'petugas123', 'petugas'],
            ['Alumni Contoh',  'alumni@ubhinus.test',  'alumni123',  'alumni'],
        ];
        foreach ($akun as [$nama, $email, $sandi, $role]) {
            User::updateOrCreate(
                ['email' => $email],
                ['name' => $nama, 'password' => Hash::make($sandi), 'role' => $role]
            );
        }

        $data = [
            ['2019123456', 'Budi Santoso',   'Teknik Informatika',       2019, 'Software Engineer', 'PT Nusantara Digital', 'Malang',   'Laravel, MySQL, UI Design', 'terverifikasi', 0],
            ['2020123457', 'Dewi Anggraini', 'Sistem Informasi',         2020, 'Data Analyst',      'Bank Mandala',         'Surabaya', 'SQL, Power BI, Python',     'menunggu',      1],
            ['2012123450', 'Agus Nugroho',   'STIKI Malang',             2012, 'IT Manager',        'CV Karya Teknologi',   'Malang',   'Manajemen Proyek, Jaringan','terverifikasi', 2],
            ['2021123458', 'Rizky Pratama',  'Desain Komunikasi Visual', 2021, 'UI Designer',       'Studio Kreasi',        'Jakarta',  'Figma, Ilustrasi',          'menunggu',      2],
            ['2018123459', 'Siti Wulandari', 'Manajemen',                2018, 'Marketing Lead',    'PT Sumber Makmur',     'Sidoarjo', 'Pemasaran Digital',         'menunggu',      3],
            ['2022123460', 'Maya Putri',     'Sistem Informasi',         2022, 'Product Analyst',   'Startup Lokal',        'Malang',   'Analisis Produk, SQL',      'terverifikasi', 4],
        ];

        foreach ($data as [$nim, $nama, $prodi, $angkatan, $posisi, $perusahaan, $kota, $keahlian, $status, $bulanLalu]) {
            $alumni = Alumni::firstOrNew(['nim' => $nim]);
            $alumni->forceFill([
                'nama' => $nama,
                'email' => strtolower(explode(' ', $nama)[0]).'@email.com',
                'telepon' => '0812'.substr($nim, -8),
                'prodi' => $prodi,
                'angkatan' => $angkatan,
                'posisi' => $posisi,
                'perusahaan' => $perusahaan,
                'kota' => $kota,
                'keahlian' => $keahlian,
                'status' => $status,
                'created_at' => now()->subMonths($bulanLalu + 1),
                'updated_at' => now()->subMonths($bulanLalu),
            ])->save();
        }
    }
}
