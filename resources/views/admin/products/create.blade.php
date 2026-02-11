@extends('admin.layout')

@section('title', 'Tạo sản phẩm - Bee Phone Admin')

@section('content')
<form method="POST" action="{{ route('products.store') }}">
    @csrf

    <div class="space-y-6">
        <nav class="flex items-center gap-2 text-sm text-[#8a8060]">
            <a class="hover:text-primary transition-colors" href="{{ route('products.index') }}">Sản phẩm</a>
            <span class="material-symbols-outlined text-sm">chevron_right</span>
            <span class="text-[#181611] font-bold">Tạo mới</span>
        </nav>

        @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-bold mb-2">Có lỗi khi tạo sản phẩm:</p>
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black text-[#181611]">Tạo sản phẩm mới</h1>
                <p class="text-[#8a8060] text-sm mt-1">Điền đầy đủ thông tin trước khi lưu.</p>
            </div>
            <div class="flex gap-3">
                <a class="px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50" href="{{ route('products.index') }}">
                    Hủy
                </a>
                <button class="px-6 py-2 text-sm font-bold text-[#181611] bg-primary rounded-lg shadow-sm hover:brightness-105 transition-all" type="submit">
                    Lưu sản phẩm
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            <div class="xl:col-span-2 space-y-8">
                <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center gap-2 mb-6 border-b border-gray-100 pb-4">
                        <span class="material-symbols-outlined text-primary">info</span>
                        <h3 class="text-lg font-bold text-[#181611]">1. Thông tin cơ bản</h3>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Tên sản phẩm *</label>
                            <input class="w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary" name="name" type="text" value="{{ old('name') }}" required />
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Danh mục</label>
                                <select class="w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary" name="categories[]" multiple>
                                    @foreach($categories as $c)
                                    <option value="{{ $c->id }}" {{ in_array($c->id, old('categories', []), true) ? 'selected' : '' }}>{{ $c->name }}</option>
                                    @endforeach
                                </select>
                                <p class="text-[11px] text-[#8a8060] mt-2">Giữ Ctrl (Windows) để chọn nhiều danh mục.</p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Thương hiệu</label>
                                <select class="w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary" name="brand_id">
                                    <option value="">-- Không chọn --</option>
                                    @foreach($brands as $b)
                                    <option value="{{ $b->id }}" {{ (int) old('brand_id') === $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Mô tả ngắn</label>
                            <textarea class="w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary p-4 text-sm" name="description" rows="6" placeholder="Nhập mô tả sản phẩm...">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </section>

                <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center gap-2 mb-6 border-b border-gray-100 pb-4">
                        <span class="material-symbols-outlined text-primary">sell</span>
                        <h3 class="text-lg font-bold text-[#181611]">2. Giá bán &amp; Kho</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">SKU</label>
                            <input class="w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary" name="sku" type="text" value="{{ old('sku') }}" />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Giá (VNĐ)</label>
                            <input class="w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary" name="price" type="text" inputmode="decimal" value="{{ old('price') }}" required />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Kho</label>
                            <input class="w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary" name="stock" type="number" value="{{ old('stock', 0) }}" />
                        </div>
                    </div>
                </section>

                @if(isset($attributes) && $attributes->count())
                <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center gap-2 mb-6 border-b border-gray-100 pb-4">
                        <span class="material-symbols-outlined text-primary">tune</span>
                        <h3 class="text-lg font-bold text-[#181611]">3. Thuộc tính sản phẩm</h3>
                    </div>
                    @include('admin.products._attributes', ['attributes' => $attributes])
                </section>
                @endif
            </div>

            <div class="space-y-8">
                <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center gap-2 mb-6 border-b border-gray-100 pb-4">
                        <span class="material-symbols-outlined text-primary">settings_suggest</span>
                        <h3 class="text-lg font-bold text-[#181611]">4. Cấu hình &amp; Hiển thị</h3>
                    </div>
                    <div class="space-y-6">
                        <div class="space-y-3">
                            <p class="text-sm font-bold text-gray-700">Gắn nhãn sản phẩm</p>
                            <input type="hidden" name="is_new" value="0" />
                            <input type="hidden" name="is_featured" value="0" />
                            <input type="hidden" name="is_bestseller" value="0" />
                            <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-100 bg-gray-50 cursor-pointer">
                                <input class="rounded text-primary focus:ring-primary size-5" name="is_new" type="checkbox" value="1" {{ old('is_new') ? 'checked' : '' }} />
                                <div>
                                    <p class="text-sm font-bold">Sản phẩm mới</p>
                                    <p class="text-[10px] text-gray-500">Hiển thị badge "New" trên thumbnail</p>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-100 hover:bg-gray-50 cursor-pointer transition-colors">
                                <input class="rounded text-primary focus:ring-primary size-5" name="is_featured" type="checkbox" value="1" {{ old('is_featured') ? 'checked' : '' }} />
                                <div>
                                    <p class="text-sm font-bold">Sản phẩm nổi bật</p>
                                    <p class="text-[10px] text-gray-500">Ưu tiên xuất hiện tại trang chủ</p>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-100 hover:bg-gray-50 cursor-pointer transition-colors">
                                <input class="rounded text-primary focus:ring-primary size-5" name="is_bestseller" type="checkbox" value="1" {{ old('is_bestseller') ? 'checked' : '' }} />
                                <div>
                                    <p class="text-sm font-bold">Sản phẩm bán chạy</p>
                                    <p class="text-[10px] text-gray-500">Hệ thống tự động đề xuất</p>
                                </div>
                            </label>
                        </div>
                        <div class="space-y-3">
                            <p class="text-sm font-bold text-gray-700">Trạng thái hiển thị</p>
                            <input type="hidden" name="is_active" value="0" />
                            <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-100 hover:bg-gray-50 cursor-pointer transition-colors">
                                <input class="rounded text-primary focus:ring-primary size-5" name="is_active" type="checkbox" value="1" {{ old('is_active', 1) ? 'checked' : '' }} />
                                <div>
                                    <p class="text-sm font-bold">Hiển thị sản phẩm</p>
                                    <p class="text-[10px] text-gray-500">Sản phẩm sẽ xuất hiện trên cửa hàng</p>
                                </div>
                            </label>
                        </div>
                    </div>
                </section>

                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h4 class="text-sm font-bold mb-2">Ảnh sản phẩm</h4>
                    <p class="text-xs text-[#8a8060]">Bạn sẽ tải ảnh sau khi tạo sản phẩm.</p>
                    <div class="mt-4 aspect-square rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center text-xs text-[#8a8060]">
                        Chưa có ảnh
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection