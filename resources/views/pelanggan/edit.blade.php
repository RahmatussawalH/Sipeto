@extends('layouts.app')

@section('title', 'Edit Pelanggan')

@section('content')
<div class="w-full max-w-2xl mx-auto bg-white rounded-lg shadow">
    <div class="p-4 md:p-6">
        <h2 class="text-xl md:text-2xl font-bold mb-4 md:mb-6">Edit Pelanggan</h2>

        <form method="POST" action="{{ route('pelanggan.update', $pelanggan->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-4 md:mb-5">
                <label for="id_pelanggan" class="block text-sm md:text-base text-gray-700 font-medium mb-2">ID Pelanggan</label>
                <input type="text" id="id_pelanggan" name="id_pelanggan" value="{{ old('id_pelanggan', $pelanggan->id_pelanggan) }}" required
                       class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('id_pelanggan')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4 md:mb-5">
                <label for="nama" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Nama Pelanggan</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $pelanggan->nama) }}" required
                       class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('nama')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4 md:mb-5">
                <label for="jenis_tagihan" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Jenis Tagihan</label>
                <select id="jenis_tagihan" name="jenis_tagihan" required
                        class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Pilih Jenis</option>
                    <option value="pln" {{ old('jenis_tagihan', $pelanggan->jenis_tagihan) == 'pln' ? 'selected' : '' }}>PLN</option>
                    <option value="pdam" {{ old('jenis_tagihan', $pelanggan->jenis_tagihan) == 'pdam' ? 'selected' : '' }}>PDAM</option>
                    <option value="token" {{ old('jenis_tagihan', $pelanggan->jenis_tagihan) == 'token' ? 'selected' : '' }}>Token</option>
                </select>
                @error('jenis_tagihan')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4 md:mb-5">
                <label for="alamat" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3"
                          class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('alamat', $pelanggan->alamat) }}</textarea>
                @error('alamat')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- phone number removed -->

            <div class="flex flex-col-reverse sm:flex-row gap-3 sm:justify-end sm:space-x-4">
                <a href="{{ route('pelanggan.index') }}" class="bg-gray-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-gray-600 text-center">Batal</a>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-blue-600">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
