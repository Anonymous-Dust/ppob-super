<?php
declare(strict_types=1);

namespace App\Services;

class MockPpobProvider implements PpobProviderInterface
{
    public function process(array $tx): array
    {
        // Deterministic mock: mostly success, a few failures/pending for realism.
        $target = preg_replace('/[^0-9A-Za-z]/', '', $tx['target']);
        $seed = crc32($tx['ref']);
        mt_srand($seed);
        $roll = mt_rand(1, 100);

        // Invalid-looking targets should fail
        if (strlen((string) $target) < 6) {
            return [
                'status' => 'failed',
                'message' => 'Nomor tujuan tidak valid',
                'provider_ref' => 'MOCK-' . substr(md5($tx['ref']), 0, 10),
            ];
        }

        if ($roll <= 5) {
            return [
                'status' => 'failed',
                'message' => 'Gagal diproses provider (mock).',
                'provider_ref' => 'MOCK-' . substr(md5($tx['ref']), 0, 10),
            ];
        }
        if ($roll <= 10) {
            return [
                'status' => 'pending',
                'message' => 'Transaksi sedang diproses (mock).',
                'provider_ref' => 'MOCK-' . substr(md5($tx['ref']), 0, 10),
            ];
        }

        $sn = strtoupper(bin2hex(random_bytes(8)));
        return [
            'status' => 'success',
            'sn' => $sn,
            'message' => 'Transaksi berhasil (mock).',
            'provider_ref' => 'MOCK-' . substr(md5($tx['ref']), 0, 10),
        ];
    }
}
