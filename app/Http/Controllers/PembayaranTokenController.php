<?php

namespace App\Http\Controllers;

use App\Models\TransaksiToken;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PembayaranTokenController extends Controller
{
    public function create()
    {
        $pelanggan = Pelanggan::where('jenis_tagihan', 'token')->get();
        return view('pembayaran.token_create', compact('pelanggan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required',
            'nama' => 'required',
            'kwh' => 'required|numeric|min:0',
            // total bayar must be one of the preset amounts
            'total_bayar' => 'required|in:24000,54000,105000',
            'token' => 'required|string',
        ]);

        $noRef = 'TOKEN' . date('YmdHis');

        TransaksiToken::create([
            'id_pelanggan' => $request->id_pelanggan,
            'nama' => $request->nama,
            'kwh' => $request->kwh,
            'total_bayar' => $request->total_bayar,
            'token' => $request->token,
            'tanggal' => now(),
            'no_ref' => $noRef,
        ]);

        return redirect()->route('pembayaran.token.index')->with('success', 'Token berhasil disimpan');
    }

    public function index()
    {
        $transaksi = TransaksiToken::orderBy('tanggal', 'desc')->paginate(10);
        return view('pembayaran.token_index', compact('transaksi'));
    }

    public function cetak($id)
    {
        $transaksi = TransaksiToken::findOrFail($id);
        return view('pembayaran.token_cetak', compact('transaksi'));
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
        $transaksi = TransaksiToken::findOrFail($id);
        $transaksi->delete();
        return redirect()->route('pembayaran.token.index')->with('success', 'Data token berhasil dihapus');
    }
}
