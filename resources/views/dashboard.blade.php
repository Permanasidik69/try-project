@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="space-y-8">
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-semibold">Admin Dashboard</h1>
                    <p class="mt-1 text-sm text-slate-600">Ringkasan pesanan, pembayaran, dan stok produk.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('pos.index') }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">POS</a>
                    <a href="{{ route('orders.index') }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">OMS</a>
                    <a href="{{ route('inventory.index') }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Inventory</a>
                </div>
            </header>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="rounded-3xl bg-slate-50 p-6 shadow-sm ring-1 ring-slate-200">
                    <h2 class="text-sm font-semibold uppercase tracking-[0.16em] text-slate-500">Total Produk</h2>
                    <p class="mt-4 text-4xl font-semibold text-slate-900">{{ $totalProducts }}</p>
                </div>
                <div class="rounded-3xl bg-slate-50 p-6 shadow-sm ring-1 ring-slate-200">
                    <h2 class="text-sm font-semibold uppercase tracking-[0.16em] text-slate-500">Pesanan Dibayar</h2>
                    <p class="mt-4 text-4xl font-semibold text-emerald-600">{{ $paidOrders }}</p>
                </div>
                <div class="rounded-3xl bg-slate-50 p-6 shadow-sm ring-1 ring-slate-200">
                    <h2 class="text-sm font-semibold uppercase tracking-[0.16em] text-slate-500">Pesanan Tertunda</h2>
                    <p class="mt-4 text-4xl font-semibold text-amber-600">{{ $pendingOrders }}</p>
                </div>
            </div>
        </div>

        <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-xl font-semibold">Produk Stok Rendah</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($lowStockProducts as $product)
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <p class="font-semibold">{{ $product->name }}</p>
                        <p class="text-sm text-slate-500">SKU {{ $product->sku }}</p>
                        <p class="mt-2 text-sm text-slate-700">Stok: {{ $product->stock }}</p>
                    </div>
                @empty
                    <div class="col-span-full rounded-2xl border border-slate-200 bg-slate-50 p-4 text-slate-600">Semua produk memiliki stok aman.</div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
