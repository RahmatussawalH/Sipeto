<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        logger()->info('Dashboard accessed', [
            'auth_check' => auth()->check(),
            'user_id' => auth()->id(),
            'session_id' => session()->getId(),
            'host' => request()->getHost()
        ]);

        $totalBarang = Barang::count();
        $totalTransaksiHariIni = Transaksi::whereDate('tanggal', today())->count();
        $totalPendapatan = Transaksi::whereDate('tanggal', today())->sum('total');
        $transaksiTerbaru = Transaksi::with('detailTransaksi.barang')->latest()->take(5)->get();

        return view('dashboard', compact('totalBarang', 'totalTransaksiHariIni', 'totalPendapatan', 'transaksiTerbaru'));
    }
}
