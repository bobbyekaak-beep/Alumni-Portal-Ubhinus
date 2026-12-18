<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AlumniController extends Controller
{
    // ---------- bagian publik (direktori) ----------

    public function index(Request $request)
    {
        $alumni = Alumni::terverifikasi()
            ->cari($request->query('q'))
            ->when($request->query('prodi'), fn ($q, $prodi) => $q->where('prodi', $prodi))
            ->when($request->query('angkatan'), fn ($q, $th) => $q->where('angkatan', (int) $th))
            ->orderBy('nama')
            ->paginate(9)
            ->withQueryString();

        return view('direktori', [
            'alumni' => $alumni,
            'angkatan' => Alumni::terverifikasi()->distinct()->orderByDesc('angkatan')->pluck('angkatan'),
        ]);
    }

    public function show(Alumni $alumni)
    {
        // data yang belum diverifikasi hanya boleh dilihat admin dan petugas
        $staf = auth()->check() && auth()->user()->isStaff();
        abort_if($alumni->status !== 'terverifikasi' && ! $staf, 404);

        return view('profil', ['a' => $alumni]);
    }

    // ---------- bagian pengelolaan (admin dan petugas) ----------

    public function kelola(Request $request)
    {
        $alumni = Alumni::cari($request->query('q'))
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('kelola.index', ['alumni' => $alumni]);
    }

    public function create()
    {
        return view('kelola.form', ['alumni' => new Alumni(['status' => 'menunggu'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('alumni', 'foto');
        }

        Alumni::create($data);

        return redirect()->route('alumni.kelola')->with('success', 'Data alumni berhasil ditambahkan.');
    }

    public function edit(Alumni $alumni)
    {
        return view('kelola.form', ['alumni' => $alumni]);
    }

    public function update(Request $request, Alumni $alumni)
    {
        $data = $request->validate($this->aturan($alumni->id));

        if ($request->hasFile('foto')) {
            if ($alumni->foto) {
                Storage::disk('foto')->delete($alumni->foto);
            }
            $data['foto'] = $request->file('foto')->store('alumni', 'foto');
        }

        $alumni->update($data);

        return redirect()->route('alumni.kelola')->with('success', 'Data alumni berhasil diperbarui.');
    }

    public function verifikasi(Alumni $alumni)
    {
        $alumni->update(['status' => 'terverifikasi']);

        return back()->with('success', $alumni->nama.' berhasil diverifikasi.');
    }

    // hanya admin (dibatasi di routes/web.php)
    public function destroy(Alumni $alumni)
    {
        if ($alumni->foto) {
            Storage::disk('foto')->delete($alumni->foto);
        }
        $alumni->delete();

        return redirect()->route('alumni.kelola')->with('success', 'Data alumni berhasil dihapus.');
    }

    private function aturan(?int $ignoreId = null): array
    {
        return [
            'nim' => ['required', 'digits_between:8,15', Rule::unique('alumni', 'nim')->ignore($ignoreId)],
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100'],
            'telepon' => ['nullable', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'prodi' => ['required', Rule::in(Alumni::PRODI)],
            'angkatan' => ['required', 'integer', 'between:2000,'.date('Y')],
            'posisi' => ['nullable', 'string', 'max:100'],
            'perusahaan' => ['nullable', 'string', 'max:100'],
            'kota' => ['nullable', 'string', 'max:100'],
            'keahlian' => ['nullable', 'string', 'max:200'],
            'status' => ['required', Rule::in(Alumni::STATUS)],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
