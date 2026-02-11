@extends('admin.layout')

@section('title', 'Chi tiết tìm kiếm')

@section('content')
<div class="mb-4">
    <a href="/admin/search-logs" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-chevron-left"></i> Quay lại
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card-ghost">
            <h6 class="mb-3">Thông tin tìm kiếm</h6>
            <table class="table table-sm">
                <tr>
                    <td><strong>ID</strong></td>
                    <td>#{{ $searchLog->id }}</td>
                </tr>
                <tr>
                    <td><strong>Khách hàng</strong></td>
                    <td>{{ $searchLog->user->name ?? 'Khách (không đăng nhập)' }}</td>
                </tr>
                <tr>
                    <td><strong>Từ khóa</strong></td>
                    <td><code>{{ $searchLog->query }}</code></td>
                </tr>
                <tr>
                    <td><strong>Số kết quả</strong></td>
                    <td><span class="badge bg-info">{{ $searchLog->results_count }}</span></td>
                </tr>
                <tr>
                    <td><strong>Thời gian</strong></td>
                    <td>{{ $searchLog->created_at->format('d/m/Y H:i:s') }}</td>
                </tr>
            </table>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-ghost">
            <form method="POST" action="/admin/search-logs/{{ $searchLog->id }}">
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