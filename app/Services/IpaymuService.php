<?php

namespace App\Services;

use App\Models\Vote;
use App\Models\Candidate;
use App\Models\Event;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class IpaymuService
{
    protected string $va;
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->va = (string) config('services.ipaymu.va', env('IPAYMU_VA', ''));
        $this->apiKey = (string) config('services.ipaymu.api_key', env('IPAYMU_API_KEY', ''));
        $this->baseUrl = rtrim((string) config('services.ipaymu.base_url', env('IPAYMU_BASE_URL', 'https://my.ipaymu.com')), '/');
    }

    /**
     * Check whether iPaymu merchant credentials are configured.
     */
    public function isConfigured(): bool
    {
        return !empty($this->va) && !empty($this->apiKey);
    }

    /**
     * Build an HTTP client with strict TLS verification outside local dev.
     */
    protected function httpClient(int $timeout = 12): PendingRequest
    {
        $client = Http::timeout($timeout);

        if (app()->environment('local')) {
            return $client->withoutVerifying();
        }

        return $client;
    }

    /**
     * Build signed iPaymu API v2 headers.
     */
    protected function signedHeaders(string $method, string $jsonBody): array
    {
        $requestBody = strtolower(hash('sha256', $jsonBody));
        $stringToSign = strtoupper($method) . ':' . $this->va . ':' . $requestBody . ':' . $this->apiKey;
        $signature = hash_hmac('sha256', $stringToSign, $this->apiKey);

        return [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'va' => $this->va,
            'signature' => $signature,
            'timestamp' => date('YmdHis'),
        ];
    }

    /**
     * Sanitize user/candidate text for iPaymu JSON payload so emojis or broken UTF-8 never invalidate signature.
     */
    protected function sanitizeText(?string $text, string $fallback, int $maxLength = 50): string
    {
        $clean = preg_replace('/[^A-Za-z0-9\s\.\-\_\,\(\)\:\#]/', '', (string) $text);
        $clean = trim(preg_replace('/\s+/', ' ', (string) $clean));
        if ($clean === '') {
            return $fallback;
        }
        return substr($clean, 0, $maxLength);
    }

    /**
     * Create iPaymu Redirect Checkout URL for a vote.
     */
    public function createCheckoutUrl(Vote $vote, Candidate $candidate, Event $event, string $name, int $quantity): ?string
    {
        if (!$this->isConfigured()) {
            return null;
        }

        $url = $this->baseUrl . '/api/v2/payment';
        $method = 'POST';

        $safeCandidate = $this->sanitizeText($candidate->name, 'Kandidat', 45);
        $safeBuyer = $this->sanitizeText($name, 'Pendukung Anonim', 50);
        $productName = 'Vote: ' . $safeCandidate;
        $unitPrice = (int) $event->price;

        $photoUrl = null;
        if ($candidate->photo) {
            $photoUrl = filter_var($candidate->photo, FILTER_VALIDATE_URL)
                ? $candidate->photo
                : asset($candidate->photo);
        }

        $body = [
            'product' => [$productName],
            'qty' => [(int) $quantity],
            'price' => [$unitPrice],
            'description' => ['Dukungan suara untuk ' . $safeCandidate],
            'returnUrl' => route('event.results', $event->slug),
            'cancelUrl' => route('vote.pay', $vote->id),
            'notifyUrl' => route('payment.notification'),
            'referenceId' => $vote->payment_ref,
            'buyerName' => $safeBuyer,
            'buyerEmail' => 'voter@e-voters.id',
            'buyerPhone' => '0895324380409',
        ];

        if ($photoUrl) {
            $body['imageUrl'] = [$photoUrl];
        }

        try {
            $jsonBody = json_encode($body, JSON_UNESCAPED_SLASHES);

            $response = $this->httpClient(15)
                ->withHeaders($this->signedHeaders($method, $jsonBody))
                ->withBody($jsonBody, 'application/json')
                ->post($url);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['Status']) && (int) $data['Status'] === 200 && isset($data['Data']['Url'])) {
                    return $data['Data']['Url'];
                }
                Log::error('iPaymu API non-200 Status', ['status' => $data['Status'] ?? null, 'message' => $data['Message'] ?? null]);
            } else {
                Log::error('iPaymu API HTTP Error', [
                    'http_status' => $response->status(),
                    'body' => substr($response->body(), 0, 300),
                ]);
            }
        } catch (\Exception $e) {
            Log::error('iPaymu Checkout Exception: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Create Direct QRIS transaction through iPaymu API v2.
     */
    public function createDirectQris(Vote $vote, Candidate $candidate, Event $event, string $name, int $quantity, ?string $phone = null, ?string $email = null): ?array
    {
        if (!$this->isConfigured()) {
            return null;
        }

        $url = $this->baseUrl . '/api/v2/payment/direct';
        $method = 'POST';

        $totalAmount = (int) ($event->price * $quantity);
        $buyerName = $this->sanitizeText($name, 'Pendukung Anonim', 50);
        $safeCandidate = $this->sanitizeText($candidate->name, 'Kandidat', 45);
        $buyerPhone = !empty($phone) ? $phone : ('0812' . random_int(10000000, 99999999));
        $buyerEmail = !empty($email) ? $email : ('voter.' . substr(hash('sha256', $vote->id . '|' . $vote->payment_ref), 0, 8) . '@evoters.id');

        $body = [
            'name' => $buyerName,
            'phone' => $buyerPhone,
            'email' => $buyerEmail,
            'amount' => $totalAmount,
            'notifyUrl' => route('payment.notification'),
            'referenceId' => $vote->payment_ref,
            'paymentMethod' => 'qris',
            'paymentChannel' => 'mpm',
            'description' => 'Vote: ' . $safeCandidate . ' (' . $quantity . ' vote)',
        ];

        try {
            $jsonBody = json_encode($body, JSON_UNESCAPED_SLASHES);

            $response = $this->httpClient(15)
                ->withHeaders($this->signedHeaders($method, $jsonBody))
                ->withBody($jsonBody, 'application/json')
                ->post($url);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['Status']) && (int) $data['Status'] === 200 && isset($data['Data'])) {
                    $qrData = $data['Data'];
                    $qrImage = $qrData['QrImage'] ?? $qrData['QrTemplate'] ?? null;
                    if ($qrImage && !filter_var($qrImage, FILTER_VALIDATE_URL)) {
                        $qrImage = $this->baseUrl . '/' . ltrim($qrImage, '/');
                    }
                    return [
                        'qr_image' => $qrImage,
                        'qr_string' => $qrData['QrString'] ?? null,
                        'qr_template' => $qrData['QrTemplate'] ?? null,
                        'transaction_id' => $qrData['TransactionId'] ?? null,
                        'session_id' => $qrData['SessionId'] ?? null,
                        'expired' => $qrData['Expired'] ?? null,
                        'total' => $qrData['Total'] ?? $totalAmount,
                        'fee' => $qrData['Fee'] ?? 0,
                    ];
                }
                Log::error('iPaymu Direct QRIS non-200 Status', ['status' => $data['Status'] ?? null, 'message' => $data['Message'] ?? null]);
            } else {
                Log::error('iPaymu Direct QRIS HTTP Error', [
                    'http_status' => $response->status(),
                    'body' => substr($response->body(), 0, 300),
                ]);
            }
        } catch (\Exception $e) {
            Log::error('iPaymu Direct QRIS Exception: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Check current iPaymu merchant balance.
     */
    public function getBalance(): ?array
    {
        if (!$this->isConfigured()) {
            return null;
        }

        $url = $this->baseUrl . '/api/v2/balance';
        $method = 'POST';
        $body = [
            'account' => $this->va,
        ];

        try {
            $jsonBody = json_encode($body, JSON_UNESCAPED_SLASHES);

            $response = $this->httpClient(15)
                ->withHeaders($this->signedHeaders($method, $jsonBody))
                ->withBody($jsonBody, 'application/json')
                ->post($url);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['Status']) && (int) $data['Status'] === 200 && isset($data['Data'])) {
                    return [
                        'merchant_balance' => (float) ($data['Data']['MerchantBalance'] ?? 0),
                        'member_balance' => (float) ($data['Data']['MemberBalance'] ?? 0),
                        'va' => $data['Data']['Va'] ?? $this->va,
                    ];
                }
            }
        } catch (\Exception $e) {
            Log::warning('iPaymu getBalance exception: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Query iPaymu /api/v2/transaction server-to-server to verify a transaction's real status & amount.
     */
    public function checkTransaction(string $transactionId): ?array
    {
        if (!$this->isConfigured() || trim($transactionId) === '') {
            return null;
        }

        $url = $this->baseUrl . '/api/v2/transaction';
        $method = 'POST';
        $body = [
            'transactionId' => is_numeric($transactionId) ? (int) $transactionId : $transactionId,
            'account' => $this->va,
        ];

        try {
            $jsonBody = json_encode($body, JSON_UNESCAPED_SLASHES);

            $response = $this->httpClient(10)
                ->withHeaders($this->signedHeaders($method, $jsonBody))
                ->withBody($jsonBody, 'application/json')
                ->post($url);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['Status']) && (int) $data['Status'] === 200 && isset($data['Data']) && is_array($data['Data'])) {
                    return $data['Data'];
                }
                Log::warning('iPaymu checkTransaction non-200 response', [
                    'trx_id' => $transactionId,
                    'status' => $data['Status'] ?? null,
                ]);
            } else {
                Log::warning('iPaymu checkTransaction HTTP error', [
                    'trx_id' => $transactionId,
                    'http_status' => $response->status(),
                ]);
            }
        } catch (\Exception $e) {
            Log::error('iPaymu checkTransaction exception: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Fetch transaction history page from iPaymu /api/v2/history to sync Locked / settlement status.
     * Note: iPaymu /api/v2/history caps `limit` at 20 per page.
     */
    public function getTransactionHistory(int $page = 1, int $limit = 20, array $extra = []): ?array
    {
        if (!$this->isConfigured()) {
            return null;
        }

        $safeLimit = max(1, min(20, $limit));

        $url = $this->baseUrl . '/api/v2/history';
        $method = 'POST';
        $body = array_merge([
            'account' => $this->va,
            'order' => 'DESC',
            'limit' => $safeLimit,
            'page' => max(1, $page),
        ], $extra);

        try {
            $jsonBody = json_encode($body, JSON_UNESCAPED_SLASHES);

            $response = $this->httpClient(15)
                ->withHeaders($this->signedHeaders($method, $jsonBody))
                ->withBody($jsonBody, 'application/json')
                ->post($url);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['Status']) && (int) $data['Status'] === 200 && isset($data['Data'])) {
                    return $data['Data'];
                }
                Log::warning('iPaymu getTransactionHistory non-200', [
                    'status' => $data['Status'] ?? null,
                    'message' => $data['Message'] ?? null,
                ]);
            } else {
                Log::warning('iPaymu getTransactionHistory HTTP error', [
                    'http_status' => $response->status(),
                    'body' => substr($response->body(), 0, 500),
                ]);
            }
        } catch (\Exception $e) {
            Log::error('iPaymu getTransactionHistory exception: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Strictly verify an incoming iPaymu webhook callback via server-to-server transaction inquiry.
     *
     * @return array{verified: bool, status: string, reason: string}
     */
    public function verifyCallback(Request $request, Vote $vote): array
    {
        if (!$this->isConfigured()) {
            return [
                'verified' => false,
                'status' => 'rejected',
                'reason' => 'iPaymu merchant credentials are not configured.',
            ];
        }

        $trxId = (string) ($request->input('trx_id') ?? $request->input('transaction_id') ?? '');
        if ($trxId === '') {
            return [
                'verified' => false,
                'status' => 'rejected',
                'reason' => 'Missing trx_id in webhook payload.',
            ];
        }

        // Server-to-server verification directly against iPaymu API
        $txData = $this->checkTransaction($trxId);
        if (!$txData) {
            return [
                'verified' => false,
                'status' => 'rejected',
                'reason' => 'Unable to verify transaction with iPaymu API.',
            ];
        }

        $remoteRef = (string) ($txData['ReferenceId'] ?? '');
        if ($remoteRef === '' || !hash_equals((string) $vote->payment_ref, $remoteRef)) {
            return [
                'verified' => false,
                'status' => 'rejected',
                'reason' => 'ReferenceId mismatch between webhook and iPaymu record.',
            ];
        }

        // Verify paid amount is at least the expected vote amount (prevent underpayment tampering)
        $remoteAmount = (float) ($txData['Amount'] ?? $txData['SubTotal'] ?? 0);
        if ($remoteAmount > 0 && $remoteAmount < (float) $vote->amount) {
            return [
                'verified' => false,
                'status' => 'rejected',
                'reason' => 'Paid amount is lower than required transaction amount.',
            ];
        }

        // Authoritative status from iPaymu server (Status: 1/6 = berhasil/settled, 0 = pending, -2 = expired/failed)
        $remoteStatus = (int) ($txData['Status'] ?? -99);
        $remoteDesc = strtolower((string) ($txData['StatusDesc'] ?? ''));
        $isLocked = !empty($txData['IsLocked']) || str_contains($remoteDesc, 'lock');
        $remoteTrxId = isset($txData['TransactionId']) ? (string) $txData['TransactionId'] : $trxId;
        $remoteFee = isset($txData['Fee']) ? (float) $txData['Fee'] : null;

        if ($remoteStatus === 1 || $remoteStatus === 6 || $remoteDesc === 'berhasil' || $remoteDesc === 'success') {
            return [
                'verified' => true,
                'status' => 'completed',
                'is_locked' => $isLocked,
                'trx_id' => $remoteTrxId,
                'fee' => $remoteFee,
                'reason' => 'Verified via iPaymu server-to-server inquiry.',
            ];
        }

        if ($remoteStatus === -2 || in_array($remoteDesc, ['gagal', 'failed', 'expired', 'kadaluarsa', 'canceled', 'cancelled'], true)) {
            return [
                'verified' => true,
                'status' => 'failed',
                'is_locked' => false,
                'trx_id' => $remoteTrxId,
                'fee' => $remoteFee,
                'reason' => 'Transaction marked failed/expired by iPaymu.',
            ];
        }

        return [
            'verified' => true,
            'status' => 'pending',
            'is_locked' => $isLocked,
            'trx_id' => $remoteTrxId,
            'fee' => $remoteFee,
            'reason' => 'Transaction still pending at iPaymu.',
        ];
    }
}
