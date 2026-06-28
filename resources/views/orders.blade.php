    @extends('layouts.app')

@section('title', 'OMS')

@section('content')
    <div class="space-y-4">
        @if(session('success'))
            <div class="rounded-md bg-emerald-50 p-3 text-sm text-slate-800">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="rounded-md bg-rose-50 p-3 text-sm text-rose-800">
                {{ session('error') }}
            </div>
        @endif

        <form id="picking-list-form" action="{{ route('orders.pickingList') }}" method="POST" target="_blank">
            @csrf
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="text-sm text-slate-600">Centang invoice untuk cetak picking list.</div>
                <button id="print-picking-list" type="submit" disabled class="inline-flex items-center rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 disabled:cursor-not-allowed disabled:bg-slate-300 disabled:text-slate-500">
                    Print Picking List
                </button>
            </div>

            <div class="mt-4 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap gap-2 border-b border-slate-200 bg-slate-50 p-4">
                    @php
                        $tabs = [
                            'all' => 'All',
                            'pending_payment' => 'Pending payment',
                            'paid' => 'Paid',
                            'ready_to_ship' => 'Ready To Ship',
                            'shipping' => 'Shipping',
                            'completed' => 'Completed',
                            'cancelled' => 'Cancel',
                        ];
                    @endphp
                    @foreach($tabs as $key => $label)
                        <button type="button" class="order-tab rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-400 hover:text-slate-900" data-filter="{{ $key }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm text-slate-700">
                        <thead class="bg-slate-100 text-slate-600">
                            <tr>
                                <th class="px-3 py-3 w-12">
                                    <input id="select-all" type="checkbox" class="h-4 w-4 rounded text-slate-900 focus:ring-slate-500">
                                </th>
                                <th class="px-3 py-3">Product Info</th>
                                <th class="px-3 py-3">Outbound List</th>
                                <th class="px-3 py-3">Logistics</th>
                                <th class="px-3 py-3">Customers</th>
                                <th class="px-3 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($orders as $order)
                                @php
                                    $firstItem = $order->items->first();
                                    $totalQty = $order->items->sum('quantity');
                                    $paymentStatus = $order->payment_status ?? 'pending';
                                    $statusKey = 'all';
                                    if ($order->status === 'cancelled') {
                                        $statusKey = 'cancelled';
                                    } elseif ($order->status === 'completed') {
                                        $statusKey = 'completed';
                                    } elseif ($order->status === 'ready_to_ship') {
                                        $statusKey = 'ready_to_ship';
                                    } elseif ($order->status === 'processing') {
                                        $statusKey = 'paid';
                                    } elseif ($order->status === 'submitted' || $order->oms_status === 'submitted') {
                                        $statusKey = 'ready_to_ship';
                                    } elseif ($order->oms_status === 'shipping' || $order->status === 'shipped') {
                                        $statusKey = 'shipping';
                                    } elseif ($paymentStatus === 'paid' || $order->payment_method === 'cod') {
                                        $statusKey = 'paid';
                                    } elseif ($paymentStatus === 'pending') {
                                        $statusKey = 'pending_payment';
                                    }
                                @endphp
                                <tr class="order-row hover:bg-slate-50" data-filter="{{ $statusKey }}" data-status="{{ $order->status }}" data-payment-status="{{ $paymentStatus }}" data-oms-status="{{ $order->oms_status }}">
                                    <td class="px-3 py-4">
                                        <input type="checkbox" name="order_ids[]" value="{{ $order->id }}" class="select-order h-4 w-4 rounded text-slate-900 focus:ring-slate-500">
                                    </td>
                                    <td class="px-3 py-4">
                                        <div class="space-y-3">
                                            <div class="text-xs text-slate-500">Invoice</div>
                                            <div class="font-semibold text-slate-900">{{ $order->order_number ?? 'INV-' . $order->id }}</div>
                                            <div class="mt-3 flex items-start gap-3">
                                                <img src="{{ $firstItem?->product?->image_url ?? asset('images/product-placeholder.svg') }}" alt="{{ $firstItem?->product->name ?? 'Produk' }}" class="h-20 w-20 rounded-2xl border border-slate-200 object-contain bg-white p-2">
                                                <div class="flex-1 text-sm text-slate-700">
                                                    <div class="font-medium">{{ $firstItem?->product->name ?? 'Produk tidak tersedia' }}</div>
                                                    <div class="mt-1 text-slate-500">SKU: {{ $firstItem?->product->sku ?? '-' }}</div>
                                                    <div class="mt-1 text-slate-500">Harga beli: Rp {{ number_format($firstItem?->unit_price ?? 0, 0, ',', '.') }}</div>
                                                    <div class="mt-1 text-slate-500">Total Qty: {{ $totalQty }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-4 align-top">
                                        <div class="text-sm font-semibold text-slate-900">{{ ucfirst($order->status) }}</div>
                                        <div class="mt-2 text-xs text-slate-500">Payment: {{ ucfirst($paymentStatus) }}</div>
                                        <div class="mt-1 text-xs text-slate-500">SKU: {{ $firstItem?->product->sku ?? '-' }}</div>
                                        <div class="mt-1 text-xs text-slate-500">Gudang: Gudang Utama</div>
                                    </td>
                                    <td class="px-3 py-4 align-top">
                                        <div class="text-sm font-semibold text-slate-900">{{ $order->oms_status ? ucfirst($order->oms_status) : 'Belum ditentukan' }}</div>
                                        <div class="mt-2 text-xs text-slate-500">{{ $order->payment_method ? ucfirst($order->payment_method) : '-' }}</div>
                                    </td>
                                    <td class="px-3 py-4 align-top">
                                        <div class="font-medium text-slate-900">{{ $order->customer_name }}</div>
                                        <div class="mt-1 text-xs text-slate-500">Order date: {{ $order->created_at->format('d-m-Y H:i') }}</div>
                                    </td>
                                    <td class="px-3 py-4 align-top">
                                        <select class="action-select w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 shadow-sm focus:border-slate-500 focus:outline-none" data-order-id="{{ $order->id }}">
                                            <option value="">Pilih aksi</option>
                                            <option value="arrange_shipment">Arrange Shipment</option>
                                            <option value="cancel_order">Cancel Order</option>
                                            <option value="print_picking_list">Print Picking List</option>
                                            <option value="print_shipping_label">Print Shipping Label</option>
                                        </select>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-3 py-6 text-center text-sm text-slate-500">Belum ada pesanan. Buat pesanan dari halaman POS.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </form>

        <form id="single-picking-form" action="{{ route('orders.pickingList') }}" method="POST" target="_blank" class="hidden">
            @csrf
            <input type="hidden" name="order_ids[]" value="">
        </form>

        <form id="single-cancel-form" method="POST" class="hidden">
            @csrf
            <input type="hidden" name="status" value="cancelled">
        </form>

        <form id="single-arrange-form" method="POST" class="hidden">
            @csrf
            <input type="hidden" name="status" value="ready_to_ship">
        </form>
    </div>

@push('scripts')
    <script>
        const tabButtons = document.querySelectorAll('.order-tab');
        const orderRows = document.querySelectorAll('.order-row');
        const printButton = document.getElementById('print-picking-list');
        const selectAll = document.getElementById('select-all');
        const orderCheckboxes = document.querySelectorAll('.select-order');

        const updatePrintButton = () => {
            const anyChecked = Array.from(orderCheckboxes).some(checkbox => checkbox.checked);
            if (printButton) {
                printButton.disabled = !anyChecked;
            }
        };

        const setActiveTab = (selectedKey) => {
            tabButtons.forEach(button => {
                const isActive = button.dataset.filter === selectedKey;
                button.classList.toggle('bg-slate-900', isActive);
                button.classList.toggle('text-white', isActive);
                button.classList.toggle('border-slate-300', !isActive);
                button.classList.toggle('bg-white', !isActive);
            });

            orderRows.forEach(row => {
                const rowKey = row.dataset.filter || 'all';
                row.style.display = selectedKey === 'all' || rowKey === selectedKey ? '' : 'none';
            });
        };

        tabButtons.forEach(button => {
            button.addEventListener('click', () => setActiveTab(button.dataset.filter));
        });

        if (tabButtons.length > 0) {
            const initialTab = new URLSearchParams(window.location.search).get('tab') || 'all';
            setActiveTab(initialTab);
        }

        if (selectAll) {
            selectAll.addEventListener('change', () => {
                orderCheckboxes.forEach(checkbox => {
                    checkbox.checked = selectAll.checked;
                });
                updatePrintButton();
            });
        }

        orderCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                if (selectAll) {
                    selectAll.checked = Array.from(orderCheckboxes).every(item => item.checked);
                }
                updatePrintButton();
            });
        });

        const singlePickingForm = document.getElementById('single-picking-form');
        const singleCancelForm = document.getElementById('single-cancel-form');
        const singleArrangeForm = document.getElementById('single-arrange-form');
        const cancelUrlTemplate = "{{ route('orders.updateStatus', ['order' => 'ORDER_ID_PLACEHOLDER']) }}";
        const arrangeUrlTemplate = "{{ route('orders.arrangeShipment', ['order' => 'ORDER_ID_PLACEHOLDER']) }}";

        const actionSelects = document.querySelectorAll('.action-select');
        const printLabelUrlTemplate = "{{ route('orders.printLabel', ['order' => 'ORDER_ID_PLACEHOLDER']) }}";

        actionSelects.forEach(select => {
            select.addEventListener('change', () => {
                const orderId = select.dataset.orderId;
                const action = select.value;

                if (!action || !orderId) {
                    return;
                }

                if (action === 'print_picking_list') {
                    if (!singlePickingForm) return;
                    singlePickingForm.querySelector('input[name="order_ids[]"]').value = orderId;
                    singlePickingForm.submit();
                }

                if (action === 'cancel_order') {
                    if (!singleCancelForm) return;
                    singleCancelForm.action = cancelUrlTemplate.replace('ORDER_ID_PLACEHOLDER', orderId);
                    singleCancelForm.submit();
                }

                if (action === 'arrange_shipment') {
                    if (!singleArrangeForm) return;
                    singleArrangeForm.action = arrangeUrlTemplate.replace('ORDER_ID_PLACEHOLDER', orderId);
                    singleArrangeForm.submit();
                }

                if (action === 'print_shipping_label') {
                    window.open(printLabelUrlTemplate.replace('ORDER_ID_PLACEHOLDER', orderId), '_blank');
                }

                select.value = '';
            });
        });

        updatePrintButton();
    </script>
@endpush
@endsection
