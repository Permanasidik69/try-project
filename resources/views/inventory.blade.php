@extends('layouts.app')

@section('title', 'Inventory')

@section('content')
    <div class="space-y-8">
        <header class="mb-4 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-semibold">Inventory Management</h1>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('pos.index') }}" class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50">Kembali ke POS</a>
                <button id="openAddModal" type="button" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Tambah Produk</button>
            </div>
        </header>

        @if(session('success'))
            <div class="rounded-md bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif

        <section class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold">Daftar Produk</h2>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.15em] text-slate-500">{{ $products->count() }} produk</span>
            </div>

            <div class="overflow-hidden rounded-3xl border border-slate-200">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-100 text-slate-600">
                        <tr>
                            <th class="px-4 py-4">Produk</th>
                            <th class="px-4 py-4">SKU</th>
                            <th class="px-4 py-4">Harga Coret</th>
                            <th class="px-4 py-4">Harga Jual</th>
                            <th class="px-4 py-4">Stok</th>
                            <th class="px-4 py-4">Reserve</th>
                            <th class="px-4 py-4">Available</th>
                            <th class="px-4 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @foreach($products as $product)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-16 w-16 rounded-2xl object-cover ring-1 ring-slate-200">
                                        <div>
                                            <p class="font-semibold text-slate-900">{{ $product->name }}</p>
                                            <p class="text-xs text-slate-500">{{ Str::limit($product->name, 40) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-slate-600">{{ $product->sku }}</td>
                                <td class="px-4 py-4 text-slate-500">
                                    @if($product->original_price)
                                        <span class="line-through">Rp {{ number_format($product->original_price, 0, ',', '.') }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                @php
                                    $reserve = $activeOrderItems[$product->id]['total'] ?? 0;
                                    $initialStock = $product->stock + $reserve;
                                    $available = $product->stock;
                                @endphp
                                <td class="px-4 py-4 text-slate-900">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="px-4 py-4 text-slate-600">{{ $initialStock }}</td>
                                <td class="px-4 py-4 text-slate-600">
                                    @if($reserve > 0)
                                        <button type="button" class="reserve-button text-indigo-600 underline" data-product-id="{{ $product->id }}" data-product-name="{{ $product->name }}">{{ $reserve }}</button>
                                    @else
                                        {{ $reserve }}
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-slate-600">{{ $available }}</td>
                                <td class="px-4 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        <button type="button" class="openEditModal inline-flex items-center rounded-md bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800" 
                                            data-id="{{ $product->id }}"
                                            data-name="{{ $product->name }}"
                                            data-sku="{{ $product->sku }}"
                                            data-price="{{ $product->price }}"
                                            data-original_price="{{ $product->original_price }}"
                                            data-stock="{{ $product->stock }}"
                                            data-image_url="{{ $product->image_url }}"
                                            data-action="{{ route('inventory.update', $product) }}"
                                        >Edit</button>
                                        <form action="{{ route('inventory.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        @if($products->isEmpty())
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada produk. Tambahkan produk baru untuk mulai menjual.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div id="addProductModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/60 px-4 py-12">
        <div class="modal-panel w-full max-w-2xl transform rounded-3xl bg-white p-6 shadow-2xl transition duration-300 ease-out opacity-0 scale-95">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-semibold text-slate-900">Tambah Produk Baru</h3>
                    <p class="mt-1 text-sm text-slate-500">Isi data produk Visval yang akan dijual di POS.</p>
                </div>
                <button id="closeAddModal" type="button" class="text-slate-500 transition hover:text-slate-900">Tutup</button>
            </div>
            <form action="{{ route('inventory.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Nama Produk</label>
                        <input type="text" name="name" class="mt-1 w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">SKU</label>
                        <input type="text" name="sku" class="mt-1 w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Harga Jual</label>
                        <input type="number" name="price" min="0" class="mt-1 w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Harga Coret</label>
                        <input type="number" name="original_price" min="0" value="100000" class="mt-1 w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Stok</label>
                        <input type="number" name="stock" min="0" value="10" class="mt-1 w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Gambar Produk (opsional)</label>
                    <input type="file" name="image" accept="image/*" class="mt-1 text-sm">
                </div>
                <div class="flex justify-end gap-3 pt-4">
                    <button type="button" id="closeAddModalBottom" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Batal</button>
                    <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editProductModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/60 px-4 py-12">
        <div class="modal-panel w-full max-w-2xl transform rounded-3xl bg-white p-6 shadow-2xl transition duration-300 ease-out opacity-0 scale-95">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-semibold text-slate-900">Edit Produk</h3>
                    <p class="mt-1 text-sm text-slate-500">Perbarui properti produk tanpa meninggalkan halaman.</p>
                </div>
                <button id="closeEditModal" type="button" class="text-slate-500 transition hover:text-slate-900">Tutup</button>
            </div>
            <form id="editProductForm" action="" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Nama Produk</label>
                        <input id="editName" type="text" name="name" class="mt-1 w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">SKU</label>
                        <input id="editSku" type="text" name="sku" class="mt-1 w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Harga Jual</label>
                        <input id="editPrice" type="number" name="price" min="0" class="mt-1 w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Harga Coret</label>
                        <input id="editOriginalPrice" type="number" name="original_price" min="0" class="mt-1 w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Stok</label>
                        <input id="editStock" type="number" name="stock" min="0" class="mt-1 w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Gambar Produk (opsional)</label>
                    <div class="mt-2 flex items-center gap-4">
                        <img id="editImagePreview" src="" alt="Preview produk" class="h-24 w-24 rounded-2xl object-cover ring-1 ring-slate-200">
                        <input type="file" name="image" accept="image/*" class="text-sm">
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-4">
                    <button type="button" id="closeEditModalBottom" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Batal</button>
                    <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="reserveModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/60 px-4 py-12">
        <div class="modal-panel w-full max-w-2xl transform rounded-3xl bg-white p-6 shadow-2xl transition duration-300 ease-out opacity-0 scale-95">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-semibold text-slate-900">Reserve Produk</h3>
                    <p class="mt-1 text-sm text-slate-500">Daftar invoice yang menahan stok untuk produk ini.</p>
                </div>
                <button id="closeReserveModal" type="button" class="text-slate-500 transition hover:text-slate-900">Tutup</button>
            </div>
            <div class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-slate-50 p-4">
                    <div>
                        <div class="text-sm text-slate-500">Produk</div>
                        <div id="reserveProductName" class="mt-1 text-lg font-semibold text-slate-900"></div>
                    </div>
                    <div class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm">Reserve: <span id="reserveTotal">0</span></div>
                </div>
                <div class="flex flex-col gap-3">
                    <div class="grid gap-3 md:grid-cols-[1fr_auto]">
                        <input id="reserveSearchInput" type="text" placeholder="Cari Order ID, Outbound, Store..." class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none" />
                        <button id="reserveClearSearch" type="button" class="inline-flex items-center justify-center rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Reset</button>
                    </div>
                    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-slate-50">
                        <div class="grid min-w-[720px] grid-cols-[2fr_2fr_1.5fr_1fr_1.5fr] gap-4 border-b border-slate-200 px-4 py-3 text-xs uppercase tracking-[0.16em] text-slate-500">
                            <div>Order ID</div>
                            <div>Outbound List</div>
                            <div>Store Name</div>
                            <div>Lock Stock</div>
                            <div>Locked Time</div>
                        </div>
                        <div id="reserveOrdersList" class="divide-y divide-slate-200"></div>
                    </div>
                </div>
                <div id="reservePagination" class="hidden items-center justify-between gap-3 pt-4 text-sm text-slate-600">
                    <div id="reservePageInfo" class="font-medium"></div>
                    <div class="flex items-center gap-2">
                        <button id="reservePrevPage" type="button" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-700 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50">Sebelumnya</button>
                        <button id="reserveNextPage" type="button" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-700 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50">Berikutnya</button>
                    </div>
                </div>
                <div class="flex justify-end">
                    <button id="closeReserveModalBottom" type="button" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const openAddModal = document.getElementById('openAddModal');
        const addProductModal = document.getElementById('addProductModal');
        const closeAddModal = document.getElementById('closeAddModal');
        const closeAddModalBottom = document.getElementById('closeAddModalBottom');

        const openEditButtons = document.querySelectorAll('.openEditModal');
        const editProductModal = document.getElementById('editProductModal');
        const closeEditModal = document.getElementById('closeEditModal');
        const closeEditModalBottom = document.getElementById('closeEditModalBottom');
        const editProductForm = document.getElementById('editProductForm');
        const editName = document.getElementById('editName');
        const editSku = document.getElementById('editSku');
        const editPrice = document.getElementById('editPrice');
        const editOriginalPrice = document.getElementById('editOriginalPrice');
        const editStock = document.getElementById('editStock');
        const editImagePreview = document.getElementById('editImagePreview');

        const animateOpen = (modal) => {
            const panel = modal.querySelector('.modal-panel');
            if (!panel) return;
            modal.classList.remove('hidden');
            panel.classList.remove('opacity-0', 'scale-95');
            panel.classList.add('opacity-100', 'scale-100');
        };

        const animateClose = (modal) => {
            const panel = modal.querySelector('.modal-panel');
            if (!panel) {
                modal.classList.add('hidden');
                return;
            }
            panel.classList.add('opacity-0', 'scale-95');
            panel.classList.remove('opacity-100', 'scale-100');
            setTimeout(() => modal.classList.add('hidden'), 250);
        };

        openAddModal?.addEventListener('click', () => animateOpen(addProductModal));
        closeAddModal?.addEventListener('click', () => animateClose(addProductModal));
        closeAddModalBottom?.addEventListener('click', () => animateClose(addProductModal));
        addProductModal?.addEventListener('click', (event) => {
            if (event.target === addProductModal) {
                animateClose(addProductModal);
            }
        });

        closeEditModal?.addEventListener('click', () => animateClose(editProductModal));
        closeEditModalBottom?.addEventListener('click', () => animateClose(editProductModal));
        editProductModal?.addEventListener('click', (event) => {
            if (event.target === editProductModal) {
                animateClose(editProductModal);
            }
        });

        openEditButtons?.forEach(button => {
            button.addEventListener('click', () => {
                editProductForm.action = button.dataset.action;
                editName.value = button.dataset.name;
                editSku.value = button.dataset.sku;
                editPrice.value = button.dataset.price;
                editOriginalPrice.value = button.dataset.original_price || '';
                editStock.value = button.dataset.stock;
                editImagePreview.src = button.dataset.image_url;
                animateOpen(editProductModal);
            });
        });

        const reserveData = @json($activeOrderItems);
        const reserveModal = document.getElementById('reserveModal');
        const reserveProductName = document.getElementById('reserveProductName');
        const reserveTotal = document.getElementById('reserveTotal');
        const reserveOrdersList = document.getElementById('reserveOrdersList');
        const reservePagination = document.getElementById('reservePagination');
        const reservePageInfo = document.getElementById('reservePageInfo');
        const reservePrevPage = document.getElementById('reservePrevPage');
        const reserveNextPage = document.getElementById('reserveNextPage');
        const reserveSearchInput = document.getElementById('reserveSearchInput');
        const reserveClearSearch = document.getElementById('reserveClearSearch');
        const closeReserveModal = document.getElementById('closeReserveModal');
        const closeReserveModalBottom = document.getElementById('closeReserveModalBottom');

        const reserveItemsPerPage = 5;
        let reserveCurrentPage = 1;
        let reserveCurrentDetails = null;
        let reserveFilteredOrders = [];

        const normalizeSearch = (value) => String(value || '').trim().toLowerCase();

        const renderReserveOrders = () => {
            if (!reserveCurrentDetails || reserveFilteredOrders.length === 0) {
                reserveOrdersList.innerHTML = '<div class="rounded-2xl bg-slate-50 p-4 text-slate-600">Tidak ada reserve untuk produk ini.</div>';
                reservePagination.classList.add('hidden');
                return;
            }

            const totalPages = Math.max(1, Math.ceil(reserveFilteredOrders.length / reserveItemsPerPage));
            reserveCurrentPage = Math.min(Math.max(1, reserveCurrentPage), totalPages);

            const startIndex = (reserveCurrentPage - 1) * reserveItemsPerPage;
            const pageOrders = reserveFilteredOrders.slice(startIndex, startIndex + reserveItemsPerPage);

            reserveOrdersList.innerHTML = '';
            pageOrders.forEach(item => {
                const row = document.createElement('div');
                row.className = 'grid min-w-[720px] grid-cols-[2fr_2fr_1.5fr_1fr_1.5fr] gap-4 px-4 py-4 text-sm text-slate-700';
                row.innerHTML = `
                    <div class="font-medium text-slate-900">${item.order_number}</div>
                    <div>${item.outbound_list}</div>
                    <div>${item.store_name}</div>
                    <div class="font-semibold text-slate-900">${item.quantity}</div>
                    <div>${item.reserve_time}</div>
                `;
                reserveOrdersList.appendChild(row);
            });

            reservePagination.classList.remove('hidden');
            reservePageInfo.textContent = `Halaman ${reserveCurrentPage} dari ${totalPages} • Menampilkan ${pageOrders.length} dari ${reserveFilteredOrders.length}`;
            reservePrevPage.disabled = reserveCurrentPage <= 1;
            reserveNextPage.disabled = reserveCurrentPage >= totalPages;
        };

        const filterReserveOrders = () => {
            const query = normalizeSearch(reserveSearchInput.value);
            if (!query) {
                reserveFilteredOrders = reserveCurrentDetails.orders.slice();
            } else {
                reserveFilteredOrders = reserveCurrentDetails.orders.filter(item => {
                    const searchString = [item.order_number, item.outbound_list, item.store_name, item.reserve_time, item.quantity].join(' ').toLowerCase();
                    return searchString.includes(query);
                });
            }
            reserveCurrentPage = 1;
            renderReserveOrders();
        };

        const renderReserveModal = (productId, productName) => {
            reserveCurrentDetails = reserveData[productId] ?? { total: 0, orders: [] };
            reserveFilteredOrders = reserveCurrentDetails.orders.slice();
            reserveCurrentPage = 1;
            reserveProductName.textContent = productName;
            reserveTotal.textContent = reserveCurrentDetails.total;
            reserveSearchInput.value = '';
            renderReserveOrders();
        };

        reservePrevPage?.addEventListener('click', () => {
            reserveCurrentPage -= 1;
            renderReserveOrders();
        });

        reserveNextPage?.addEventListener('click', () => {
            reserveCurrentPage += 1;
            renderReserveOrders();
        });

        reserveSearchInput?.addEventListener('input', filterReserveOrders);
        reserveClearSearch?.addEventListener('click', () => {
            reserveSearchInput.value = '';
            filterReserveOrders();
        });

        document.querySelectorAll('.reserve-button').forEach(button => {
            button.addEventListener('click', () => {
                renderReserveModal(button.dataset.productId, button.dataset.productName);
                animateOpen(reserveModal);
            });
        });

        closeReserveModal?.addEventListener('click', () => animateClose(reserveModal));
        closeReserveModalBottom?.addEventListener('click', () => animateClose(reserveModal));
        reserveModal?.addEventListener('click', (event) => {
            if (event.target === reserveModal) {
                animateClose(reserveModal);
            }
        });
    </script>
@endpush

