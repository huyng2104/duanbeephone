@extends('admin.layout')

@section('title', 'Thống kê & Báo cáo')
@section('subtitle', 'Phân tích dữ liệu kinh doanh chi tiết')

@section('content')
<div class="row mb-4">
    <!-- Revenue Metrics -->
    <div class="col-md-3">
        <div class="card-ghost text-center">
            <h6 class="text-muted mb-2">Tổng Doanh Thu</h6>
            <h3 class="text-primary">{{ number_format($totalRevenue, 0) }} đ</h3>
            <small class="text-muted">Tất cả thời gian</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-ghost text-center">
            <h6 class="text-muted mb-2">Tháng Này</h6>
            <h3 class="text-success">{{ number_format($monthlyRevenue, 0) }} đ</h3>
            <small class="text-muted">{{ date('m/Y') }}</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-ghost text-center">
            <h6 class="text-muted mb-2">Giá Trung Bình</h6>
            <h3 class="text-info">{{ number_format($averageProductPrice, 0) }} đ</h3>
            <small class="text-muted">Mỗi sản phẩm</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-ghost text-center">
            <h6 class="text-muted mb-2">Khách Hàng Mới</h6>
            <h3 class="text-warning">{{ $newUsersThisMonth }}</h3>
            <small class="text-muted">Tháng này</small>
        </div>
    </div>
</div>

<!-- Orders & Products Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card-ghost">
            <h6 class="mb-3">Tổng Đơn Hàng</h6>
            <h2 class="mb-3">{{ $totalOrders }}</h2>
            <div class="small">
                <span class="badge bg-warning">{{ $pendingOrders }} chờ xử lý</span>
                <span class="badge bg-success">{{ $completedOrders }} hoàn tất</span>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-ghost">
            <h6 class="mb-3">Tổng Sản Phẩm</h6>
            <h2>{{ $totalProducts }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-ghost">
            <h6 class="mb-3">Tổng Khách Hàng</h6>
            <h2>{{ $totalUsers }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-ghost">
            <h6 class="mb-3">Trạng Thái Đơn Hàng</h6>
            <div class="small">
                @forelse($ordersByStatus as $status)
                <div class="mb-2">
                    <span class="badge bg-light text-dark">{{ ucfirst($status->status) }}</span>
                    <strong>{{ $status->count }}</strong>
                </div>
                @empty
                <p class="text-muted">Chưa có dữ liệu</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Top Products -->
<div class="row">
    <div class="col-md-12">
        <div class="card-ghost">
            <h6 class="mb-3">Sản Phẩm Bán Chạy Nhất</h6>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Sản Phẩm</th>
                            <th>Giá</th>
                            <th>Số Lượng Bán</th>
                            <th>Doanh Thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProducts as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ number_format($product->price, 0) }} đ</td>
                            <td><span class="badge bg-primary">{{ $product->order_count ?? 0 }}</span></td>
                            <td><strong>{{ number_format(($product->price * ($product->order_count ?? 0)), 0) }} đ</strong></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">Chưa có dữ liệu</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection