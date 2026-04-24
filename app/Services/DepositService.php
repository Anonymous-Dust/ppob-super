<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Deposit;
use App\Models\User;

class DepositService
{
    /**
     * Create a deposit request. For "mock" gateway, we produce a random 3-digit
     * unique code that the user must add on top of the base amount.
     *
     * @return array{success:bool, message?:string, deposit_id?:int, ref?:string, unique_code?:int, total?:int}
     */
    public static function create(int $userId, int $amount, string $method = 'bank_transfer'): array
    {
        if ($amount < 10000) {
            return ['success' => false, 'message' => 'Minimum deposit Rp 10.000'];
        }
        if ($amount > 50000000) {
            return ['success' => false, 'message' => 'Maksimum deposit Rp 50.000.000'];
        }
        $user = User::find($userId);
        if (!$user) {
            return ['success' => false, 'message' => 'User tidak ditemukan'];
        }

        $unique = random_int(1, 999);
        $total = $amount + $unique;
        $ref = generate_ref('DEP');

        $id = Deposit::create([
            'ref' => $ref,
            'user_id' => $userId,
            'amount' => $amount,
            'method' => $method,
            'unique_code' => $unique,
            'total' => $total,
            'status' => 'pending',
        ]);

        return [
            'success' => true,
            'deposit_id' => $id,
            'ref' => $ref,
            'unique_code' => $unique,
            'total' => $total,
        ];
    }

    public static function approve(int $depositId, ?string $note = null): array
    {
        $d = Deposit::find($depositId);
        if (!$d) {
            return ['success' => false, 'message' => 'Deposit tidak ditemukan'];
        }
        if ($d['status'] !== 'pending') {
            return ['success' => false, 'message' => 'Deposit sudah diproses'];
        }
        User::addBalance((int) $d['user_id'], (int) $d['amount'], 'deposit', 'Approve deposit ' . $d['ref'], $d['ref']);
        Deposit::updateStatus($depositId, 'approved', $note);
        return ['success' => true];
    }

    public static function reject(int $depositId, ?string $note = null): array
    {
        $d = Deposit::find($depositId);
        if (!$d) {
            return ['success' => false, 'message' => 'Deposit tidak ditemukan'];
        }
        if ($d['status'] !== 'pending') {
            return ['success' => false, 'message' => 'Deposit sudah diproses'];
        }
        Deposit::updateStatus($depositId, 'rejected', $note);
        return ['success' => true];
    }
}
