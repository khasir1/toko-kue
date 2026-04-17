@extends('layouts.app')
@section('page-title', 'Penjualan')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-primary-900">Catat Penjualan</h1>
        <p class="text-gray-500 text-sm mt-1">Input transaksi penjualan baru</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('export.sales.pdf') }}" class="px-5 py-2.5 bg-danger-600 hover:bg-danger-500 text-white rounded-xl transition shadow-md flex items-center">
            <i class="fa-solid fa-file-pdf mr-2"></i> PDF
        </a>
        <a href="{{ route('export.sales') }}" class="px-5 py-2.5 bg-success-600 hover:bg-success-500 text-white rounded-xl transition shadow-md flex items-center">
            <i class="fa-solid fa-file-excel mr-2"></i> Excel
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-card border border-gray-100 p-6 sticky top-24">
            <h3 class="text-lg font-semibold text-primary-900 mb-4 flex items-center">
                <i class="fa-solid fa-cart-plus mr-2 text-primary-500"></i> Form Transaksi
            </h3>
            
            <form action="{{ route('sales.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Kue</label>
                    <select name="product_id" id="productSelect" class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-white focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition" onchange="hitungTotal()" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" data-price="{{ $p->price }}">{{ $p->name }} (Stok: {{ $p->stock }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pelanggan</label>
                    <input type="text" name="customer_name" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition" placeholder="Opsional">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah (Qty)</label>
                    <input type="number" name="quantity" id="qtyInput" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition" placeholder="0" min="1" oninput="hitungTotal()" required>
                </div>

                <div class="mb-6 bg-primary-50 p-4 rounded-xl">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-gray-700">Total Harga:</span>
                        <span id="totalDisplay" class="text-xl font-bold text-primary-700">Rp 0</span>
                    </div>
                </div>

                <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white font-semibold rounded-xl shadow-lg transition transform hover:scale-[1.02]">
                    <i class="fa-solid fa-check mr-2"></i> Simpan Transaksi
                </button>
            </form>
        </div>
    </div>

    <!-- History -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-card border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h3 class="text-lg font-semibold text-primary-900">Riwayat Transaksi</h3>
            </div>
            <div class="overflow-y-auto max-h-[500px]">
                <table class="w-full">
                    <thead class="bg-primary-50 sticky top-0">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-primary-700 uppercase">Pelanggan</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-primary-700 uppercase">Kue</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-primary-700 uppercase">Qty</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-primary-700 uppercase">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-primary-700 uppercase">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($recent as $s)
                        <tr class="hover:bg-primary-50 transition">
                            <td class="px-6 py-3 text-sm">{{ $s->customer_name ?? '-' }}</td>
                            <td class="px-6 py-3 text-sm font-medium">{{ $s->product->name }}</td>
                            <td class="px-6 py-3 text-sm">{{ $s->quantity }}</td>
                            <td class="px-6 py-3 text-sm font-semibold text-success-600">Rp {{ number_format($s->total_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-3 text-sm text-gray-500">{{ $s->created_at->format('H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function hitungTotal() {
    const select = document.getElementById('productSelect');
    const qty = document.getElementById('qtyInput').value || 0;
    const option = select.options[select.selectedIndex];
    if (option && option.getAttribute('data-price')) {
        const price = parseFloat(option.getAttribute('data-price'));
        const total = price * qty;
        document.getElementById('totalDisplay').innerText = 'Rp ' + total.toLocaleString('id-ID');
    } else {
        document.getElementById('totalDisplay').innerText = 'Rp 0';
    }
}
</script>
@endsection