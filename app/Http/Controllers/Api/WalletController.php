<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['balance' => 0]);
        $wallet->load('transactions');

        return response()->json([
            'wallet' => $wallet,
            'transactions' => $wallet->transactions,
        ]);
    }

    public function deposit(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1000',
            'method' => 'required|string|in:vnpay,momo,zalopay,bank_transfer',
        ]);

        $user = $request->user();
        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['balance' => 0]);

        $amount = (float) $validated['amount'];

        $transaction = WalletTransaction::create([
            'wallet_id' => $wallet->id,
            'type' => 'deposit',
            'amount' => $amount,
            'status' => 'pending',
            'note' => 'Yêu cầu nạp qua ' . $validated['method'],
        ]);

        return response()->json([
            'wallet' => $wallet->fresh(),
            'transaction' => $transaction,
        ], 201);
    }

    public function withdraw(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1000',
            'method' => 'required|string|in:vnpay,momo,zalopay,bank_transfer',
        ]);

        $user = $request->user();
        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['balance' => 0]);

        $amount = (float) $validated['amount'];
        if ($wallet->balance < $amount) {
            return response()->json(['message' => 'Số dư không đủ.'], 422);
        }

        $transaction = WalletTransaction::create([
            'wallet_id' => $wallet->id,
            'type' => 'withdraw',
            'amount' => $amount,
            'status' => 'pending',
            'note' => 'Yêu cầu rút qua ' . $validated['method'],
        ]);

        return response()->json([
            'wallet' => $wallet->fresh(),
            'transaction' => $transaction,
        ], 201);
    }
}
