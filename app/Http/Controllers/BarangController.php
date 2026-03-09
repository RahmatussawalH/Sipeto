<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Barang::query();

        if ($request->has('search') && $request->search) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_barang', 'like', '%' . $request->search . '%');
        }

        $barang = $query->paginate(10);

        return view('barang.index', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis_barang' => 'required|in:Percetakan,ATK,Buku,Kertas,Lem Perekat',
            'nama_barang' => 'required',
            'harga_beli' => 'required|integer|min:0',
            'harga_jual' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        // Generate kode_barang otomatis
        $lastBarang = Barang::latest('id_barang')->first();
        $nextId = $lastBarang ? $lastBarang->id_barang + 1 : 1;
        $kodeBarang = 'BR' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        Barang::create([
            'kode_barang' => $kodeBarang,
            'jenis_barang' => $request->jenis_barang,
            'nama_barang' => $request->nama_barang,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'stok' => $request->stok,
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'jenis_barang' => 'required|in:Percetakan,ATK,Buku,Kertas,Lem Perekat',
            'nama_barang' => 'required',
            'harga_beli' => 'required|integer|min:0',
            'harga_jual' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $barang->update($request->except('kode_barang'));

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus');
    }

    /**
     * Display items that are almost out of stock.
     */
    public function stokHampirHabis()
    {
        $barangHampirHabis = Barang::where(function ($query) {
            $query->where('jenis_barang', 'ATK')
                  ->where('stok', '<', 5)
                  ->where('stok', '>', 0)
            ->orWhere(function ($q) {
                $q->where('jenis_barang', 'Buku')
                  ->where('stok', '<', 2)
                  ->where('stok', '>', 0);
            })
            ->orWhere(function ($q) {
                $q->where('jenis_barang', 'Kertas')
                  ->where('stok', '<', 25)
                  ->where('stok', '>', 0);
            })
            ->orWhere(function ($q) {
                $q->where('jenis_barang', 'Lem Perekat')
                  ->where('stok', '=', 1);
            });
        })->get();

        return view('barang.stok_hampir_habis', compact('barangHampirHabis'));
    }

    /**
     * Display items that are out of stock.
     */
    public function stokHabis()
    {
        $barangHabis = Barang::where('stok', '=', 0)->get();

        return view('barang.stok_habis', compact('barangHabis'));
    }

    /**
     * Print items that are almost out of stock.
     */
    public function cetakStokHampirHabis()
    {
        $barangHampirHabis = Barang::where(function ($query) {
            $query->where('jenis_barang', 'ATK')
                  ->where('stok', '<', 5)
                  ->where('stok', '>', 0)
            ->orWhere(function ($q) {
                $q->where('jenis_barang', 'Buku')
                  ->where('stok', '<', 2)
                  ->where('stok', '>', 0);
            })
            ->orWhere(function ($q) {
                $q->where('jenis_barang', 'Kertas')
                  ->where('stok', '<', 25)
                  ->where('stok', '>', 0);
            })
            ->orWhere(function ($q) {
                $q->where('jenis_barang', 'Lem Perekat')
                  ->where('stok', '=', 1);
            });
        })->get();

        return view('barang.cetak_stok_hampir_habis', compact('barangHampirHabis'));
    }

    /**
     * Print items that are out of stock.
     */
    public function cetakStokHabis()
    {
        $barangHabis = Barang::where('stok', '=', 0)->get();

        return view('barang.cetak_stok_habis', compact('barangHabis'));
    }
}
