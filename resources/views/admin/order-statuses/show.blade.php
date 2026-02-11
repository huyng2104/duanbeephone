@extends('admin.layout')

@section('title', 'Chi tiết lịch sử trạng thái')

@section('content')
<div class="mb-4">
    <a href="/admin/order-statuses" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-chevron-left"></i> Quay lại
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card-ghost">
            <h6 class="mb-3">Thông tin cập nhật</h6>
            <table class="table table-sm">
                <tr>
                    <td><strong>ID</strong></td>
                    <td>#{{ $orderStatus->id }}</td>
                </tr>
                <tr>
                    <td><strong>Đơn hàng</strong></td>
                    <td><a href="/admin/orders/{{ $orderStatus->order_id }}">#{{ $orderStatus->order_id }}</a></td>
                </tr>
                <tr>
                    <td><strong>Tài khoản cập nhật</strong></td>
                    <td>{{ $orderStatus->admin->name ?? $orderStatus->admin->email ?? 'Hệ thống' }}</td>
                </tr>
                <tr>
                    <td><strong>Trạng thái</strong></td>
                    <td><span class="badge {{ \App\Models\Order::getStatusBadgeClass($orderStatus->status) }}">{{ \App\Models\Order::STATUS_LABELS[$orderStatus->status] ?? $orderStatus->status }}</span></td>
                </tr>
                <tr>
                    <td><strong>Ghi chú</strong></td>
                    <td>{{ $orderStatus->notes ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Ngày cập nhật</strong></td>
                    <td>{{ $orderStatus->created_at->format('d/m/Y H:i:s') }}</td>
                </tr>
            </table>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-ghost">
            <form method="POST" action="/admin/order-statuses/{{ $orderStatus->id }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Chắc chắn xóa?')">
                    <i class="bi bi-trash"></i> Xóa
                </button>
            </form>
        </div>
    </div>
</div>
@endsection