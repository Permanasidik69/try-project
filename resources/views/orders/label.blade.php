<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping Label</title>
    <style>
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            color: #111827;
            margin: 0;
            padding: 16px;
        }
        .label {
            border: 1px solid #374151;
            padding: 14px;
            width: 100%;
        }
        .label h1 {
            margin: 0 0 8px;
            font-size: 16px;
        }
        .label p {
            margin: 4px 0;
            font-size: 12px;
        }
        .barcode {
            margin-top: 12px;
            width: 100%;
            height: 60px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="label">
        <h1>Shipping Label</h1>
        <p><strong>Invoice:</strong> {{ $order->order_number ?? 'INV-' . $order->id }}</p>
        <p><strong>Customer:</strong> {{ $order->customer_name }}</p>
        <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
        <p><strong>Payment:</strong> {{ ucfirst($order->payment_status ?? 'pending') }}</p>
        <p><strong>Logistics:</strong> {{ $order->payment_method ? ucfirst($order->payment_method) : 'Unknown' }}</p>
        <p><strong>Total Qty:</strong> {{ $order->items->sum('quantity') }}</p>
        <div class="barcode">BARCODE / SHIPMENT INFO</div>
    </div>
</body>
</html>
