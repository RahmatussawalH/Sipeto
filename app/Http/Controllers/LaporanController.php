<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Barang;
use App\Models\TransaksiPln;
use App\Models\TransaksiPdam;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function penjualan(Request $request)
    {
        $period = $request->period ?? 'bulan';

        // Determine date range based on period
        if ($period === 'hari') {
            $startDate = $request->start_date ? Carbon::parse($request->start_date) : now()->startOfDay();
            $endDate = $request->end_date ? Carbon::parse($request->end_date) : now()->endOfDay();
        } elseif ($period === 'tahun') {
            $startDate = $request->start_date ? Carbon::parse($request->start_date)->startOfYear() : now()->startOfYear();
            $endDate = $request->end_date ? Carbon::parse($request->end_date)->endOfYear() : now()->endOfYear();
        } else { // bulan (default)
            $startDate = $request->start_date ? Carbon::parse($request->start_date)->startOfMonth() : now()->startOfMonth();
            $endDate = $request->end_date ? Carbon::parse($request->end_date)->endOfMonth() : now()->endOfMonth();
        }

        $transaksi = Transaksi::with('detailTransaksi.barang')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->get();

        return view('laporan.penjualan', compact('transaksi', 'startDate', 'endDate', 'period'));
    }

    public function keuntungan(Request $request)
    {
        $period = $request->period ?? 'bulan';

        // Determine date range based on period
        if ($period === 'hari') {
            $startDate = $request->start_date ? Carbon::parse($request->start_date) : now()->startOfDay();
            $endDate = $request->end_date ? Carbon::parse($request->end_date) : now()->endOfDay();
        } elseif ($period === 'tahun') {
            $startDate = $request->start_date ? Carbon::parse($request->start_date)->startOfYear() : now()->startOfYear();
            $endDate = $request->end_date ? Carbon::parse($request->end_date)->endOfYear() : now()->endOfYear();
        } else { // bulan (default)
            $startDate = $request->start_date ? Carbon::parse($request->start_date)->startOfMonth() : now()->startOfMonth();
            $endDate = $request->end_date ? Carbon::parse($request->end_date)->endOfMonth() : now()->endOfMonth();
        }

        // Get profit from product sales
        $barangTerjual = DetailTransaksi::with('barang', 'transaksi')
            ->whereHas('transaksi', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('tanggal', [$startDate, $endDate]);
            })
            ->selectRaw('id_barang, SUM(jumlah) as total_terjual, SUM(subtotal) as total_pendapatan')
            ->groupBy('id_barang')
            ->get();

        $laporan = $barangTerjual->map(function ($item) {
            $barang = $item->barang;
            $modal = $barang->harga_beli * $item->total_terjual;
            $keuntungan = $item->total_pendapatan - $modal;

            return [
                'type' => 'produk',
                'barang' => $barang->nama_barang,
                'terjual' => $item->total_terjual,
                'modal' => $modal,
                'pendapatan' => $item->total_pendapatan,
                'keuntungan' => $keuntungan,
            ];
        });

        // Get profit from PLN payment service fees
        $plnKeuntungan = TransaksiPln::whereBetween('tanggal', [$startDate, $endDate])
            ->selectRaw('COUNT(*) as total_transaksi, SUM(biaya_layanan) as total_keuntungan')
            ->first();

        if ($plnKeuntungan && $plnKeuntungan->total_transaksi > 0) {
            $laporan->push([
                'type' => 'layanan',
                'barang' => 'Biaya Layanan PLN',
                'terjual' => $plnKeuntungan->total_transaksi,
                'modal' => 0,
                'pendapatan' => $plnKeuntungan->total_keuntungan,
                'keuntungan' => $plnKeuntungan->total_keuntungan,
            ]);
        }

        // Get profit from PDAM payment service fees
        $pdamKeuntungan = TransaksiPdam::whereBetween('tanggal', [$startDate, $endDate])
            ->selectRaw('COUNT(*) as total_transaksi, SUM(biaya_layanan) as total_keuntungan')
            ->first();

        if ($pdamKeuntungan && $pdamKeuntungan->total_transaksi > 0) {
            $laporan->push([
                'type' => 'layanan',
                'barang' => 'Biaya Layanan PDAM',
                'terjual' => $pdamKeuntungan->total_transaksi,
                'modal' => 0,
                'pendapatan' => $pdamKeuntungan->total_keuntungan,
                'keuntungan' => $pdamKeuntungan->total_keuntungan,
            ]);
        }

        return view('laporan.keuntungan', compact('laporan', 'startDate', 'endDate', 'period'));
    }
}
