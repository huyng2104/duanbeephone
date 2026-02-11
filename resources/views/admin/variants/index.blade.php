@extends('admin.layout')

@section('title', 'Biến thể sản phẩm')

@section('content')
<div class="space-y-6">
    <nav class="flex items-center gap-2 text-sm text-[#8a8060]">
        <a class="hover:text-primary transition-colors" href="/admin/products">Sản phẩm</a>
        <span class="material-symbols-outlined text-sm">chevron_right</span>
        <span class="text-[#181611] font-bold">Biến thể</span>
    </nav>

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-[#181611]">Biến thể sản phẩm</h1>
            <p class="text-[#8a8060] text-sm mt-1">{{ $product->name }} · #{{ $product->id }}</p>
        </div>
        <div class="flex gap-3">
            <span class="px-3 py-2 text-xs font-bold rounded-lg bg-[#f5f3f0] text-[#181611]">{{ $product->variants->count() }} biến thể</span>
            <a href="{{ route('products.variants.create', $product) }}" class="px-4 py-2 text-sm font-bold text-[#181611] bg-primary rounded-lg shadow-sm hover:brightness-105 transition-all">
                Thêm biến thể
            </a>
            <a href="/admin/products" class="px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                Danh sách sản phẩm
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-bold text-[#181611]">Danh sách biến thể</h3>
            <p class="text-sm text-[#8a8060]">Chọn sửa hoặc xóa ở từng dòng.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500">
                        <th class="px-6 py-4 w-20">ID</th>
                        <th class="px-6 py-4 w-28">Ảnh</th>
                        <th class="px-6 py-4">SKU</th>
                        <th class="px-6 py-4 min-w-[220px]">Thuộc tính</th>
                        <th class="px-6 py-4 w-32">Giá</th>
                        <th class="px-6 py-4 w-24">Kho</th>
                        <th class="px-6 py-4 w-28">Trạng thái</th>
                        <th class="px-6 py-4 text-right w-40">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($product->variants as $variant)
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
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4 font-medium">#{{ $variant->id }}</td>
                        <td class="px-6 py-4">
                            @if($variant->image_url)
                            <img src="{{ $variant->image_url }}" alt="" class="w-16 h-12 object-cover rounded-lg border border-gray-200" />
                            @else
                            <div class="w-16 h-12 rounded-lg bg-gray-100 border border-dashed border-gray-200"></div>
                            @endif
                        </td>
                        <td class="px-6 py-4">{{ $variant->sku ?? '—' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $attrText ?: '—' }}</td>
                        <td class="px-6 py-4">{{ $variant->price !== null ? number_format($variant->price, 0, ',', '.') . 'đ' : '—' }}</td>
                        <td class="px-6 py-4">{{ $variant->stock ?? 0 }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center justify-center min-w-[88px] px-2.5 py-1 rounded-full text-[11px] font-bold {{ $variant->is_active ? 'bg-emerald-50 text-emerald-600' : 'bg-gray-50 text-gray-500' }}">
                                {{ $variant->is_active ? 'Đang bán' : 'Tạm ẩn' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('products.variants.edit', [$product, $variant]) }}" class="p-1.5 text-gray-400 hover:text-amber-500 hover:bg-amber-50 rounded-lg transition-all" title="Sửa">
                                    <span class="material-symbols-outlined text-xl">edit</span>
                                </a>
                                <a href="{{ route('products.variants.delete', [$product, $variant]) }}" class="p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all" title="Xóa">
                                    <span class="material-symbols-outlined text-xl">delete</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center text-gray-500">Chưa có biến thể</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection