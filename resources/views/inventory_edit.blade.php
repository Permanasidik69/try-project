@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <div class="mx-auto max-w-3xl space-y-8 px-0 sm:px-6 lg:px-8">
        <header class="mb-4">
            <h1 class="text-3xl font-semibold">Edit Produk</h1>
            <p class="mt-1 text-sm text-slate-600">Perbarui data stok, harga, atau SKU produk.</p>
        </header>

        <form action="{{ route('inventory.update', $inventory) }}" method="POST" enctype="multipart/form-data" class="space-y-6 rounded-3xl bg-white p-8 shadow-sm">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $inventory->name) }}" class="mt-2 w-full rounded-md border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">SKU</label>
                <input type="text" name="sku" value="{{ old('sku', $inventory->sku) }}" class="mt-2 w-full rounded-md border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Harga</label>
                    <input type="number" name="price" min="0" value="{{ old('price', $inventory->price) }}" class="mt-2 w-full rounded-md border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Stok</label>
                    <input type="number" name="stock" min="0" value="{{ old('stock', $inventory->stock) }}" class="mt-2 w-full rounded-md border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Harga Asli (opsional)</label>
                <input type="number" name="original_price" min="0" value="{{ old('original_price', $inventory->original_price) }}" class="mt-2 w-full rounded-md border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Gambar Produk (opsional)</label>
                <div class="mt-2 flex items-center gap-4">
                    <img src="{{ $inventory->image_url }}" alt="{{ $inventory->name }}" class="h-24 w-24 rounded-md object-cover">
                    <input type="file" name="image" accept="image/*" class="text-sm">
                </div>
            </div>
            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('inventory.index') }}" class="inline-flex items-center rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Batal</a>
                <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
