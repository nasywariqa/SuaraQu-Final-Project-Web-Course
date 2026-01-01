<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();

        $counts = Pengaduan::where('user_id', $userId)
            ->selectRaw("
                SUM(status = 'belum_divalidasi') AS belum_divalidasi,
                SUM(status = 'sudah_divalidasi') AS sudah_divalidasi,
                SUM(status = 'diproses') AS diproses,
                SUM(status = 'selesai') AS selesai
            ")
            ->first();

        return view('masyarakat.dashboard', compact('counts'));
    }

    public function riwayat(Request $request)
    {
        $status = $request->query('status'); // boleh null

        // optional: validasi status biar query gak ngawur
        if ($status) {
            $request->validate([
                'status' => [Rule::in(['belum_divalidasi', 'sudah_divalidasi', 'diproses', 'selesai'])]
            ]);
        }

        $pengaduans = Pengaduan::with(['kategori', 'tanggapan']) // sekalian ambil tanggapan
            ->where('user_id', Auth::id())
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('masyarakat.riwayat', compact('pengaduans', 'status'));
    }
}
