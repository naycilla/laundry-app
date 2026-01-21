<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $baru = Transaksi::where('status', 'baru')->count();
        $proses = Transaksi::where('status', 'proses')->count();
        $selesai = Transaksi::where('status', 'selesai')->count();

        return view('dashboard.index', compact('baru', 'proses', 'selesai'));
    }
}
