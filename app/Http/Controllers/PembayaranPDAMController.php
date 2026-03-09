<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPdam;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PembayaranPDAMController extends Controller
{
    public function create()
    {
        $pelanggan = Pelanggan::where('jenis_tagihan', 'pdam')->get();
        return view('pembayaran.pdam_create', compact('pelanggan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required',
            'nama' => 'required',
            'alamat' => 'nullable',
            'periode' => 'required',
            'meter_sebelumnya' => 'required|integer|min:0',
            'meter_kini' => 'required|integer|min:0',
            'jumlah_tagihan' => 'required|integer|min:0',
            'biaya_admin' => 'required|integer|min:0',
            'biaya_layanan' => 'required|integer|min:0',
        ]);

        $pemakaian = $request->meter_kini - $request->meter_sebelumnya;
        $totalPembayaran = $request->jumlah_tagihan + $request->biaya_admin + $request->biaya_layanan;
        $noRef = 'PDAM' . date('YmdHis');

        TransaksiPdam::create([
            'id_pelanggan' => $request->id_pelanggan,
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'periode' => $request->periode,
            'meter_sebelumnya' => $request->meter_sebelumnya,
            'meter_kini' => $request->meter_kini,
            'pemakaian' => $pemakaian,
            'jumlah_tagihan' => $request->jumlah_tagihan,
            'biaya_admin' => $request->biaya_admin,
            'biaya_layanan' => $request->biaya_layanan,
            'total_pembayaran' => $totalPembayaran,
            'tanggal' => now(),
            'no_ref' => $noRef,
        ]);

        return redirect()->route('pembayaran.pdam.index')->with('success', 'Pembayaran PDAM berhasil disimpan');
    }

    public function index()
    {
        $transaksi = TransaksiPdam::orderBy('tanggal', 'desc')->paginate(10);
        return view('pembayaran.pdam_index', compact('transaksi'));
    }

    public function cetak($id)
    {
        $transaksi = TransaksiPdam::findOrFail($id);
        return view('pembayaran.pdam_cetak', compact('transaksi'));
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
        $transaksi = TransaksiPdam::findOrFail($id);
        $transaksi->delete();
        return redirect()->route('pembayaran.pdam.index')->with('success', 'Data pembayaran PDAM berhasil dihapus');
    }
}
