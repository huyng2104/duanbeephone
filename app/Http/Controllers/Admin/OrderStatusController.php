<?php

namespace App\Http\Controllers\Admin;

use App\Models\OrderStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderStatusController extends Controller
{
    public function index()
    {
        $orderStatuses = OrderStatus::with(['order', 'admin'])->paginate(15);
        return view('admin.order-statuses.index', compact('orderStatuses'));
    }

    public function show(OrderStatus $orderStatus)
    {
        $orderStatus->load(['order', 'admin']);
        return view('admin.order-statuses.show', compact('orderStatus'));
    }

    public function destroy(OrderStatus $orderStatus)
    {
        $orderStatus->delete();
        return redirect('/admin/order-statuses')->with('success', 'Xóa lịch sử thành công');
    }
}
