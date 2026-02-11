<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ReturnRequest;
use App\Models\UserNotification;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;

class ReturnRequestController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if ($user->role !== 'admin') {
            return response()->json(['message' => 'Không có quyền.'], 403);
        }

        $items = ReturnRequest::with(['order', 'user', 'items.orderItem.product'])
            ->orderByDesc('id')
            ->paginate(20);

        return response()->json($items);
    }

    public function update(Request $request, ReturnRequest $returnRequest)
    {
        $user = $request->user();
        if ($user->role !== 'admin') {
            return response()->json(['message' => 'Không có quyền.'], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', ReturnRequest::STATUSES),
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $returnRequest->update([
            'status' => $validated['status'],
            'admin_note' => $validated['admin_note'] ?? null,
        ]);

        $returnRequest->order()->update([
            'return_status' => $validated['status'],
            'return_note' => $validated['admin_note'] ?: $returnRequest->reason,
        ]);

        if ($validated['status'] === 'refunded') {
            $this->refundToWallet($returnRequest);
        }

        UserNotification::create([
            'user_id' => $returnRequest->user_id,
            'title' => 'Cập nhật đổi/trả hàng',
            'message' => $validated['admin_note'] ?: ('Trạng thái mới: ' . $returnRequest->status_label),
            'type' => 'return',
            'data' => [
                'return_request_id' => $returnRequest->id,
                'order_id' => $returnRequest->order_id,
                'status' => $returnRequest->status,
            ],
        ]);

        return response()->json($returnRequest->load(['order', 'user', 'items.orderItem.product']));
    }

    protected function refundToWallet(ReturnRequest $returnRequest): void
    {
        $existing = WalletTransaction::where('return_request_id', $returnRequest->id)
            ->where('type', 'refund')
            ->first();

        if ($existing) {
            return;
        }

        $amount = (float) $returnRequest->total_refund;
        if ($amount <= 0) {
            return;
        }

        $wallet = Wallet::firstOrCreate(['user_id' => $returnRequest->user_id], ['balance' => 0]);
        $wallet->update(['balance' => $wallet->balance + $amount]);

        WalletTransaction::create([
            'wallet_id' => $wallet->id,
            'type' => 'refund',
            'amount' => $amount,
            'status' => 'completed',
            'order_id' => $returnRequest->order_id,
            'return_request_id' => $returnRequest->id,
            'note' => 'Hoàn tiền đổi/trả',
        ]);
    }
}
