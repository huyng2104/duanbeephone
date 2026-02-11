<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyPoint;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ReturnItem;
use App\Models\ReturnRequest;
use App\Models\Setting;
use App\Models\UserNotification;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return Order::with(['items.product', 'items.variant', 'payments'])
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->get();
    }

    public function show(Request $request, Order $order)
    {
        $user = $request->user();
        if ($order->user_id !== $user->id) {
            return response()->json(['message' => 'Bạn không có quyền xem đơn hàng này.'], 403);
        }

        return $order->load([
            'items.product',
            'items.variant',
            'payments',
            'returnRequests.items.orderItem.product',
            'returnRequests.items.orderItem.variant',
        ]);
    }

    public function cancel(Request $request, Order $order)
    {
        $user = $request->user();
        if ($order->user_id !== $user->id) {
            return response()->json(['message' => 'Bạn không có quyền hủy đơn hàng này.'], 403);
        }

        if ($order->status === 'cancelled') {
            return response()->json(['message' => 'Đơn hàng đã bị hủy trước đó.'], 422);
        }

        if ($order->status !== 'pending') {
            return response()->json(['message' => 'Chỉ có thể hủy khi đơn hàng chưa xử lý.'], 422);
        }

        $validated = $request->validate([
            'cancel_reason' => 'required|string|max:500',
        ]);

        $order->update([
            'status' => 'cancelled',
            'cancel_reason' => $validated['cancel_reason'],
        ]);

        $this->refundToWalletIfNeeded($order);

        return $order->load(['items.product', 'items.variant', 'payments']);
    }

    public function confirmReceived(Request $request, Order $order)
    {
        $user = $request->user();
        if ($order->user_id !== $user->id) {
            return response()->json(['message' => 'Bạn không có quyền xác nhận đơn hàng này.'], 403);
        }

        if ($order->status !== 'delivered') {
            return response()->json(['message' => 'Chỉ có thể xác nhận khi đơn hàng đã giao thành công.'], 422);
        }

        $order->update(['status' => 'received']);

        $this->awardLoyaltyPoints($order);

        return $order->load(['items.product', 'items.variant', 'payments']);
    }

    public function requestReturn(Request $request, Order $order)
    {
        $user = $request->user();
        if ($order->user_id !== $user->id) {
            return response()->json(['message' => 'Bạn không có quyền yêu cầu đổi/trả đơn hàng này.'], 403);
        }

        if (!in_array($order->status, ['delivered', 'received'], true)) {
            return response()->json(['message' => 'Chỉ có thể yêu cầu đổi/trả khi đơn hàng đã giao.'], 422);
        }

        $validated = $request->validate([
            'return_note' => 'required|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.order_item_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $itemIds = collect($validated['items'])->pluck('order_item_id')->unique()->values();
        $orderItems = OrderItem::where('order_id', $order->id)
            ->whereIn('id', $itemIds)
            ->get()
            ->keyBy('id');

        if ($orderItems->count() !== $itemIds->count()) {
            return response()->json(['message' => 'Danh sách sản phẩm đổi/trả không hợp lệ.'], 422);
        }

        $returnedMap = ReturnItem::whereIn('order_item_id', $itemIds)
            ->whereHas('returnRequest', function ($q) {
                $q->whereIn('status', ['requested', 'approved', 'refunded']);
            })
            ->select('order_item_id', DB::raw('SUM(quantity) as qty'))
            ->groupBy('order_item_id')
            ->pluck('qty', 'order_item_id');

        $totalRefund = 0;
        $itemsToCreate = [];

        foreach ($validated['items'] as $item) {
            $orderItem = $orderItems->get($item['order_item_id']);
            $alreadyReturned = (int) ($returnedMap[$orderItem->id] ?? 0);
            $remaining = max(0, (int) $orderItem->quantity - $alreadyReturned);
            $qty = (int) $item['quantity'];

            if ($qty <= 0 || $qty > $remaining) {
                return response()->json(['message' => 'Số lượng đổi/trả vượt quá số lượng còn lại.'], 422);
            }

            $subtotal = $qty * (float) $orderItem->price;
            $totalRefund += $subtotal;
            $itemsToCreate[] = [
                'order_item_id' => $orderItem->id,
                'quantity' => $qty,
                'unit_price' => (float) $orderItem->price,
                'subtotal' => $subtotal,
            ];
        }

        $returnRequest = ReturnRequest::create([
            'order_id' => $order->id,
            'user_id' => $user->id,
            'reason' => $validated['return_note'],
            'status' => 'requested',
            'total_refund' => $totalRefund,
        ]);

        foreach ($itemsToCreate as $item) {
            ReturnItem::create(array_merge($item, ['return_request_id' => $returnRequest->id]));
        }

        $order->update([
            'return_status' => 'requested',
            'return_note' => $validated['return_note'],
        ]);

        $this->notifyAdminsReturnRequest($order->id, $totalRefund);

        return $order->load([
            'items.product',
            'items.variant',
            'payments',
            'returnRequests.items.orderItem.product',
            'returnRequests.items.orderItem.variant',
        ]);
    }

    protected function notifyAdminsReturnRequest(int $orderId, float $totalRefund): void
    {
        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            UserNotification::create([
                'user_id' => $admin->id,
                'title' => 'Yêu cầu đổi/trả mới',
                'message' => 'Đơn hàng có yêu cầu đổi/trả với giá trị ' . number_format($totalRefund) . ' đ',
                'type' => 'return',
                'data' => [
                    'order_id' => $orderId,
                    'total_refund' => $totalRefund,
                ],
            ]);
        }
    }

    protected function awardLoyaltyPoints(Order $order): void
    {
        $earnRate = (float) (Setting::where('key', 'loyalty_earn_rate')->value('value') ?? 0);
        if ($earnRate <= 0) {
            return;
        }

        $reason = 'Tích điểm đơn hàng #' . $order->id;
        $existing = LoyaltyPoint::where('user_id', $order->user_id)
            ->where('reason', $reason)
            ->first();
        if ($existing) {
            return;
        }

        $points = (int) floor(((float) $order->total_price) * $earnRate / 100);
        if ($points <= 0) {
            return;
        }

        LoyaltyPoint::create([
            'user_id' => $order->user_id,
            'points' => $points,
            'reason' => $reason,
        ]);
    }

    protected function refundToWalletIfNeeded(Order $order): void
    {
        $existing = WalletTransaction::where('order_id', $order->id)
            ->where('type', 'refund')
            ->first();

        if ($existing) {
            return;
        }

        $payment = $order->payments()->orderByDesc('id')->first();
        if (! $payment || $payment->status !== 'completed') {
            return;
        }

        $wallet = Wallet::firstOrCreate(['user_id' => $order->user_id], ['balance' => 0]);
        $wallet->update(['balance' => $wallet->balance + $order->total_price]);

        WalletTransaction::create([
            'wallet_id' => $wallet->id,
            'type' => 'refund',
            'amount' => $order->total_price,
            'status' => 'completed',
            'order_id' => $order->id,
            'payment_id' => $payment->id,
            'note' => 'Hoàn tiền do hủy đơn',
        ]);
    }
}
