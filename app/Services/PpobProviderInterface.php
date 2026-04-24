<?php
declare(strict_types=1);

namespace App\Services;

interface PpobProviderInterface
{
    /**
     * Process a transaction with the upstream provider.
     *
     * @param array{ref:string, product_code:string, product_name:string, target:string, price:int} $tx
     * @return array{status:string, sn?:string, message?:string, provider_ref?:string}
     *   status is one of "success", "pending", "failed".
     */
    public function process(array $tx): array;
}
