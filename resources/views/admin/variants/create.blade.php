@extends('admin.layout')

@section('title', 'Thêm biến thể')

@section('content')
<div class="space-y-6">
    <nav class="flex items-center gap-2 text-sm text-[#8a8060]">
        <a class="hover:text-primary transition-colors" href="/admin/products">Sản phẩm</a>
        <span class="material-symbols-outlined text-sm">chevron_right</span>
        <a class="hover:text-primary transition-colors" href="{{ route('products.variants.index', $product) }}">Biến thể</a>
        <span class="material-symbols-outlined text-sm">chevron_right</span>
        <span class="text-[#181611] font-bold">Thêm mới</span>
    </nav>

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-[#181611]">Thêm biến thể</h1>
            <p class="text-[#8a8060] text-sm mt-1">{{ $product->name }} · #{{ $product->id }}</p>
        </div>
        <a href="{{ route('products.variants.index', $product) }}" class="px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
            Quay lại
        </a>
    </div>

    <form action="{{ route('products.variants.store', $product) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_320px] gap-6">
        @csrf
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
                <div>
                    <h3 class="text-lg font-bold text-[#181611]">Thông tin biến thể</h3>
                    <p class="text-sm text-[#8a8060]">Điền SKU, giá, kho và thuộc tính.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-semibold text-[#181611]">SKU</label>
                        <input type="text" name="sku" value="{{ old('sku') }}" class="mt-2 w-full rounded-xl border-gray-200 focus:ring-2 focus:ring-[#f0b429]/30" placeholder="SKU">
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-[#181611]">Giá</label>
                        <div class="mt-2 flex">
                            <input type="number" name="price" value="{{ old('price') }}" class="w-full rounded-l-xl border-gray-200 focus:ring-2 focus:ring-[#f0b429]/30" placeholder="Giá" step="0.01">
                            <span class="inline-flex items-center px-3 rounded-r-xl border border-l-0 border-gray-200 bg-gray-50 text-sm text-gray-500">đ</span>
                        </div>
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-[#181611]">Kho</label>
                        <input type="number" name="stock" value="{{ old('stock', 0) }}" class="mt-2 w-full rounded-xl border-gray-200 focus:ring-2 focus:ring-[#f0b429]/30" placeholder="Kho" min="0">
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-[#181611]">Trạng thái</label>
                        <select name="is_active" class="mt-2 w-full rounded-xl border-gray-200 focus:ring-2 focus:ring-[#f0b429]/30">
                            <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>Đang bán</option>
                            <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Tạm ẩn</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-sm font-semibold text-[#181611]">Thuộc tính</label>
                    <textarea name="attributes" class="mt-2 w-full rounded-xl border-gray-200 focus:ring-2 focus:ring-[#f0b429]/30" rows="4" placeholder="VD: Màu: Đen; Dung lượng: 256GB">{{ old('attributes') }}</textarea>
                    <p class="text-xs text-[#8a8060] mt-2">Tách các thuộc tính bằng dấu ;</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <label class="text-sm font-semibold text-[#181611]">Ảnh biến thể</label>
                <input type="file" name="image" class="mt-3 w-full rounded-xl border-gray-200 file:mr-4 file:rounded-lg file:border-0 file:bg-[#f5f3f0] file:px-4 file:py-2 file:text-sm file:font-semibold file:text-[#181611]" accept="image/*">
                <p class="text-xs text-[#8a8060] mt-2">Dung lượng tối đa 2MB.</p>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-[#181611]">Hành động</h3>
                <p class="text-sm text-[#8a8060]">Lưu hoặc quay lại danh sách biến thể.</p>
                <div class="mt-6 space-y-3">
                    <button type="submit" class="w-full px-4 py-3 text-sm font-bold text-[#181611] bg-primary rounded-xl shadow-sm hover:brightness-105">Lưu biến thể</button>
                    <a href="{{ route('products.variants.index', $product) }}" class="block w-full px-4 py-3 text-center text-sm font-semibold text-gray-600 bg-gray-100 rounded-xl hover:bg-gray-200">Hủy</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection