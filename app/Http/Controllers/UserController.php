<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function dashboard()
    {
        return view('masyarakat.dashboard');
    }
    public function riwayat()
    {
        return view('masyarakat.riwayat');
    }
    public function create()
    {
        return view('masyarakat.pengaduan.create');
    }
}