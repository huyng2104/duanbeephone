<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\User;

class WalletTestSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?: User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['balance' => 0]);

        $samples = [
            ['type' => 'deposit', 'amount' => 2000000, 'status' => 'completed', 'note' => 'Nạp ví test'],
            ['type' => 'spend', 'amount' => 500000, 'status' => 'completed', 'note' => 'Chi tiêu test'],
            ['type' => 'withdraw', 'amount' => 300000, 'status' => 'pending', 'note' => 'Yêu cầu rút tiền'],
            ['type' => 'refund', 'amount' => 450000, 'status' => 'completed', 'note' => 'Hoàn tiền đơn hủy'],
            ['type' => 'withdraw', 'amount' => 150000, 'status' => 'rejected', 'note' => 'Từ chối rút tiền'],
        ];

        foreach ($samples as $s) {
            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'type' => $s['type'],
                'amount' => $s['amount'],
                'status' => $s['status'],
                'note' => $s['note'],
            ]);
        }

        $balance = $wallet->balance;
        foreach ($samples as $s) {
            if ($s['status'] !== 'completed') {
                continue;
            }
            if (in_array($s['type'], ['deposit', 'refund'], true)) {
                $balance += $s['amount'];
            } elseif (in_array($s['type'], ['spend', 'withdraw'], true)) {
                $balance -= $s['amount'];
            }
        }
        $wallet->update(['balance' => max(0, $balance)]);
    }
}
