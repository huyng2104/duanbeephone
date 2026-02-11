<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReturnRequest;
use App\Models\UserNotification;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\Order;
use Illuminate\Http\Request;

class ReturnRequestController extends Controller
{
    public function index()
    {
        $activeStatus = request('status');
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $requestsQuery = ReturnRequest::with(['order', 'user', 'items.orderItem.product.media'])
            ->when($activeStatus, function ($query) use ($activeStatus) {
                $query->where('status', $activeStatus);
            })
            ->orderByDesc('id');

        $requests = $requestsQuery->paginate(15)->withQueryString();

        $statusCounts = ReturnRequest::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalRequests = $statusCounts->sum();
        $requestedCount = (int) ($statusCounts['requested'] ?? 0);
        $approvedCount = (int) ($statusCounts['approved'] ?? 0);
        $refundedCount = (int) ($statusCounts['refunded'] ?? 0);
        $rejectedCount = (int) ($statusCounts['rejected'] ?? 0);

        $newCount = ReturnRequest::where('created_at', '>=', now()->subDay())->count();
        $requestsThisMonth = ReturnRequest::whereBetween('created_at', [$monthStart, $monthEnd])->count();
        $ordersThisMonth = Order::whereBetween('created_at', [$monthStart, $monthEnd])->count();
        $defectRate = $ordersThisMonth > 0 ? round(($requestsThisMonth / $ordersThisMonth) * 100, 1) : 0;
        $refundTotal = ReturnRequest::where('status', 'refunded')
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->sum('total_refund');

        return view('admin.return-requests.index', compact(
            'requests',
            'activeStatus',
            'totalRequests',
            'requestedCount',
            'approvedCount',
            'refundedCount',
            'rejectedCount',
            'newCount',
            'defectRate',
            'refundTotal'
        ));
    }

    public function show(ReturnRequest $returnRequest)
    {
        $returnRequest->load(['order', 'user', 'items.orderItem.product']);
        return view('admin.return-requests.show', compact('returnRequest'));
    }

    public function edit(ReturnRequest $returnRequest)
    {
        $returnRequest->load(['order', 'user', 'items.orderItem.product']);
        $statuses = ReturnRequest::STATUSES;
        return view('admin.return-requests.edit', compact('returnRequest', 'statuses'));
    }

    public function update(Request $request, ReturnRequest $returnRequest)
    {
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

        return redirect()->route('return-requests.show', $returnRequest)->with('success', 'Cập nhật đổi/trả thành công');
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
