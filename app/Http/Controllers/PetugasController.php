<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Tanggapan;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PetugasController extends Controller
{
    public function dashboard()
    {
        $counts = Pengaduan::selectRaw("
            SUM(status = 'belum_divalidasi') AS belum_divalidasi,
            SUM(status = 'sudah_divalidasi') AS sudah_divalidasi,
            SUM(status = 'diproses') AS diproses,
            SUM(status = 'selesai') AS selesai
        ")->first();

        return view('petugas.dashboard', compact('counts'));
    }

    public function index(Request $request)
    {
        $status = $request->query('status'); // optional filter

        $pengaduans = Pengaduan::with(['user.profile', 'kategori'])
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('petugas.pengaduan.index', compact('pengaduans', 'status'));
    }

    public function show(Pengaduan $pengaduan)
    {
        $pengaduan->load(['user.profile', 'kategori', 'lampirans', 'tanggapan']);

        return view('petugas.pengaduan.show', compact('pengaduan'));
    }

    public function updateStatus(Request $request, Pengaduan $pengaduan)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['belum_divalidasi','sudah_divalidasi','diproses','selesai'])],
        ]);

        $from = $pengaduan->status;
        $to = $validated['status'];

        // Aturan transisi (biar petugas tidak loncat semaunya)
        $allowed = match ($from) {
            'belum_divalidasi' => ['sudah_divalidasi'],
            'sudah_divalidasi' => ['diproses'],
            'diproses' => ['selesai'],
            'selesai' => [],
            default => [],
        };

        if (! in_array($to, $allowed, true)) {
            return back()->with('warning', "Transisi status tidak valid: $from → $to");
        }

        // Jika mau set selesai, pastikan sudah ada tanggapan final
        if ($to === 'selesai' && ! $pengaduan->tanggapan) {
            return back()->with('warning', 'Tidak bisa set selesai sebelum ada tanggapan final.');
        }

        $pengaduan->update(['status' => $to]);

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aksi'    => 'update_status',
            'detail'  => "Pengaduan #{$pengaduan->id}: {$from} -> {$to}",
        ]);

        return back()->with('success', 'Status berhasil diperbarui.');
    }

    public function storeTanggapan(Request $request, Pengaduan $pengaduan)
    {
        // Tanggapan final hanya masuk akal saat diproses (atau sudah divalidasi dan mau diselesaikan)
        if (! in_array($pengaduan->status, ['diproses', 'sudah_divalidasi'], true)) {
            return back()->with('warning', 'Tanggapan hanya bisa dibuat saat sudah divalidasi atau sedang diproses.');
        }

        $validated = $request->validate([
            'isi_tanggapan' => ['required', 'string', 'min:10'],
        ]);

        // 1 tanggapan final per pengaduan (updateOrCreate sesuai unique)
        Tanggapan::updateOrCreate(
            ['pengaduan_id' => $pengaduan->id],
            [
                'petugas_id'    => Auth::id(),
                'isi_tanggapan' => $validated['isi_tanggapan'],
            ]
        );

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aksi'    => 'tanggapan_final',
            'detail'  => "Pengaduan #{$pengaduan->id}: tanggapan diperbarui/dibuat",
        ]);

        return back()->with('success', 'Tanggapan berhasil disimpan.');
    }
}
