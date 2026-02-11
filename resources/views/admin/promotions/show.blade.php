@extends('admin.layout')

@section('title', 'Báo cáo khuyến mãi')
@section('subtitle', 'Lượt sử dụng mã giảm giá')

@section('content')
<div class="mb-4">
    <a href="/admin/promotions" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-chevron-left"></i> Quay lại
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card-ghost mb-3">
            <h6 class="mb-3">Thông tin mã</h6>
            <table class="table table-sm">
                <tr>
                    <td><strong>Mã</strong></td>
                    <td><code>{{ $promotion->code }}</code></td>
                </tr>
                <tr>
                    <td><strong>Loại</strong></td>
                    <td>{{ $promotion->discount_type === 'percentage' ? 'Phần trăm' : 'Cố định' }}</td>
                </tr>
                <tr>
                    <td><strong>Giá trị</strong></td>
                    <td>{{ $promotion->discount_value }} {{ $promotion->discount_type === 'percentage' ? '%' : 'đ' }}</td>
                </tr>
                <tr>
                    <td><strong>Điều kiện</strong></td>
                    <td>
                        @php
                        $conds = [];
                        if ($promotion->min_order_value) $conds[] = 'Đơn tối thiểu ' . number_format($promotion->min_order_value, 0) . ' đ';
                        if ($promotion->min_quantity) $conds[] = 'Số lượng tối thiểu ' . $promotion->min_quantity;
                        @endphp
                        {{ empty($conds) ? 'Không giới hạn' : implode(', ', $conds) }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Thời hạn</strong></td>
                    <td>{{ $promotion->start_date?->format('d/m/Y H:i') }} - {{ $promotion->end_date?->format('d/m/Y H:i') ?? 'Không giới hạn' }}</td>
                </tr>
                <tr>
                    <td><strong>Trạng thái</strong></td>
                    <td>{{ $promotion->is_active ? 'Đang bật' : 'Tạm tắt' }}</td>
                </tr>
                <tr>
                    <td><strong>Lượt sử dụng</strong></td>
                    <td>{{ $promotion->used_count }} / {{ $promotion->max_uses ?? 'Không giới hạn' }}</td>
                </tr>
            </table>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-ghost">
            <h6 class="mb-3">Sản phẩm áp dụng</h6>
            @if($promotion->products->count())
            <ul class="mb-0">
                @foreach($promotion->products as $p)
                <li>{{ $p->name }}</li>
                @endforeach
            </ul>
            @else
            <div class="text-muted">Áp dụng cho tất cả sản phẩm</div>
            @endif
        </div>
    </div>
</div>

<div class="card-ghost mt-3">
    <h6 class="mb-3">Lịch sử sử dụng</h6>
    <div class="table-responsive">
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Khách hàng</th>
                    <th>Đơn hàng</th>
                    <th>Giảm giá</th>
                    <th>Thời gian</th>
                </tr>
            </thead>
            <tbody>
                @forelse($promotion->usages as $u)
                <tr>
                    <td>#{{ $u->id }}</td>
                    <td>{{ $u->user->name ?? 'N/A' }}</td>
                    <td>{{ $u->order_id ? ('#' . $u->order_id) : '-' }}</td>
                    <td>{{ number_format($u->discount_amount, 0) }} đ</td>
                    <td>{{ $u->used_at?->format('d/m/Y H:i') ?? $u->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-3">Chưa có dữ liệu</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection