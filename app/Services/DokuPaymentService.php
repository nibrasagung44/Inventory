<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class DokuPaymentService
{
    public function createCheckout(Payment $payment): array
    {
        $path = '/checkout/v1/payment';
        $requestId = (string) Str::uuid();
        $payload = [
            'order' => [
                'amount' => $payment->amount,
                'invoice_number' => $payment->invoice_number,
                'currency' => $payment->currency,
                'callback_url' => route('payments.show', $payment),
                'callback_url_result' => route('payments.show', $payment),
                'auto_redirect' => false,
                'line_items' => [
                    [
                        'name' => $payment->description ?: 'Pembayaran Inventory',
                        'price' => $payment->amount,
                        'quantity' => 1,
                    ],
                ],
            ],
            'payment' => [
                'payment_due_date' => config('services.doku.payment_due_date'),
            ],
            'additional_info' => [
                'override_notification_url' => route('doku.notification'),
            ],
        ];

        if ($payment->customer_name || $payment->customer_email) {
            $payload['customer'] = array_filter([
                'id' => $payment->user_id ? "USER-{$payment->user_id}" : null,
                'name' => $payment->customer_name,
                'email' => $payment->customer_email,
            ]);
        }

        $response = $this->post($path, $payload, $requestId);
        $body = $response->json();

        if (! $response->successful()) {
            throw new RuntimeException($body['message'][0] ?? $response->body());
        }

        $payment->update([
            'doku_request_id' => $requestId,
            'doku_session_id' => data_get($body, 'response.order.session_id'),
            'doku_token_id' => data_get($body, 'response.payment.token_id'),
            'doku_payment_url' => data_get($body, 'response.payment.url'),
            'doku_response' => $body,
        ]);

        return $body;
    }

    public function checkStatus(Payment $payment): array
    {
        $path = '/orders/v1/status/'.$payment->invoice_number;
        $requestId = (string) Str::uuid();
        $response = $this->get($path, $requestId);
        $body = $response->json();

        if (! $response->successful()) {
            throw new RuntimeException($body['message'][0] ?? $response->body());
        }

        $this->applyStatus($payment, $body);

        return $body;
    }

    public function verifyNotification(
        string $clientId,
        string $requestId,
        string $requestTimestamp,
        string $requestTarget,
        string $rawBody,
        string $signature
    ): bool {
        if (! hash_equals((string) config('services.doku.client_id'), $clientId)) {
            return false;
        }

        $expected = $this->generateSignature($requestId, $requestTimestamp, $requestTarget, $rawBody);

        return hash_equals($expected, $signature);
    }

    public function applyStatus(Payment $payment, array $payload): void
    {
        $status = data_get($payload, 'transaction.status')
            ?? data_get($payload, 'response.transaction.status')
            ?? $payment->status;

        $payment->update([
            'status' => $status,
            'doku_notification' => $payload,
            'paid_at' => $status === 'SUCCESS' ? now() : $payment->paid_at,
        ]);
    }

    private function post(string $path, array $payload, string $requestId): Response
    {
        $jsonBody = json_encode($payload, JSON_UNESCAPED_SLASHES);

        return Http::withHeaders($this->headers($requestId, $path, $jsonBody))
            ->withBody($jsonBody, 'application/json')
            ->post($this->url($path));
    }

    private function get(string $path, string $requestId): Response
    {
        return Http::withHeaders($this->headers($requestId, $path))
            ->get($this->url($path));
    }

    private function headers(string $requestId, string $path, ?string $jsonBody = null): array
    {
        $timestamp = gmdate('Y-m-d\TH:i:s\Z');

        return [
            'Client-Id' => config('services.doku.client_id'),
            'Request-Id' => $requestId,
            'Request-Timestamp' => $timestamp,
            'Signature' => $this->generateSignature($requestId, $timestamp, $path, $jsonBody),
        ];
    }

    private function generateSignature(string $requestId, string $timestamp, string $path, ?string $jsonBody = null): string
    {
        $components = [
            'Client-Id:'.config('services.doku.client_id'),
            'Request-Id:'.$requestId,
            'Request-Timestamp:'.$timestamp,
            'Request-Target:'.$path,
        ];

        if ($jsonBody !== null && $jsonBody !== '') {
            $components[] = 'Digest:'.base64_encode(hash('sha256', $jsonBody, true));
        }

        $signature = base64_encode(hash_hmac(
            'sha256',
            implode("\n", $components),
            (string) config('services.doku.secret_key'),
            true
        ));

        return 'HMACSHA256='.$signature;
    }

    private function url(string $path): string
    {
        return rtrim(config('services.doku.base_url'), '/').$path;
    }
}
