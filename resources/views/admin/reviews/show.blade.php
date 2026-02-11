@extends('admin.layout')

@section('title', 'Chi tiết đánh giá')

@section('content')
<div class="mb-4">
    <a href="/admin/reviews" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-chevron-left"></i> Quay lại
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card-ghost">
            <h6 class="mb-3">Thông tin đánh giá</h6>
            <table class="table table-sm">
                <tr>
                    <td><strong>Sản phẩm</strong></td>
                    <td>{{ $review->product->name }}</td>
                </tr>
                <tr>
                    <td><strong>Khách hàng</strong></td>
                    <td>{{ $review->user->name }}</td>
                </tr>
                <tr>
                    <td><strong>Đánh giá</strong></td>
                    <td>
                        @for($i = 0; $i < $review->rating; $i++)
                            ⭐
                            @endfor
                    </td>
                </tr>
                <tr>
                    <td><strong>Bình luận</strong></td>
                    <td>{{ $review->comment }}</td>
                </tr>
                <tr>
                    <td><strong>Trạng thái</strong></td>
                    <td>{{ $review->status_label }}</td>
                </tr>
                <tr>
                    <td><strong>Phản hồi</strong></td>
                    <td>{{ $review->admin_reply ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-ghost mb-3">
            <h6 class="mb-3">Duyệt / Ẩn / Phản hồi</h6>
            <form method="POST" action="/admin/reviews/{{ $review->id }}">
                @csrf
                @method('PUT')
                <div class="mb-2">
                    <select name="status" class="form-select">
                        @foreach(\App\Models\Review::STATUSES as $st)
                        <option value="{{ $st }}" {{ $review->status === $st ? 'selected' : '' }}>{{ \App\Models\Review::STATUS_LABELS[$st] ?? $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <textarea name="admin_reply" class="form-control" rows="3" placeholder="Phản hồi (tùy chọn)">{{ old('admin_reply', $review->admin_reply) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-check-lg"></i> Lưu
                </button>
            </form>
        </div>
        <div class="card-ghost">
            <form method="POST" action="/admin/reviews/{{ $review->id }}">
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