<?php

namespace App\Http\Controllers;

use App\Models\KategoriAduan;
use App\Models\Pengaduan;
use App\Models\Lampiran;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function create()
    {
        $kategoris = KategoriAduan::orderBy('nama_kategori')->get();

        return view('masyarakat.pengaduan.create', [
            'kategoris' => $kategoris,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori_aduans,id'],
            'judul'       => ['required', 'string', 'max:255'],
            'deskripsi'   => ['required', 'string'],
            'lokasi'      => ['nullable', 'string', 'max:255'],
            'latitude'    => ['nullable', 'numeric'],
            'longitude'   => ['nullable', 'numeric'],

            'lampiran'    => ['nullable', 'array'],
            'lampiran.*'  => ['file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $pengaduan = Pengaduan::create([
            'user_id'     => $request->user()->id,
            'kategori_id' => $validated['kategori_id'],
            'judul'       => $validated['judul'],
            'deskripsi'   => $validated['deskripsi'],
            'lokasi'      => $validated['lokasi'] ?? null,
            'latitude'    => $validated['latitude'] ?? null,
            'longitude'   => $validated['longitude'] ?? null,
            'status'      => 'belum_divalidasi',
        ]);

        if ($request->hasFile('lampiran')) {
            foreach ($request->file('lampiran') as $file) {
                $path = $file->store('lampiran_pengaduan', 'public');

                Lampiran::create([
                    'pengaduan_id' => $pengaduan->id,
                    'file_path'    => $path,
                    'tipe_file'    => $file->getClientMimeType(),
                ]);
            }
        }

        return redirect()
            ->route('masyarakat.riwayat')
            ->with('success', 'Pengaduan berhasil dikirim.');
    }
    
    public function show(Request $request, Pengaduan $pengaduan)
    {
        if ($pengaduan->user_id !== $request->user()->id) {
            abort(403);
        }

        $pengaduan->load(['kategori', 'lampirans', 'tanggapan']);

        return view('masyarakat.pengaduan.show', compact('pengaduan'));
    }
}
