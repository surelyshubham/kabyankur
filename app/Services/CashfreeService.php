<?php
declare(strict_types=1);

/**
 * Cashfree Payment Gateway (PG v2023-08-01) Pure-PHP cURL Service
 * Uses placeholder credentials from config/config.php until live keys are added.
 */
class CashfreeService
{
    private string $appId;
    private string $secretKey;
    private string $baseUrl;
    private string $webhookSecret;

    public function __construct()
    {
        require_once APP_PATH . '/Models/CmsContent.php';
        $config = require CONFIG_PATH . '/config.php';
        $pg = $config['payment'] ?? [];
        $this->appId = CmsContent::getSetting('cashfree_app_id', '') ?: (string)($pg['app_id'] ?? '');
        $this->secretKey = CmsContent::getSetting('cashfree_secret_key', '') ?: (string)($pg['secret_key'] ?? '');
        $this->webhookSecret = CmsContent::getSetting('cashfree_webhook_secret', '') ?: (string)($pg['webhook_secret'] ?? '');
        $envSetting = CmsContent::getSetting('cashfree_env', '') ?: ($pg['env'] ?? 'sandbox');
        $env = $envSetting === 'production' ? 'production' : 'sandbox';
        $this->baseUrl = $env === 'production'
            ? 'https://api.cashfree.com/pg'
            : 'https://sandbox.cashfree.com/pg';
    }

    public function isConfigured(): bool
    {
        return $this->appId !== '' && $this->secretKey !== '';
    }

    public function isProduction(): bool
    {
        return str_contains($this->baseUrl, 'api.cashfree.com');
    }

    public function createOrder(array $orderData): ?array
    {
        if (!$this->isConfigured()) {
            return null;
        }

        $payload = [
            'order_id' => $orderData['order_id'],
            'order_amount' => (float)$orderData['amount'],
            'order_currency' => 'INR',
            'customer_details' => [
                'customer_id' => $orderData['customer_id'],
                'customer_name' => $orderData['customer_name'],
                'customer_email' => $orderData['customer_email'],
                'customer_phone' => preg_replace('/[^0-9]/', '', $orderData['customer_phone']) ?: '9999999999',
            ],
            'order_meta' => [
                'return_url' => $orderData['return_url'],
                'notify_url' => $orderData['notify_url'],
            ],
        ];

        $resp = $this->request('POST', '/orders', $payload);
        return !empty($resp['payment_session_id']) ? $resp : null;
    }

    public function getOrder(string $orderId): ?array
    {
        if (!$this->isConfigured()) {
            return null;
        }
        $resp = $this->request('GET', '/orders/' . urlencode($orderId));
        return !empty($resp['order_id']) ? $resp : null;
    }

    public function verifyWebhookSignature(string $rawBody, string $timestamp, string $signature): bool
    {
        if ($this->webhookSecret === '' || $timestamp === '' || $signature === '') {
            return false;
        }
        $computed = base64_encode(hash_hmac('sha256', $timestamp . $rawBody, $this->webhookSecret, true));
        return hash_equals($computed, $signature);
    }

    private function request(string $method, string $endpoint, ?array $payload = null): array
    {
        $ch = curl_init($this->baseUrl . $endpoint);
        $headers = [
            'x-client-id: ' . $this->appId,
            'x-client-secret: ' . $this->secretKey,
            'x-api-version: 2023-08-01',
            'Content-Type: application/json',
        ];
        $opts = [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 15,
        ];
        if ($payload !== null) {
            $opts[CURLOPT_POSTFIELDS] = json_encode($payload);
        }
        curl_setopt_array($ch, $opts);
        $raw = curl_exec($ch);
        curl_close($ch);
        return json_decode((string)$raw, true) ?: [];
    }
}
