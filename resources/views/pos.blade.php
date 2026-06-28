@extends('layouts.app')

@section('title', 'POS')

@section('content')
    <div class="space-y-8">
        <header class="space-y-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h1 class="text-3xl font-semibold">Point of Sales</h1>
                    <p class="mt-1 text-sm text-slate-600">Buat pesanan baru dan kirim langsung ke Order Management System.</p>
                </div>
               </div>

            <div class="rounded-xl bg-gradient-to-r from-indigo-500 via-sky-500 to-emerald-400 p-6 text-white">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-xl font-bold">Campaign Mingguan</h2>
                        <p class="mt-1 text-sm opacity-90">Dapatkan diskon khusus untuk produk pilihan minggu ini.</p>
                    </div>
                    <div class="text-sm sm:text-right">
                        <div>Promo: Diskon 10% untuk pembelian di atas Rp 100.000</div>
                    </div>
                </div>
            </div>
        </header>

        @if(session('success'))
            <div class="rounded-md bg-emerald-50 p-4 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <div id="successModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/50 px-4 py-6" data-message="{{ session('success') }}">
            <div class="w-full max-w-md rounded-3xl bg-white p-6 text-center shadow-2xl">
                <h3 class="text-2xl font-semibold text-slate-900">Pesanan Berhasil Dibuat</h3>
                <p id="successModalMessage" class="mt-3 text-sm text-slate-600"></p>
                <button id="closeSuccessModal" type="button" class="mt-6 inline-flex rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Tutup</button>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.5fr_1fr]">
            <section class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="mb-4 text-xl font-semibold">Produk Tersedia</h2>
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($products as $product)
                        <div class="group relative overflow-hidden rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                            <div class="aspect-[4/3] w-full overflow-hidden rounded-md bg-slate-50">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                            </div>
                            <div class="mt-3 flex items-start justify-between gap-4">
                                <div>
                                    <h3 class="text-sm font-semibold text-slate-900">{{ $product->name }}</h3>
                                    <p class="mt-1 text-xs text-slate-500">{{ $product->sku }}</p>
                                </div>
                                <div class="text-right">
                                    @if($product->has_discount)
                                        <div class="text-sm text-rose-600">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                        <div class="text-xs text-slate-400 line-through">Rp {{ number_format($product->original_price, 0, ',', '.') }}</div>
                                    @else
                                        <div class="text-sm text-slate-700">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-4 flex items-center justify-between">
                                <div class="text-sm text-slate-500">Stok: {{ $product->stock }}</div>
                                <button
                                    type="button"
                                    class="add-to-cart inline-flex items-center gap-2 rounded-md bg-slate-900 px-3 py-2 text-sm font-medium text-white hover:bg-slate-800 disabled:cursor-not-allowed disabled:bg-slate-400"
                                    data-product='@json($product)'
                                    @if($product->stock <= 0) disabled @endif
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 7M7 13l-2 8m5-8v8m4-8v8m4-8l2 8"/></svg>
                                    Tambah
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="mb-4 text-xl font-semibold">Keranjang</h2>
                <form action="{{ route('pos.store') }}" method="POST" id="posForm">
                    @csrf
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Nama Pelanggan</label>
                            <input type="text" name="customer_name" id="customer_name" class="w-full rounded-md border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">No. Telepon</label>
                            <input type="text" name="customer_phone" id="customer_phone" class="w-full rounded-md border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
                        </div>
                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-slate-700">Alamat lengkap</label>
                            <textarea name="address" id="address" rows="3" class="w-full rounded-md border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required></textarea>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Kecamatan</label>
                            <input type="text" name="kecamatan" id="kecamatan" class="w-full rounded-md border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Kota / Kabupaten</label>
                            <input type="text" name="city" id="city" class="w-full rounded-md border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Provinsi</label>
                            <input type="text" name="province" id="province" class="w-full rounded-md border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Negara</label>
                            <input type="text" name="country" id="country" value="Indonesia" class="w-full rounded-md border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Kode Pos</label>
                            <input type="text" name="postal_code" id="postal_code" class="w-full rounded-md border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
                        </div>
                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-slate-700">Metode Pembayaran</label>
                            <select name="payment_method" id="payment_method" class="w-full rounded-md border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
                                <option value="">Pilih metode pembayaran</option>
                                <option value="qris">QRIS</option>
                                <option value="bank_transfer">Virtual Account</option>
                                <option value="credit_card">Debit / Kredit</option>
                                <option value="cod">COD</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4 overflow-x-auto rounded-xl border border-slate-200 bg-slate-50">
                        <table class="min-w-full divide-y divide-slate-200 text-left text-sm text-slate-700">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-4 py-3">Item</th>
                                    <th class="px-4 py-3">Qty</th>
                                    <th class="px-4 py-3">Harga</th>
                                    <th class="px-4 py-3">Total</th>
                                    <th class="px-4 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="cartBody" class="divide-y divide-slate-200">
                                <tr>
                                    <td class="px-4 py-6 text-slate-500" colspan="5">Keranjang kosong</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mb-6 flex items-center justify-between rounded-2xl bg-slate-100 px-4 py-4 text-sm text-slate-700">
                        <span>Total Pesanan:</span>
                        <span id="cartTotal">Rp 0</span>
                    </div>

                    <div id="cartInputs"></div>

                    <button type="submit" class="w-full rounded-md bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-800">Simpan Pesanan ke OMS</button>
                </form>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    @if(session('snap_token'))
        <meta name="snap-token" content="{{ session('snap_token') }}">
        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
    @endif
    @vite(['resources/js/pos.js','resources/js/midtrans.js'])
@endpush
