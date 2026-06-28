@extends('layouts.app')

@section('title', 'POS Fullscreen')

@push('styles')
    <style>
        body { margin: 0; min-height: 100vh; }
        .fullscreen-app { min-height: 100vh; display: flex; flex-direction: column; background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%); }
        .fullscreen-header { padding: 1rem 1.5rem; display: flex; justify-content: space-between; align-items: center; gap: 1rem; color: #fff; }
        .fullscreen-header h1 { font-size: clamp(1.75rem, 3vw, 2.75rem); }
        .fullscreen-content { flex: 1; display: grid; grid-template-columns: 1.75fr 1fr; gap: 1.25rem; padding: 1rem; }
        .panel { background: rgba(255,255,255,.07); backdrop-filter: blur(18px); border: 1px solid rgba(255,255,255,.12); border-radius: 1.25rem; padding: 1.25rem; color: #f8fafc; }
        .product-card { display: flex; justify-content: space-between; align-items: center; padding: 1rem; border-radius: 1rem; border: 1px solid rgba(255,255,255,.08); background: rgba(15,23,42,.8); }
        .product-card strong { font-size: 1rem; }
        .btn-primary { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; border-radius: .85rem; border: none; padding: .85rem 1.25rem; font-weight: 700; cursor: pointer; background: #0ea5e9; color: white; }
        .btn-secondary { display: inline-flex; align-items: center; justify-content: center; border-radius: .85rem; border: 1px solid rgba(255,255,255,.16); padding: .8rem 1.15rem; color: white; background: transparent; }
        .cart-table { width: 100%; border-collapse: collapse; }
        .cart-table th, .cart-table td { padding: .95rem .75rem; border-bottom: 1px solid rgba(255,255,255,.08); }
        .cart-footer { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 1rem; align-items: center; margin-top: 1rem; }
        .cart-summary { color: #e2e8f0; font-size: 1rem; }
        @media (max-width: 1024px) { .fullscreen-content { grid-template-columns: 1fr; } }
        @media (max-width: 640px) { .fullscreen-header { flex-direction: column; align-items: flex-start; } }
    </style>
@endpush

@push('head')
    @if(session('snap_token'))
        <meta name="snap-token" content="{{ session('snap_token') }}">
        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
    @endif
@endpush

@section('content')
    <div class="fullscreen-app">
        <header class="fullscreen-header">
            <div>
                <h1>POS Layar Penuh</h1>
                <p class="text-slate-300">Cocok untuk perangkat web maupun Android melalui browser.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('orders.index') }}" class="btn-secondary">Lihat OMS</a>
                <a href="{{ route('inventory.index') }}" class="btn-secondary">Inventory</a>
            </div>
        </header>

        <div class="fullscreen-content">
            <section class="panel">
                <div class="mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-xl font-bold">Produk</h2>
                            <p class="text-slate-300">Pilih item untuk ditambahkan ke keranjang.</p>
                        </div>
                    </div>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($products as $product)
                            <div class="rounded-2xl bg-slate-900/30 p-3">
                                <div class="mb-3 aspect-[4/3] w-full overflow-hidden rounded-md bg-slate-800">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                </div>
                                <div class="flex items-start justify-between">
                                    <div>
                                        <h3 class="text-sm font-semibold text-white">{{ $product->name }}</h3>
                                        <p class="mt-1 text-xs text-slate-300">{{ $product->sku }}</p>
                                    </div>
                                    <div class="text-right">
                                        @if($product->has_discount)
                                            <div class="text-sm text-emerald-300">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                            <div class="text-xs text-slate-400 line-through">Rp {{ number_format($product->original_price, 0, ',', '.') }}</div>
                                        @else
                                            <div class="text-sm text-slate-200">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-3 flex items-center justify-between">
                                    <div class="text-xs text-slate-300">Stok: {{ $product->stock }}</div>
                                    <button
                                        type="button"
                                        class="btn-primary add-to-cart"
                                        data-product='@json($product)'
                                        @if($product->stock <= 0) disabled @endif
                                    >
                                        Tambah
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="panel">
                <div class="mb-6 flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold">Keranjang</h2>
                        <p class="text-slate-300">Review pesanan sebelum checkout.</p>
                    </div>
                </div>

                <form action="{{ route('pos.store') }}" method="POST" id="posForm">
                    @csrf
                    <div class="grid gap-4 lg:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Nama Pelanggan</label>
                            <input type="text" name="customer_name" id="customer_name" class="mt-2 w-full rounded-2xl border border-slate-600 bg-slate-900 px-4 py-3 text-white placeholder:text-slate-500" placeholder="Nama pelanggan" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300">No. Telepon</label>
                            <input type="text" name="customer_phone" id="customer_phone" class="mt-2 w-full rounded-2xl border border-slate-600 bg-slate-900 px-4 py-3 text-white placeholder:text-slate-500" placeholder="Nomor telepon" required>
                        </div>
                        <div class="lg:col-span-2">
                            <label class="block text-sm font-medium text-slate-300">Alamat lengkap</label>
                            <textarea name="address" id="address" rows="3" class="mt-2 w-full rounded-2xl border border-slate-600 bg-slate-900 px-4 py-3 text-white placeholder:text-slate-500" placeholder="Alamat pengiriman" required></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Kecamatan</label>
                            <input type="text" name="kecamatan" id="kecamatan" class="mt-2 w-full rounded-2xl border border-slate-600 bg-slate-900 px-4 py-3 text-white placeholder:text-slate-500" placeholder="Kecamatan">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Kota / Kabupaten</label>
                            <input type="text" name="city" id="city" class="mt-2 w-full rounded-2xl border border-slate-600 bg-slate-900 px-4 py-3 text-white placeholder:text-slate-500" placeholder="Kota atau kabupaten" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Provinsi</label>
                            <input type="text" name="province" id="province" class="mt-2 w-full rounded-2xl border border-slate-600 bg-slate-900 px-4 py-3 text-white placeholder:text-slate-500" placeholder="Provinsi" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Negara</label>
                            <input type="text" name="country" id="country" value="Indonesia" class="mt-2 w-full rounded-2xl border border-slate-600 bg-slate-900 px-4 py-3 text-white placeholder:text-slate-500" placeholder="Negara" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Kode Pos</label>
                            <input type="text" name="postal_code" id="postal_code" class="mt-2 w-full rounded-2xl border border-slate-600 bg-slate-900 px-4 py-3 text-white placeholder:text-slate-500" placeholder="Kode pos" required>
                        </div>
                        <div class="lg:col-span-2">
                            <label class="block text-sm font-medium text-slate-300">Metode Pembayaran</label>
                            <select name="payment_method" id="payment_method" class="mt-2 w-full rounded-2xl border border-slate-600 bg-slate-900 px-4 py-3 text-white placeholder:text-slate-500" required>
                                <option value="">Pilih metode pembayaran</option>
                                <option value="qris">QRIS</option>
                                <option value="bank_transfer">Virtual Account</option>
                                <option value="credit_card">Debit / Kredit</option>
                                <option value="cod">COD</option>
                            </select>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-3xl border border-slate-700 bg-slate-950">
                        <table class="cart-table text-slate-200">
                            <thead class="bg-slate-900 text-slate-300">
                                <tr>
                                    <th>Item</th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th>Total</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="cartBody" class="bg-slate-950">
                                <tr>
                                    <td class="px-4 py-5 text-slate-500" colspan="5">Keranjang kosong</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="cart-footer">
                        <div class="cart-summary">Total: <span id="cartTotal">Rp 0</span></div>
                        <button type="submit" class="btn-primary">Checkout ke OMS</button>
                    </div>

                    <div id="cartInputs"></div>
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
