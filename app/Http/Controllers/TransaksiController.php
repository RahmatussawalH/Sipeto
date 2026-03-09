<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with('detailTransaksi.barang')->latest()->paginate(10);
        return view('transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $barang = Barang::all();
        return view('transaksi.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|array|min:1',
            'id_barang.*' => 'required|exists:barang,id_barang',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            // Generate kode_transaksi otomatis dengan format TRX+YYYYMMDD+nomor urut
            $today = now()->format('Ymd');
            $countToday = Transaksi::whereDate('tanggal', now()->toDateString())->count();
            $nextNumber = str_pad($countToday + 1, 5, '0', STR_PAD_LEFT);
            $kodeTransaksi = 'TRX' . $today . $nextNumber;

            $total = 0;

            $items = [];
            foreach ($request->id_barang as $key => $idBarang) {
                $barang = Barang::find($idBarang);
                $jumlah = $request->jumlah[$key];
                $subtotal = $barang->harga_jual * $jumlah;
                $total += $subtotal;

                // Kurangi stok
                if ($barang->stok < $jumlah) {
                    throw new \Exception('Stok tidak cukup untuk ' . $barang->nama_barang);
                }
                $barang->decrement('stok', $jumlah);

                $items[] = [
                    'id_barang' => $idBarang,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal,
                ];
            }

            $transaksi = Transaksi::create([
                'kode_transaksi' => $kodeTransaksi,
                'tanggal' => now(),
                'kasir' => auth()->user()->nama,
                'total' => $total,
            ]);

            foreach ($items as $item) {
                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_barang' => $item['id_barang'],
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $item['subtotal'],
                ]);
            }
        });

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dibuat');
    }

    public function show($id)
    {
        $transaksi = Transaksi::with('detailTransaksi.barang')->findOrFail($id);
        return view('transaksi.show', compact('transaksi'));
    }

    public function cetak($id)
    {
        $transaksi = Transaksi::with('detailTransaksi.barang')->findOrFail($id);
        return view('transaksi.cetak', compact('transaksi'));
    }

    public function edit($id)
    {
        $transaksi = Transaksi::with('detailTransaksi.barang')->findOrFail($id);
        $barang = Barang::all();
        return view('transaksi.edit', compact('transaksi', 'barang'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_barang' => 'required|array|min:1',
            'id_barang.*' => 'required|exists:barang,id_barang',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $id) {
            $transaksi = Transaksi::with('detailTransaksi')->findOrFail($id);

            // Restore stock dari detail transaksi lama
            foreach ($transaksi->detailTransaksi as $detail) {
                $barang = Barang::find($detail->id_barang);
                $barang->increment('stok', $detail->jumlah);
            }

            // Hapus detail transaksi lama
            $transaksi->detailTransaksi()->delete();

            $total = 0;
            $items = [];

            foreach ($request->id_barang as $key => $idBarang) {
                $barang = Barang::find($idBarang);
                $jumlah = $request->jumlah[$key];
                $subtotal = $barang->harga_jual * $jumlah;
                $total += $subtotal;

                // Kurangi stok baru
                if ($barang->stok < $jumlah) {
                    throw new \Exception('Stok tidak cukup untuk ' . $barang->nama_barang);
                }
                $barang->decrement('stok', $jumlah);

                $items[] = [
                    'id_transaksi' => $id,
                    'id_barang' => $idBarang,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal,
                ];
            }

            // Update transaksi
            $transaksi->update([
                'total' => $total,
            ]);

            // Buat detail transaksi baru
            foreach ($items as $item) {
                DetailTransaksi::create($item);
            }
        });

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diupdate');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $transaksi = Transaksi::with('detailTransaksi')->findOrFail($id);

            // Restore stock
            foreach ($transaksi->detailTransaksi as $detail) {
                $barang = Barang::find($detail->id_barang);
                $barang->increment('stok', $detail->jumlah);
            }

            // Hapus detail transaksi dan transaksi
            $transaksi->detailTransaksi()->delete();
            $transaksi->delete();
        });

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus');
    }
}
