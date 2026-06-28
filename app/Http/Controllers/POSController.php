<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\MidtransClient;
use App\Services\OmsClient;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class POSController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get();

        return view('pos', [
            'products' => $products,
        ]);
    }

    public function fullscreen()
    {
        $products = Product::orderBy('name')->get();

        return view('pos_fullscreen', compact('products'));
    }

    public function storeOrder(Request $request, OmsClient $oms, MidtransClient $midtrans)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:50',
            'address' => 'required|string|max:1000',
            'kecamatan' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
            'payment_method' => 'required|in:qris,bank_transfer,credit_card,cod',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $products = Product::whereIn('id', array_column($data['items'], 'product_id'))
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        $totalAmount = 0;
        $orderItems = [];

        foreach ($data['items'] as $item) {
            $product = $products[$item['product_id']];
            $quantity = (int) $item['quantity'];

            if ($product->stock < $quantity) {
                throw ValidationException::withMessages([
                    'items' => ["Stok untuk produk {$product->name} tidak cukup."],
                ]);
            }

            $unitPrice = $product->price;
            $lineTotal = bcmul((string) $quantity, (string) $unitPrice, 2);
            $totalAmount = bcadd((string) $totalAmount, $lineTotal, 2);

            $orderItems[] = new OrderItem([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
            ]);
        }

        DB::transaction(function () use ($data, $orderItems, $totalAmount, $products, &$order) {
            $orderNumber = now()->format('Ymd') . Str::upper(Str::random(8));
            while (Order::where('order_number', $orderNumber)->exists()) {
                $orderNumber = now()->format('Ymd') . Str::upper(Str::random(8));
            }

            $order = Order::create([
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'address' => $data['address'],
                'kecamatan' => $data['kecamatan'],
                'city' => $data['city'],
                'province' => $data['province'],
                'country' => $data['country'],
                'postal_code' => $data['postal_code'],
                'order_number' => $orderNumber,
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'payment_method' => $data['payment_method'],
                'payment_status' => $data['payment_method'] === 'cod' ? 'paid' : 'pending',
            ]);

            $order->items()->saveMany($orderItems);

            foreach ($order->items as $item) {
                $products[$item->product_id]->decrement('stock', $item->quantity);
            }
        });

        $omsResponse = $oms->submitOrder($order);
        if ($omsResponse['success']) {
            $order->update([
                'oms_reference' => $omsResponse['reference'],
                'oms_status' => 'submitted',
            ]);
        }

        if ($order->payment_method === 'cod') {
            return redirect()->route('pos.index')->with('success', 'Pesanan COD berhasil dibuat dan dikirim ke OMS. Pembayaran dicatat sebagai paid.');
        }

        $enabledPayments = match ($order->payment_method) {
            'qris' => ['qris'],
            'bank_transfer' => ['bank_transfer'],
            'credit_card' => ['credit_card'],
            default => ['credit_card'],
        };

        $snapshot = [
            'transaction_details' => [
                'order_id' => 'ORDER-'.$order->id.'-'.now()->timestamp,
                'gross_amount' => (float) $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'phone' => $order->customer_phone,
                'billing_address' => [
                    'first_name' => $order->customer_name,
                    'phone' => $order->customer_phone,
                    'address' => $order->address,
                    'city' => $order->city,
                    'postal_code' => $order->postal_code,
                    'country_code' => strtoupper(substr($order->country, 0, 2)),
                ],
                'shipping_address' => [
                    'first_name' => $order->customer_name,
                    'phone' => $order->customer_phone,
                    'address' => $order->address,
                    'city' => $order->city,
                    'postal_code' => $order->postal_code,
                    'country_code' => strtoupper(substr($order->country, 0, 2)),
                ],
            ],
            'item_details' => $order->items->map(function ($item) {
                return [
                    'id' => $item->product_id,
                    'price' => (float) $item->unit_price,
                    'quantity' => $item->quantity,
                    'name' => $item->product->name,
                ];
            })->toArray(),
            'enabled_payments' => $enabledPayments,
        ];

        $midtransResponse = $midtrans->createSnapTransaction($snapshot);
        if ($midtransResponse['success']) {
            $body = $midtransResponse['body'];
            $order->update([
                'midtrans_transaction_id' => $body['transaction_id'] ?? null,
                'midtrans_transaction_status' => $body['transaction_status'] ?? null,
                'midtrans_order_id' => $body['order_id'] ?? $snapshot['transaction_details']['order_id'],
            ]);

            return redirect()->route('pos.index')->with([
                'success' => 'Pesanan berhasil dibuat dan dikirim ke OMS. Lanjutkan pembayaran Midtrans.',
                'snap_token' => $body['token'] ?? null,
            ]);
        }

        return redirect()->route('pos.index')->with('error', 'Pesanan dibuat, tetapi pembayaran Midtrans gagal dibuat. Hubungi administrator.');
    }

    public function orders()
    {
        $orders = Order::with('items.product')->latest()->get();

        return view('orders', [
            'orders' => $orders,
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $order->update(['status' => $request->input('status')]);

        $status = $request->input('status');
        $tab = 'all';
        if ($status === 'pending') {
            $tab = 'pending_payment';
        } elseif ($status === 'processing') {
            $tab = 'paid';
        } elseif ($status === 'completed') {
            $tab = 'completed';
        } elseif ($status === 'cancelled') {
            $tab = 'cancelled';
        }

        return redirect()->route('orders.index', ['tab' => $tab])->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function printPickingList(Request $request)
    {
        $data = $request->validate([
            'order_ids' => 'required|array|min:1',
            'order_ids.*' => 'integer|exists:orders,id',
        ]);

        $orders = Order::with('items.product')
            ->whereIn('id', $data['order_ids'])
            ->latest()
            ->get();

        if ($orders->isEmpty()) {
            return redirect()->route('orders.index')->with('error', 'Pilih minimal satu invoice untuk cetak picking list.');
        }

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $html = view('orders.picking_list', [
            'orders' => $orders,
        ])->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="picking-list.pdf"',
        ]);
    }

    public function arrangeShipment(Request $request, Order $order)
    {
        $order->update(['status' => 'ready_to_ship']);

        return redirect()->route('orders.index', ['tab' => 'ready_to_ship'])->with('success', 'Status pesanan berhasil diubah ke Ready To Ship.');
    }

    public function printLabel(Order $order)
    {
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $html = view('orders.label', ['order' => $order])->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A6', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="shipping-label-'.($order->order_number ?: $order->id).'.pdf"',
        ]);
    }
}
