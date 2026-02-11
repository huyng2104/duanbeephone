@extends('admin.layout')

@section('title', 'Chi tiết điểm thưởng')

@section('content')
<div class="mb-4">
    <a href="/admin/loyalty-points" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-chevron-left"></i> Quay lại
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card-ghost">
            <h6 class="mb-3">Thông tin điểm thưởng</h6>
            <table class="table table-sm">
                <tr>
                    <td><strong>ID</strong></td>
                    <td>#{{ $loyaltyPoint->id }}</td>
                </tr>
                <tr>
                    <td><strong>Khách hàng</strong></td>
                    <td>{{ $loyaltyPoint->user->name }}</td>
                </tr>
                <tr>
                    <td><strong>Số điểm</strong></td>
                    <td><span class="badge bg-warning">{{ $loyaltyPoint->points }}</span></td>
                </tr>
                <tr>
                    <td><strong>Lý do</strong></td>
                    <td>{{ $loyaltyPoint->reason ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Ngày tạo</strong></td>
                    <td>{{ $loyaltyPoint->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-ghost">
            <a href="/admin/loyalty-points/{{ $loyaltyPoint->id }}/edit" class="btn btn-primary w-100 mb-2">
                <i class="bi bi-pencil"></i> Chỉnh sửa
            </a>
            <form method="POST" action="/admin/loyalty-points/{{ $loyaltyPoint->id }}">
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