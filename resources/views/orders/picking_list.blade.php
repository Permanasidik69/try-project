<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Picking List</title>
    <style>
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            color: #111827;
            margin: 0;
            padding: 20px;
        }

        .header {
            margin-bottom: 24px;
            border-bottom: 1px solid #d1d5db;
            padding-bottom: 12px;
        }

        .order-block {
            margin-bottom: 32px;
            page-break-inside: avoid;
        }

        .order-meta {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
            flex-wrap: wrap;
            gap: 8px;
        }

        .order-meta div {
            font-size: 13px;
        }

        .order-title {
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 6px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table th,
        .table td {
            border: 1px solid #d1d5db;
            padding: 8px 10px;
            text-align: left;
            vertical-align: middle;
            font-size: 12px;
        }

        .table th {
            background: #f8fafc;
            font-weight: 700;
        }

        .product-image {
            width: 90px;
            height: 90px;
            object-fit: contain;
            display: block;
        }

        .product-cell {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .product-name {
            font-size: 12px;
            line-height: 1.25;
        }

        .summary {
            margin-top: 10px;
            font-size: 12px;
            font-weight: 700;
        }

        .invoice-label {
            font-size: 12px;
            color: #374151;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin:0; font-size:20px; text-align:center;">Picking List</h1>
        <p style="margin:8px 0 0; font-size:12px; color:#4b5563; text-align:left;">Tanggal Cetak: {{ now()->format('d-m-Y H:i') }}</p>
    </div>

    @php
        $groupedProducts = [];
        $totalQty = 0;
        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $sku = $item->product->sku;
                if (!isset($groupedProducts[$sku])) {
                    $groupedProducts[$sku] = [
                        'product' => $item->product,
                        'qty' => 0,
                        'invoiceQty' => [],
                    ];
                }
                $groupedProducts[$sku]['qty'] += $item->quantity;
                $invoiceCode = $order->order_number ?: ('INV-' . $order->id);
                if (!isset($groupedProducts[$sku]['invoiceQty'][$invoiceCode])) {
                    $groupedProducts[$sku]['invoiceQty'][$invoiceCode] = 0;
                }
                $groupedProducts[$sku]['invoiceQty'][$invoiceCode] += $item->quantity;
                $totalQty += $item->quantity;
            }
        }
    @endphp

    <p style="margin:8px 0 12px; font-size:12px; color:#4b5563; text-align:left;">Total Produk: {{ $totalQty }}</p>

    <table class="table">
        <thead>
            <tr>
                <th style="width: 50px; text-align: center;">Gambar</th>
                <th style="width: 270px; text-align: center;">Nama Produk</th>
                <th style="width: 50px; text-align: center;">TotalQty</th>
                <th style="width: 90px; text-align: center;">InvoiceID</th>
            </tr>
        </thead>
        <tbody>
            @foreach($groupedProducts as $sku => $data)
                @php
                    $item = $data['product'];
                    $imagePath = storage_path('app/public/' . ($item->image ?? ''));
                    if (!file_exists($imagePath) || empty($item->image)) {
                        $imagePath = public_path('images/product-placeholder.svg');
                    }
                    $imageData = '';
                    if (file_exists($imagePath)) {
                        $type = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
                        $dataContent = file_get_contents($imagePath);
                        if ($dataContent !== false) {
                            $imageType = $type === 'svg' ? 'svg+xml' : ($type === 'jpg' ? 'jpeg' : $type);
                            $imageData = 'data:image/' . $imageType . ';base64,' . base64_encode($dataContent);
                        }
                    }
                @endphp
                <tr>
                    <td style="text-align: center;">
                        <img src="{{ $imageData }}" alt="{{ $item->name }}" class="product-image">
                    </td>
                    <td>
                        <div class="product-cell">
                            <div class="product-name">{{ $item->name }}</div>
                        </div>
                    </td>
                    <td style="text-align: center;">{{ $data['qty'] }}</td>
                    <td style="text-align: left; width: 200px;">
                        {{ implode(', ', array_map(function ($code, $qty) {
                            return $code . ' (' . $qty . ')';
                        }, array_keys($data['invoiceQty']), $data['invoiceQty'])) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
