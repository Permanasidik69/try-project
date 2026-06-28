<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MidtransController extends Controller
{
    public function checkout(Request $request, MidtransClient $midtrans)
    {
        $order = Order::with('items.product')->findOrFail($request->input('order_id'));

        $snapshot = [
            'transaction_details' => [
                'order_id' => 'ORDER-'.$order->id.'-'.Str::upper(Str::random(6)),
                'gross_amount' => (float) $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
            ],
            'item_details' => $order->items->map(function ($item) {
                return [
                    'id' => $item->product_id,
                    'price' => (float) $item->unit_price,
                    'quantity' => $item->quantity,
                    'name' => $item->product->name,
                ];
            })->toArray(),
        ];

        $response = $midtrans->createSnapTransaction($snapshot);

        if (!$response['success']) {
            return redirect()->route('pos.index')->with('error', 'Gagal membuat transaksi Midtrans.');
        }

        $body = $response['body'];
        $order->update([
            'payment_method' => 'midtrans',
            'payment_status' => 'pending',
            'midtrans_transaction_id' => $body['transaction_id'] ?? null,
            'midtrans_order_id' => $body['order_id'] ?? $snapshot['transaction_details']['order_id'],
            'midtrans_transaction_status' => $body['transaction_status'] ?? null,
        ]);

        return redirect()->back()->with('snap_token', $body['token'] ?? null);
    }

    public function notification(Request $request, MidtransClient $midtrans)
    {
        $payload = $request->all();
        $event = $midtrans->parseNotification($payload);

        Log::info('Midtrans notification received', $event);

        if ($event['order_id']) {
            $order = Order::where('midtrans_order_id', $event['order_id'])->first();
            if ($order) {
                $order->update([
                    'midtrans_transaction_status' => $event['transaction_status'],
                    'payment_status' => in_array($event['transaction_status'], ['capture', 'settlement']) ? 'paid' : $order->payment_status,
                ]);
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
