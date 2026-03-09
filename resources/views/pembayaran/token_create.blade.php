@extends('layouts.app')

@section('title', 'Pembayaran Token')

@section('content')
<div class="w-full max-w-4xl mx-auto bg-white rounded-lg shadow">
    <div class="p-4 md:p-6">
        <h2 class="text-xl md:text-2xl font-bold mb-4 md:mb-6">Pembayaran Token</h2>

        <form method="POST" action="{{ route('pembayaran.token.store') }}" id="formToken">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5 mb-4 md:mb-5">
                <div>
                    <label for="id_pelanggan" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Pilih Pelanggan</label>
                    <select id="id_pelanggan" name="id_pelanggan" required
                           class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($pelanggan as $p)
                            <option value="{{ $p->id_pelanggan }}" @selected(old('id_pelanggan') == $p->id_pelanggan)>
                                {{ $p->id_pelanggan }} - {{ $p->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_pelanggan')
                        <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Nama Pelanggan</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" readonly
                           class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md bg-gray-100 text-sm md:text-base">
                    @error('nama')
                        <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="bg-gray-50 p-4 md:p-5 rounded-lg mb-6 md:mb-8">
                <h3 class="text-base md:text-lg font-semibold mb-4">Detail Token</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5 mb-4 md:mb-5">
                    <div>
                        <label for="kwh" class="block text-sm md:text-base text-gray-700 font-medium mb-2">KWH</label>
                        <input type="number" step="0.1" id="kwh" name="kwh" value="{{ old('kwh', 0) }}" required min="0"
                               class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('kwh')
                            <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="total_bayar" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Total Pembayaran (Rp)</label>
                        <select id="total_bayar" name="total_bayar" required
                               class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Pilih Total Bayar --</option>
                            <option value="24000" @selected(old('total_bayar') == '24000')>24.000</option>
                            <option value="54000" @selected(old('total_bayar') == '54000')>54.000</option>
                            <option value="105000" @selected(old('total_bayar') == '105000')>105.000</option>
                        </select>
                        @error('total_bayar')
                            <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="token" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Token (tanpa spasi)</label>
                    <input type="text" id="token" name="token" value="{{ old('token') }}" required placeholder="Contoh: 3529875132853878482"
                           class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono"
                           maxlength="32">
                    @error('token')
                        <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex gap-3 md:gap-4">
                <button type="submit" class="bg-blue-500 text-white px-4 md:px-6 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-blue-600">Simpan Token</button>
                <a href="{{ route('pembayaran.token.index') }}" class="bg-gray-500 text-white px-4 md:px-6 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-gray-600">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('id_pelanggan').addEventListener('change', function() {
        const id_pelanggan = this.value;
        if (id_pelanggan) {
            fetch(`/pembayaran/token/pelanggan/${id_pelanggan}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('nama').value = data.nama || '';
                })
                .catch(error => console.error('Error:', error));
        } else {
            document.getElementById('nama').value = '';
        }
    });
</script>
@endsection
