<?php
declare(strict_types=1);

namespace App\Services;

class PpobProviderFactory
{
    public static function make(): PpobProviderInterface
    {
        $driver = (string) env('PPOB_PROVIDER', 'mock');
        return match ($driver) {
            'digiflazz' => new DigiflazzProvider(),
            default => new MockPpobProvider(),
        };
    }
}
