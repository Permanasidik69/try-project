<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class MidtransClient
{
    protected function endpoint(string $path): string
    {
        return config('midtrans.is_production')
            ? 'https://app.midtrans.com'.$path
            : 'https://app.sandbox.midtrans.com'.$path;
    }

    public function createSnapTransaction(array $transaction): array
    {
        $serverKey = config('midtrans.server_key');
        $response = Http::withBasicAuth($serverKey, '')
            ->timeout(config('midtrans.timeout', 10))
            ->asJson()
            ->post($this->endpoint('/snap/v1/transactions'), $transaction);

        return [
            'success' => $response->successful(),
            'status' => $response->status(),
            'body' => $response->json(),
        ];
    }

    public function parseNotification(array $payload): array
    {
        return [
            'transaction_status' => $payload['transaction_status'] ?? null,
            'payment_type' => $payload['payment_type'] ?? null,
            'order_id' => $payload['order_id'] ?? null,
            'transaction_id' => $payload['transaction_id'] ?? null,
            'fraud_status' => $payload['fraud_status'] ?? null,
        ];
    }
}
