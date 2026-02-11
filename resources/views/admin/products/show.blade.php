@extends('admin.layout')

@section('title', 'Chi tiết sản phẩm - Bee Phone Admin')

@section('content')
@php
$avgRating = $product->reviews->avg('rating');
$reviewCount = $product->reviews->count();
$attributeGroups = $product->attributeValues->groupBy(function ($value) {
return optional($value->attribute)->name ?: 'Khác';
});
@endphp

<div class="space-y-6">
    <nav class="flex items-center gap-2 text-sm text-[#8a8060]">
        <a class="hover:text-primary transition-colors" href="/admin/products">Sản phẩm</a>
        <span class="material-symbols-outlined text-sm">chevron_right</span>
        <span class="text-[#181611] font-bold">Chi tiết</span>
    </nav>

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-[#181611]">{{ $product->name }}</h1>
            <p class="text-[#8a8060] text-sm mt-1">ID sản phẩm: #{{ $product->id }}</p>
        </div>
        <div class="flex gap-3">
            <a class="px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50" href="/admin/products">
                Quay lại
            </a>
            <a class="px-6 py-2 text-sm font-bold text-[#181611] bg-primary rounded-lg shadow-sm hover:brightness-105 transition-all" href="/admin/products/{{ $product->id }}/edit">
                Chỉnh sửa
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <div class="xl:col-span-2 space-y-8">
            <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center gap-2 mb-6 border-b border-gray-100 pb-4">
                    <span class="material-symbols-outlined text-primary">info</span>
                    <h3 class="text-lg font-bold text-[#181611]">1. Thông tin cơ bản</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-[#8a8060] uppercase">SKU</p>
                        <p class="text-sm font-bold">{{ $product->sku ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#8a8060] uppercase">Trạng thái</p>
                        <p class="text-sm font-bold">{{ $product->is_active ? 'Đang hiển thị' : 'Đã ẩn' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#8a8060] uppercase">Giá bán</p>
                        <p class="text-sm font-bold">{{ number_format($product->price, 0, ',', '.') }}đ</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#8a8060] uppercase">Tồn kho</p>
                        <p class="text-sm font-bold">{{ $product->stock ?? 0 }}</p>
                    </div>
                </div>
                <div class="mt-6">
                    <p class="text-xs text-[#8a8060] uppercase">Mô tả</p>
                    <p class="text-sm text-[#181611] mt-2 whitespace-pre-line">{{ $product->description ?: 'Chưa có mô tả.' }}</p>
                </div>
            </section>

            <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center gap-2 mb-6 border-b border-gray-100 pb-4">
                    <span class="material-symbols-outlined text-primary">category</span>
                    <h3 class="text-lg font-bold text-[#181611]">2. Danh mục &amp; Thương hiệu</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-[#8a8060] uppercase">Thương hiệu</p>
                        <p class="text-sm font-bold">{{ $product->brand->name ?? 'Chưa chọn' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#8a8060] uppercase">Danh mục</p>
                        @if($product->categories->isEmpty())
                        <p class="text-sm font-bold">Chưa chọn</p>
                        @else
                        <div class="flex flex-wrap gap-2 mt-1">
                            @foreach($product->categories as $category)
                            <span class="px-2 py-1 rounded bg-[#f5f3f0] text-[#181611] text-xs font-bold">{{ $category->name }}</span>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </section>

            <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center gap-2 mb-6 border-b border-gray-100 pb-4">
                    <span class="material-symbols-outlined text-primary">tune</span>
                    <h3 class="text-lg font-bold text-[#181611]">3. Thuộc tính</h3>
                </div>
                @if($attributeGroups->isEmpty())
                <p class="text-sm text-[#8a8060]">Chưa có thuộc tính.</p>
                @else
                <div class="space-y-4">
                    @foreach($attributeGroups as $name => $values)
                    <div>
                        <p class="text-xs text-[#8a8060] uppercase">{{ $name }}</p>
                        <div class="flex flex-wrap gap-2 mt-2">
                            @foreach($values as $value)
                            <span class="px-2 py-1 rounded border border-gray-200 text-xs font-semibold">{{ $value->value }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </section>

            <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center gap-2 mb-6 border-b border-gray-100 pb-4">
                    <span class="material-symbols-outlined text-primary">imagesmode</span>
                    <h3 class="text-lg font-bold text-[#181611]">4. Hình ảnh &amp; Video</h3>
                </div>
                @if($product->media->isEmpty())
                <p class="text-sm text-[#8a8060]">Chưa có ảnh/video.</p>
                @else
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($product->media as $media)
                    <div class="border border-gray-200 rounded-lg overflow-hidden bg-white">
                        <div class="relative aspect-square bg-gray-50">
                            @if($media->type === 'video')
                            <video class="w-full h-full object-cover" controls src="{{ asset('storage/' . $media->path) }}"></video>
                            @else
                            <img class="w-full h-full object-cover" src="{{ asset('storage/' . $media->path) }}" alt="" />
                            @endif
                            @if($media->is_primary)
                            <span class="absolute top-2 left-2 text-[10px] font-bold bg-primary text-[#181611] px-2 py-1 rounded">Ảnh chính</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </section>

            <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center gap-2 mb-6 border-b border-gray-100 pb-4">
                    <span class="material-symbols-outlined text-primary">account_tree</span>
                    <h3 class="text-lg font-bold text-[#181611]">5. Biến thể</h3>
                </div>
                @if($product->variants->isEmpty())
                <p class="text-sm text-[#8a8060]">Chưa có biến thể.</p>
                @else
                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-700">
                            <tr>
                                <th class="px-4 py-3">SKU</th>
                                <th class="px-4 py-3">Giá</th>
                                <th class="px-4 py-3">Kho</th>
                                <th class="px-4 py-3">Trạng thái</th>
                                <th class="px-4 py-3">Thuộc tính</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($product->variants as $variant)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium">{{ $variant->sku ?? '—' }}</td>
                                <td class="px-4 py-3">{{ number_format($variant->price ?? 0, 0, ',', '.') }}đ</td>
                                <td class="px-4 py-3">{{ $variant->stock ?? 0 }}</td>
                                <td class="px-4 py-3">{{ $variant->is_active ? 'Đang hiển thị' : 'Đã ẩn' }}</td>
                                <td class="px-4 py-3">
                                    @if(is_array($variant->attributes) && count($variant->attributes))
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($variant->attributes as $key => $val)
                                        <span class="px-2 py-1 rounded bg-[#f5f3f0] text-[#181611] text-[10px] font-bold">{{ $key }}: {{ $val }}</span>
                                        @endforeach
                                    </div>
                                    @else
                                    —
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </section>

            <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center gap-2 mb-6 border-b border-gray-100 pb-4">
                    <span class="material-symbols-outlined text-primary">reviews</span>
                    <h3 class="text-lg font-bold text-[#181611]">6. Bình luận &amp; Đánh giá</h3>
                </div>
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <p class="text-xs text-[#8a8060] uppercase">Điểm trung bình</p>
                        <p class="text-lg font-bold">{{ number_format($avgRating ?? 0, 1) }}/5</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#8a8060] uppercase">Tổng đánh giá</p>
                        <p class="text-lg font-bold">{{ number_format($reviewCount) }}</p>
                    </div>
                </div>
                @if($product->reviews->isEmpty())
                <p class="text-sm text-[#8a8060]">Chưa có đánh giá.</p>
                @else
                <div class="space-y-4">
                    @foreach($product->reviews as $review)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-bold">{{ $review->user->name ?? 'Khách hàng' }}</p>
                                <p class="text-xs text-[#8a8060]">{{ $review->reviewed_at ? $review->reviewed_at->format('d/m/Y H:i') : $review->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <span class="px-2 py-1 rounded text-xs font-bold bg-[#f5f3f0] text-[#181611]">{{ \App\Models\Review::STATUS_LABELS[$review->status] ?? $review->status }}</span>
                        </div>
                        <div class="mt-2 flex items-center gap-2">
                            <span class="text-xs text-[#8a8060]">Đánh giá:</span>
                            <span class="text-sm font-bold">{{ $review->rating }}/5</span>
                        </div>
                        <p class="text-sm text-[#181611] mt-3">{{ $review->comment }}</p>
                        @if($review->images->isNotEmpty())
                        <div class="flex flex-wrap gap-2 mt-3">
                            @foreach($review->images as $image)
                            <img class="w-20 h-20 object-cover rounded border border-gray-200" src="{{ asset('storage/' . $image->path) }}" alt="" />
                            @endforeach
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif
            </section>
        </div>

        <div class="space-y-8">
            <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center gap-2 mb-6 border-b border-gray-100 pb-4">
                    <span class="material-symbols-outlined text-primary">analytics</span>
                    <h3 class="text-lg font-bold text-[#181611]">Tổng quan nhanh</h3>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#8a8060]">Đã bán (tổng)</span>
                        <span class="text-sm font-bold">{{ number_format($soldTotal ?? 0) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#8a8060]">Lượt đánh giá</span>
                        <span class="text-sm font-bold">{{ number_format($reviewCount) }}</span>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection