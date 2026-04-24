<?php
declare(strict_types=1);

namespace App\Services;

/**
 * Stub for Digiflazz integration. Replace with real API calls when credentials
 * are configured. See https://developer.digiflazz.com/api/buyer/transaksi/
 */
class DigiflazzProvider implements PpobProviderInterface
{
    public function process(array $tx): array
    {
        $username = (string) env('DIGIFLAZZ_USERNAME', '');
        $apiKey = (string) env('DIGIFLAZZ_API_KEY', '');
        if ($username === '' || $apiKey === '') {
            return [
                'status' => 'failed',
                'message' => 'Digiflazz belum dikonfigurasi. Set DIGIFLAZZ_USERNAME & DIGIFLAZZ_API_KEY.',
            ];
        }

        $sign = md5($username . $apiKey . $tx['ref']);
        $payload = [
            'username' => $username,
            'buyer_sku_code' => $tx['product_code'],
            'customer_no' => $tx['target'],
            'ref_id' => $tx['ref'],
            'sign' => $sign,
        ];

        $ch = curl_init('https://api.digiflazz.com/v1/transaction');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT => 30,
        ]);
        $raw = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($raw === false) {
            return ['status' => 'failed', 'message' => 'Digiflazz request error: ' . $err];
        }

        $data = json_decode((string) $raw, true);
        $d = $data['data'] ?? [];
        $rc = $d['rc'] ?? '99';
        $status = match ($rc) {
            '00' => 'success',
            '03', '68', '88' => 'pending',
            default => 'failed',
        };
        return [
            'status' => $status,
            'sn' => $d['sn'] ?? null,
            'message' => $d['message'] ?? null,
            'provider_ref' => $d['trx_id'] ?? null,
        ];
    }
}
