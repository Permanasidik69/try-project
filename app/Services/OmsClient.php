<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;

class OmsClient
{
    public function submitOrder(Order $order): array
    {
        $payload = [
            'order_reference' => $order->id,
            'customer_name' => $order->customer_name,
            'customer_phone' => $order->customer_phone,
            'address' => $order->address,
            'kecamatan' => $order->kecamatan,
            'city' => $order->city,
            'province' => $order->province,
            'country' => $order->country,
            'postal_code' => $order->postal_code,
            'total_amount' => $order->total_amount,
            'payment_status' => $order->payment_status,
            'payment_method' => $order->payment_method,
            'items' => $order->items->map(function ($item) {
                return [
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'sku' => $item->product->sku,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'line_total' => $item->quantity * $item->unit_price,
                ];
            })->toArray(),
        ];

        $token = config('oms.token');
        $response = Http::timeout(config('oms.timeout', 10))
            ->withHeaders([
                'Accept' => 'application/json',
                'Authorization' => $token ? 'Bearer '.$token : null,
            ])
            ->post(config('oms.endpoint'), $payload);

        return [
            'success' => $response->successful(),
            'status' => $response->status(),
            'reference' => $response->json('data.reference') ?? $response->json('reference') ?? null,
            'message' => $response->json('message') ?? $response->body(),
        ];
    }
}
