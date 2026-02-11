@extends('admin.layout')

@section('title', 'Xóa biến thể')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h4 class="mb-1">Xóa biến thể</h4>
        <div class="text-muted small">
            {{ $product->name }} · #{{ $product->id }} · Biến thể #{{ $variant->id }}
        </div>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('products.variants.index', $product) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Danh sách biến thể
        </a>
    </div>
</div>

@php
$attrs = $variant->attributes;
$attrText = '';
if (is_array($attrs)) {
foreach ($attrs as $k => $v) {
$attrText .= $k . ': ' . $v . '; ';
}
$attrText = trim($attrText);
}
@endphp

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="alert alert-warning">
            Bạn có chắc chắn muốn xóa biến thể này?
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="text-muted small">Ảnh</div>
                @if($variant->image_path)
                <img src="{{ asset('storage/' . $variant->image_path) }}" alt="" style="width:120px;height:90px;object-fit:cover;border-radius:8px;border:1px solid #f1f1f1">
                @else
                <div style="width:120px;height:90px;border-radius:8px;background:#f5f5f5;border:1px dashed #e3e3e3"></div>
                @endif
            </div>
            <div class="col-md-8">
                <div class="mb-2"><strong>SKU:</strong> {{ $variant->sku ?? '---' }}</div>
                <div class="mb-2"><strong>Thuộc tính:</strong> {{ $attrText ?: '---' }}</div>
                <div class="mb-2"><strong>Giá:</strong> {{ $variant->price !== null ? number_format($variant->price, 0, ',', '.') . 'đ' : '---' }}</div>
                <div class="mb-2"><strong>Kho:</strong> {{ $variant->stock }}</div>
                <div class="mb-2"><strong>Trạng thái:</strong> {{ $variant->is_active ? 'Bật' : 'Tắt' }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('products.variants.destroy', [$product, $variant]) }}">
            @csrf
            @method('DELETE')
            <div class="d-flex gap-2">
                <button class="btn btn-danger" type="submit">
                    <i class="bi bi-trash"></i> Xóa biến thể
                </button>
                <a href="{{ route('products.variants.index', $product) }}" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
@endsection