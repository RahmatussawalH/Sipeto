<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPln;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PembayaranPLNController extends Controller
{
    public function create()
    {
        $pelanggan = Pelanggan::where('jenis_tagihan', 'pln')->get();
        return view('pembayaran.pln_create', compact('pelanggan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required',
            'nama' => 'required',
            'tarif_daya' => 'required',
            'periode' => 'required',
            'stand_meter' => 'required',
            'tagihan' => 'required|integer|min:0',
            'admin_bank' => 'required|integer|min:0',
            'biaya_layanan' => 'required|integer|min:0',
        ]);

        $totalBayar = $request->tagihan + $request->admin_bank + $request->biaya_layanan;
        $noRef = 'PLN' . date('YmdHis');

        TransaksiPln::create([
            'id_pelanggan' => $request->id_pelanggan,
            'nama' => $request->nama,
            'tarif_daya' => $request->tarif_daya,
            'periode' => $request->periode,
            'stand_meter' => $request->stand_meter,
            'tagihan' => $request->tagihan,
            'admin_bank' => $request->admin_bank,
            'biaya_layanan' => $request->biaya_layanan,
            'total_bayar' => $totalBayar,
            'tanggal' => now(),
            'no_ref' => $noRef,
        ]);

        return redirect()->route('pembayaran.pln.index')->with('success', 'Pembayaran PLN berhasil disimpan');
    }

    public function index()
    {
        $transaksi = TransaksiPln::orderBy('tanggal', 'desc')->paginate(10);
        return view('pembayaran.pln_index', compact('transaksi'));
    }

    public function cetak($id)
    {
        $transaksi = TransaksiPln::findOrFail($id);
        return view('pembayaran.pln_cetak', compact('transaksi'));
    }

    public function getPelanggan($id_pelanggan)
    {
        $pelanggan = Pelanggan::where('id_pelanggan', $id_pelanggan)->first();
        if (!$pelanggan) {
            return response()->json(['error' => 'Pelanggan tidak ditemukan'], 404);
        }
        return response()->json($pelanggan);
    }

    public function destroy($id)
    {
        $transaksi = TransaksiPln::findOrFail($id);
        $transaksi->delete();
        return redirect()->route('pembayaran.pln.index')->with('success', 'Data pembayaran PLN berhasil dihapus');
    }
}
