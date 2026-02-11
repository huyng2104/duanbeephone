<?php

namespace App\Http\Controllers\Admin;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index()
    {
        $wallets = Wallet::with('user')->paginate(15);
        $totalBalance = Wallet::sum('balance');
        $totalDeposits = WalletTransaction::where('type', 'deposit')->sum('amount');
        $totalSpendRefund = WalletTransaction::whereIn('type', ['spend', 'refund', 'withdraw'])->sum('amount');
        $recentTransactions = WalletTransaction::with('wallet.user')->orderByDesc('id')->take(6)->get();
        $pendingWithdrawals = WalletTransaction::with('wallet.user')
            ->where('type', 'withdraw')
            ->where('status', 'pending')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view('admin.wallets.index', compact(
            'wallets',
            'totalBalance',
            'totalDeposits',
            'totalSpendRefund',
            'recentTransactions',
            'pendingWithdrawals'
        ));
    }

    public function show(Wallet $wallet)
    {
        $wallet->load('user', 'transactions');
        return view('admin.wallets.show', compact('wallet'));
    }

    public function edit(Wallet $wallet)
    {
        return view('admin.wallets.edit', compact('wallet'));
    }

    public function update(Request $request, Wallet $wallet)
    {
        $validated = $request->validate([
            'balance' => 'required|numeric|min:0',
        ]);

        $wallet->update($validated);
        return redirect('/admin/wallets')->with('success', 'Cập nhật ví tiền thành công');
    }

    public function approveWithdraw(Request $request, Wallet $wallet, WalletTransaction $transaction)
    {
        if ($transaction->wallet_id !== $wallet->id) {
            return redirect()->back()->with('error', 'Giao dịch không thuộc ví này');
        }

        if ($transaction->type !== 'withdraw' || $transaction->status !== 'pending') {
            return redirect()->back()->with('error', 'Giao dịch không hợp lệ để duyệt');
        }

        if ($wallet->balance < $transaction->amount) {
            return redirect()->back()->with('error', 'Số dư không đủ để duyệt rút tiền');
        }

        $wallet->update(['balance' => $wallet->balance - $transaction->amount]);
        $transaction->update(['status' => 'completed']);

        return redirect()->back()->with('success', 'Đã duyệt rút tiền');
    }

    public function approveDeposit(Request $request, Wallet $wallet, WalletTransaction $transaction)
    {
        if ($transaction->wallet_id !== $wallet->id) {
            return redirect()->back()->with('error', 'Giao dịch không thuộc ví này');
        }

        if ($transaction->type !== 'deposit' || $transaction->status !== 'pending') {
            return redirect()->back()->with('error', 'Giao dịch không hợp lệ để duyệt');
        }

        $wallet->update(['balance' => $wallet->balance + $transaction->amount]);
        $transaction->update(['status' => 'completed']);

        return redirect()->back()->with('success', 'Đã duyệt nạp tiền');
    }
}
