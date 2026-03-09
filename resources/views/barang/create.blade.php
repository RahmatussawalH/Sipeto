@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="w-full max-w-2xl mx-auto bg-white rounded-lg shadow">
    <div class="p-4 md:p-6">
        <h2 class="text-xl md:text-2xl font-bold mb-4 md:mb-6">Tambah Barang</h2>

        <form method="POST" action="{{ route('barang.store') }}">
            @csrf

            <div class="mb-4 md:mb-5">
                <label for="jenis_barang" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Jenis Barang</label>
                <select id="jenis_barang" name="jenis_barang" required
                        class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Pilih Jenis</option>
                    <option value="Percetakan" {{ old('jenis_barang') == 'Percetakan' ? 'selected' : '' }}>Percetakan</option>
                    <option value="ATK" {{ old('jenis_barang') == 'ATK' ? 'selected' : '' }}>ATK</option>
                    <option value="Buku" {{ old('jenis_barang') == 'Buku' ? 'selected' : '' }}>Buku</option>
                    <option value="Kertas" {{ old('jenis_barang') == 'Kertas' ? 'selected' : '' }}>Kertas</option>
                    <option value="Lem Perekat" {{ old('jenis_barang') == 'Lem Perekat' ? 'selected' : '' }}>Lem Perekat</option>
                </select>
                @error('jenis_barang')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4 md:mb-5">
                <label for="nama_barang" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Nama Barang</label>
                <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}" required
                       class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('nama_barang')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5 mb-4 md:mb-5">
                <div>
                    <label for="harga_beli" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Harga Beli</label>
                    <input type="number" id="harga_beli" name="harga_beli" value="{{ old('harga_beli') }}" required min="0"
                           class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('harga_beli')
                        <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="harga_jual" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Harga Jual</label>
                    <input type="number" id="harga_jual" name="harga_jual" value="{{ old('harga_jual') }}" required min="0"
                           class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('harga_jual')
                        <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-6 md:mb-8">
                <label for="stok" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Stok</label>
                <input type="number" id="stok" name="stok" value="{{ old('stok') }}" required min="0"
                       class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('stok')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse sm:flex-row gap-3 sm:justify-end sm:space-x-4">
                <a href="{{ route('barang.index') }}" class="bg-gray-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-gray-600 text-center">Batal</a>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-blue-600">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
