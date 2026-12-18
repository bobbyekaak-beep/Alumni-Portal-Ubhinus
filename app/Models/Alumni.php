<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    protected $table = 'alumni';

    public const PRODI = [
        'Teknik Informatika',
        'Sistem Informasi',
        'Desain Komunikasi Visual',
        'Manajemen',
        'STIKI Malang',
    ];

    public const STATUS = ['menunggu', 'terverifikasi'];

    protected $fillable = [
        'nim', 'nama', 'email', 'telepon', 'prodi', 'angkatan',
        'posisi', 'perusahaan', 'kota', 'keahlian', 'foto', 'status',
    ];

    // URL memakai NIM, contoh /direktori-alumni/2019123456
    public function getRouteKeyName(): string
    {
        return 'nim';
    }

    protected function inisial(): Attribute
    {
        return Attribute::get(function () {
            return collect(explode(' ', trim($this->nama)))
                ->filter()
                ->take(2)
                ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
                ->implode('');
        });
    }

    protected function info(): Attribute
    {
        return Attribute::get(fn () => $this->prodi.' · '.$this->angkatan);
    }

    protected function daftarKeahlian(): Attribute
    {
        return Attribute::get(function () {
            return collect(explode(',', (string) $this->keahlian))
                ->map(fn ($k) => trim($k))
                ->filter()
                ->values()
                ->all();
        });
    }

    public function scopeTerverifikasi($query)
    {
        return $query->where('status', 'terverifikasi');
    }

    public function scopeCari($query, ?string $kata)
    {
        return $query->when($kata, function ($q) use ($kata) {
            $q->where(function ($w) use ($kata) {
                $w->where('nama', 'like', "%{$kata}%")
                  ->orWhere('nim', 'like', "%{$kata}%")
                  ->orWhere('prodi', 'like', "%{$kata}%");
            });
        });
    }
}
