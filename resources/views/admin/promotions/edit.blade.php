@extends('admin.layout')

@section('title', 'Chỉnh sửa khuyến mãi')

@section('content')
<div class="mb-4">
    <a href="/admin/promotions" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-chevron-left"></i> Quay lại
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card-ghost">
            <form method="POST" action="/admin/promotions/{{ $promotion->id }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Mã code</label>
                    <input type="text" class="form-control @error('code') is-invalid @enderror" name="code" value="{{ $promotion->code }}" required>
                    @error('code') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Loại giảm giá</label>
                    <select class="form-control @error('discount_type') is-invalid @enderror" name="discount_type" required>
                        <option value="percentage" {{ $promotion->discount_type === 'percentage' ? 'selected' : '' }}>Phần trăm (%)</option>
                        <option value="fixed" {{ $promotion->discount_type === 'fixed' ? 'selected' : '' }}>Cố định (đ)</option>
                    </select>
                    @error('discount_type') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Giá trị giảm</label>
                    <input type="number" class="form-control @error('discount_value') is-invalid @enderror" name="discount_value" value="{{ $promotion->discount_value }}" step="0.01" required>
                    @error('discount_value') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Đơn tối thiểu (đ)</label>
                    <input type="number" class="form-control @error('min_order_value') is-invalid @enderror" name="min_order_value" value="{{ $promotion->min_order_value }}" step="0.01">
                    @error('min_order_value') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Số lượng tối thiểu</label>
                    <input type="number" class="form-control @error('min_quantity') is-invalid @enderror" name="min_quantity" value="{{ $promotion->min_quantity }}">
                    @error('min_quantity') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Số lần sử dụng tối đa</label>
                    <input type="number" class="form-control @error('max_uses') is-invalid @enderror" name="max_uses" value="{{ $promotion->max_uses }}">
                    @error('max_uses') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Áp dụng cho sản phẩm</label>
                    <select name="products[]" class="form-select" multiple>
                        @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ in_array($p->id, old('products', $selectedProducts)) ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted">Bỏ trống = áp dụng toàn bộ sản phẩm</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ngày bắt đầu</label>
                    <input type="datetime-local" class="form-control @error('start_date') is-invalid @enderror" name="start_date" value="{{ $promotion->start_date?->format('Y-m-d\\TH:i') }}" required>
                    @error('start_date') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Ngày kết thúc</label>
                    <input type="datetime-local" class="form-control @error('end_date') is-invalid @enderror" name="end_date" value="{{ $promotion->end_date?->format('Y-m-d\\TH:i') }}">
                    @error('end_date') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3 form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" class="form-check-input" name="is_active" value="1" {{ old('is_active', $promotion->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label">Kích hoạt</label>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Lưu thay đổi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection