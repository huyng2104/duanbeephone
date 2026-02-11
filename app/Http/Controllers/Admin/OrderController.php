<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\UserNotification;
use App\Models\OrderStatus;

class OrderController extends Controller
{
    public function index()
    {
        $q = request('q');
        $status = request('status');

        $orders = Order::with('user')
            ->when($q, function ($query) use ($q) {
                $query->where('id', $q)
                    ->orWhereHas('user', function ($q2) use ($q) {
                        $q2->where('name', 'like', "%{$q}%")
                            ->orWhere('email', 'like', "%{$q}%");
                    });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'user');
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $statuses = Order::STATUSES;
        return view('admin.orders.edit', compact('order', 'statuses'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', Order::STATUSES),
            'notes' => 'nullable|string',
        ]);

        if ($validated['status'] === 'cancelled') {
            return redirect()->back()->with('error', 'Hủy đơn phải dùng chức năng Hủy đơn hàng kèm lý do');
        }

        if (! $order->canTransitionTo($validated['status'])) {
            return redirect()->back()->with('error', 'Trạng thái chỉ được chuyển sang bước tiếp theo, không thể quay lại hoặc nhảy bước');
        }

        $order->update($validated);
        $this->logOrderStatus($order, $validated['notes'] ?? null);
        $this->notifyOrderStatusChanged($order);
        return redirect('/admin/orders')->with('success', 'Cập nhật đơn hàng thành công');
    }

    protected function notifyOrderStatusChanged(Order $order): void
    {
        $statusLabel = Order::STATUS_LABELS[$order->status] ?? $order->status;

        UserNotification::create([
            'user_id' => $order->user_id,
            'title' => 'Đơn hàng đã cập nhật',
            'message' => 'Trạng thái mới: ' . $statusLabel,
            'type' => 'order_status',
            'data' => [
                'order_id' => $order->id,
                'status' => $order->status,
            ],
        ]);
    }

    public function cancel(Request $request, Order $order)
    {
        $validated = $request->validate([
            'cancel_reason' => 'required|string|max:500',
        ]);

        if ($order->status === 'cancelled') {
            return redirect()->back()->with('error', 'Đơn hàng đã bị hủy trước đó');
        }

        $order->update([
            'status' => 'cancelled',
            'cancel_reason' => $validated['cancel_reason'],
        ]);

        $this->logOrderStatus($order, $validated['cancel_reason']);

        $this->refundToWalletIfNeeded($order);

        return redirect()->back()->with('success', 'Đã hủy đơn hàng');
    }

    protected function logOrderStatus(Order $order, ?string $notes = null): void
    {
        OrderStatus::create([
            'order_id' => $order->id,
            'admin_id' => session('admin_id'),
            'status' => $order->status,
            'notes' => $notes,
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
        if (!$payment || $payment->status !== 'completed') {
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

    public function confirmReturn(Request $request, Order $order)
    {
        $validated = $request->validate([
            'return_status' => 'required|in:' . implode(',', Order::RETURN_STATUSES),
            'return_note' => 'nullable|string|max:500',
        ]);

        $order->update($validated);
        return redirect()->back()->with('success', 'Đã cập nhật đổi/trả hàng');
    }

    public function print(Order $order)
    {
        $order->load('items.product', 'user');
        $pdf = Pdf::loadView('admin.orders.print', compact('order'));
        return $pdf->download('don-hang-' . $order->id . '.pdf');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect('/admin/orders')->with('success', 'Xóa đơn hàng thành công');
    }
}
