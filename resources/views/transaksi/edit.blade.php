@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('content')
<div class="w-full max-w-4xl mx-auto">
    <h2 class="text-xl md:text-2xl font-bold mb-4 md:mb-6">Edit Transaksi</h2>

    <form id="transaksiForm" method="POST" action="{{ route('transaksi.update', $transaksi->id_transaksi) }}">
        @csrf
        @method('PUT')

        <div class="bg-white p-4 md:p-6 rounded-lg shadow mb-4 md:mb-6">
            <h3 class="text-base md:text-lg font-semibold mb-3 md:mb-4">Informasi Transaksi</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-4">
                <div>
                    <label class="block text-sm md:text-base text-gray-700 font-medium mb-2">Kode Transaksi</label>
                    <input type="text" value="{{ $transaksi->kode_transaksi }}" readonly class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md bg-gray-100 text-xs md:text-base">
                </div>
                <div>
                    <label class="block text-sm md:text-base text-gray-700 font-medium mb-2">Tanggal</label>
                    <input type="text" value="{{ $transaksi->tanggal->format('d/m/Y') }}" readonly class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md bg-gray-100 text-xs md:text-base">
                </div>
                <div>
                    <label class="block text-sm md:text-base text-gray-700 font-medium mb-2">Kasir</label>
                    <input type="text" value="{{ $transaksi->kasir }}" readonly class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md bg-gray-100 text-xs md:text-base">
                </div>
            </div>
        </div>

        <div class="bg-white p-4 md:p-6 rounded-lg shadow mb-4 md:mb-6">
            <h3 class="text-base md:text-lg font-semibold mb-3 md:mb-4">Item Transaksi</h3>

            <div class="mb-3 md:mb-4">
                <button type="button" id="addItemBtn" class="bg-green-500 text-white px-3 md:px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-green-600">Tambah Item</button>
            </div>

            <div id="itemsContainer">
                @foreach($transaksi->detailTransaksi as $index => $detail)
                <div class="item-row grid grid-cols-1 md:grid-cols-12 gap-3 md:gap-4 mb-3 md:mb-4 p-3 md:p-4 border border-gray-200 rounded-md">
                    <div class="md:col-span-5">
                        <label class="block text-sm md:text-base text-gray-700 font-medium mb-2">Barang</label>
                        <select name="id_barang[]" class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-xs md:text-base item-select" required>
                            <option value="">Pilih Barang</option>
                            @foreach($barang as $item)
                            <option value="{{ $item->id_barang }}" {{ $detail->id_barang == $item->id_barang ? 'selected' : '' }} data-harga="{{ $item->harga_jual }}" data-stok="{{ $item->stok }}">
                                {{ $item->nama_barang }} (Stok: {{ $item->stok }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-sm md:text-base text-gray-700 font-medium mb-2">Jumlah</label>
                        <input type="number" name="jumlah[]" value="{{ $detail->jumlah }}" min="1" class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-xs md:text-base item-quantity" required>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-sm md:text-base text-gray-700 font-medium mb-2">Subtotal</label>
                        <input type="text" class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md bg-gray-100 text-xs md:text-base item-subtotal" readonly value="Rp {{ number_format($detail->subtotal, 0, ',', '.') }}">
                    </div>
                    <div class="md:col-span-1 flex items-end">
                        <button type="button" class="remove-item-btn bg-red-500 text-white px-3 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-red-600 w-full">Hapus</button>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-4 md:mt-6 text-right">
                <strong class="text-sm md:text-base">Total: Rp <span id="totalAmount">{{ number_format($transaksi->total, 0, ',', '.') }}</span></strong>
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row gap-3 sm:justify-end sm:space-x-4">
            <a href="{{ route('transaksi.index') }}" class="bg-gray-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-gray-600 text-center">Batal</a>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-blue-600">Update Transaksi</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let itemIndex = {{ count($transaksi->detailTransaksi) }};

    // Function to calculate subtotal
    function calculateSubtotal(row) {
        const select = row.querySelector('.item-select');
        const quantityInput = row.querySelector('.item-quantity');
        const subtotalInput = row.querySelector('.item-subtotal');

        const selectedOption = select.options[select.selectedIndex];
        const harga = selectedOption.getAttribute('data-harga');
        const quantity = quantityInput.value;

        if (harga && quantity) {
            const subtotal = harga * quantity;
            subtotalInput.value = 'Rp ' + subtotal.toLocaleString('id-ID');
            return subtotal;
        }
        return 0;
    }

    // Function to calculate total
    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const select = row.querySelector('.item-select');
            const quantityInput = row.querySelector('.item-quantity');

            const selectedOption = select.options[select.selectedIndex];
            const harga = selectedOption.getAttribute('data-harga');
            const quantity = quantityInput.value;

            if (harga && quantity) {
                total += harga * quantity;
            }
        });
        document.getElementById('totalAmount').textContent = total.toLocaleString('id-ID');
    }

    // Add item button
    document.getElementById('addItemBtn').addEventListener('click', function() {
        const container = document.getElementById('itemsContainer');
        const row = document.createElement('div');
        row.className = 'item-row grid grid-cols-1 md:grid-cols-12 gap-3 md:gap-4 mb-3 md:mb-4 p-3 md:p-4 border border-gray-200 rounded-md';
        row.innerHTML = `
            <div class="md:col-span-5">
                <label class="block text-sm md:text-base text-gray-700 font-medium mb-2">Barang</label>
                <select name="id_barang[]" class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-xs md:text-base item-select" required>
                    <option value="">Pilih Barang</option>
                    @foreach($barang as $item)
                    <option value="{{ $item->id_barang }}" data-harga="{{ $item->harga_jual }}" data-stok="{{ $item->stok }}">
                        {{ $item->nama_barang }} (Stok: {{ $item->stok }})
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-3">
                <label class="block text-sm md:text-base text-gray-700 font-medium mb-2">Jumlah</label>
                <input type="number" name="jumlah[]" min="1" class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-xs md:text-base item-quantity" required>
            </div>
            <div class="md:col-span-3">
                <label class="block text-sm md:text-base text-gray-700 font-medium mb-2">Subtotal</label>
                <input type="text" class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md bg-gray-100 text-xs md:text-base item-subtotal" readonly value="Rp 0">
            </div>
            <div class="md:col-span-1 flex items-end">
                <button type="button" class="remove-item-btn bg-red-500 text-white px-3 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-red-600 w-full">Hapus</button>
            </div>
        `;
        container.appendChild(row);
        itemIndex++;
        attachEventListeners(row);
    });

    // Remove item button
    function attachEventListeners(row) {
        const removeBtn = row.querySelector('.remove-item-btn');
        const select = row.querySelector('.item-select');
        const quantityInput = row.querySelector('.item-quantity');

        removeBtn.addEventListener('click', function() {
            row.remove();
            calculateTotal();
        });

        select.addEventListener('change', function() {
            calculateSubtotal(row);
            calculateTotal();
        });

        quantityInput.addEventListener('input', function() {
            calculateSubtotal(row);
            calculateTotal();
        });
    }

    // Attach event listeners to existing items
    document.querySelectorAll('.item-row').forEach(row => {
        attachEventListeners(row);
    });

    // Initial calculation
    calculateTotal();
});
</script>
@endsection
