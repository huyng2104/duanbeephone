@extends('admin.layout')

@section('title', 'Quản lý lịch sử trạng thái')
@section('subtitle', 'Danh sách cập nhật trạng thái đơn hàng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">Danh sách lịch sử trạng thái</h5>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Đơn hàng</th>
                <th>Tài khoản</th>
                <th>Trạng thái</th>
                <th>Ghi chú</th>
                <th>Ngày cập nhật</th>
                <th class="text-end">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orderStatuses as $status)
            <tr>
                <td>#{{ $status->id }}</td>
                <td>Đơn #{{ $status->order_id }}</td>
                <td>{{ $status->admin->name ?? $status->admin->email ?? 'Hệ thống' }}</td>
                <td><span class="badge {{ \App\Models\Order::getStatusBadgeClass($status->status) }}">{{ \App\Models\Order::STATUS_LABELS[$status->status] ?? $status->status }}</span></td>
                <td>{{ Str::limit($status->notes, 40) ?? 'N/A' }}</td>
                <td>{{ $status->created_at->format('d/m/Y H:i') }}</td>
                <td class="text-end">
                    <a href="/admin/order-statuses/{{ $status->id }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i>
                    </a>
                    <form method="POST" action="/admin/order-statuses/{{ $status->id }}" style="display: inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Chắc chắn xóa?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted py-4">Chưa có dữ liệu</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $orderStatuses->links() }}
@endsection