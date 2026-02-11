@extends('admin.layout')

@section('title', 'Chỉnh sửa sản phẩm - Bee Phone Admin')

@section('content')
@php
$selectedCategories = $product->categories->pluck('id')->all();
@endphp

<form id="product-update-form" method="POST" action="/admin/products/{{ $product->id }}">
    @csrf
    @method('PUT')
</form>

@if($errors->any())
<div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
    <p class="font-semibold">Không thể lưu sản phẩm. Vui lòng kiểm tra lại dữ liệu.</p>
    <ul class="mt-2 list-disc pl-5 space-y-1">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="space-y-6">
    <nav class="flex items-center gap-2 text-sm text-[#8a8060]">
        <a class="hover:text-primary transition-colors" href="/admin/products">Sản phẩm</a>
        <span class="material-symbols-outlined text-sm">chevron_right</span>
        <span class="text-[#181611] font-bold">Chỉnh sửa</span>
    </nav>

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-[#181611]">Chỉnh sửa sản phẩm: {{ $product->name }}</h1>
            <p class="text-[#8a8060] text-sm mt-1">ID sản phẩm: #{{ $product->id }}</p>
        </div>
        <div class="flex gap-3">
            <a class="px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50" href="/admin/products">
                Hủy
            </a>
            <button class="px-6 py-2 text-sm font-bold text-[#181611] bg-primary rounded-lg shadow-sm hover:brightness-105 transition-all" type="submit" form="product-update-form">
                Lưu thay đổi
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
                        <input class="w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary" name="name" type="text" value="{{ old('name', $product->name) }}" form="product-update-form" required />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Giá bán *</label>
                            <input class="w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary" name="price" type="text" inputmode="decimal" value="{{ old('price', $product->price ?? 0) }}" form="product-update-form" required />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">SKU</label>
                            <input class="w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary" name="sku" type="text" value="{{ old('sku', $product->sku) }}" form="product-update-form" />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Tồn kho</label>
                            <input class="w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary" name="stock" type="number" min="0" value="{{ old('stock', $product->stock ?? 0) }}" form="product-update-form" />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Danh mục</label>
                            <select class="w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary" name="categories[]" multiple form="product-update-form">
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ in_array($category->id, old('categories', $selectedCategories), true) ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <p class="text-[11px] text-[#8a8060] mt-2">Giữ Ctrl (Windows) để chọn nhiều danh mục.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Thương hiệu</label>
                            <select class="w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary" name="brand_id" form="product-update-form">
                                <option value="">-- Chọn thương hiệu --</option>
                                @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ (int) old('brand_id', $product->brand_id) === $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Trạng thái hiển thị</label>
                        <select class="w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary" name="is_active" form="product-update-form">
                            <option value="1" {{ old('is_active', $product->is_active) ? 'selected' : '' }}>Hiển thị</option>
                            <option value="0" {{ !old('is_active', $product->is_active) ? 'selected' : '' }}>Ẩn</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Mô tả chi tiết</label>
                        <textarea class="w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary p-4 text-sm" name="description" rows="8" form="product-update-form" placeholder="Nhập mô tả sản phẩm...">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>
            </section>

            <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center gap-2 mb-6 border-b border-gray-100 pb-4">
                    <span class="material-symbols-outlined text-primary">imagesmode</span>
                    <h3 class="text-lg font-bold text-[#181611]">2. Quản lý hình ảnh/video</h3>
                </div>
                <form class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6" method="POST" action="{{ route('products.media.upload', $product) }}" enctype="multipart/form-data">
                    @csrf
                    <label class="aspect-square border-2 border-dashed border-gray-300 rounded-lg flex flex-col items-center justify-center hover:border-primary hover:bg-primary/5 transition-colors cursor-pointer relative overflow-hidden" for="media-file">
                        <img class="absolute inset-0 w-full h-full object-cover hidden" id="media-preview" alt="" />
                        <div class="flex flex-col items-center justify-center gap-2 text-center" id="media-placeholder">
                            <span class="material-symbols-outlined text-gray-400">add_photo_alternate</span>
                            <span class="text-xs text-gray-400">Thêm ảnh</span>
                        </div>
                        <input class="hidden" id="media-file" type="file" name="file" accept="image/*,video/*" required />
                    </label>
                    <div class="md:col-span-3 flex items-center gap-3">
                        <button class="px-4 py-2 text-sm font-bold text-[#181611] bg-primary rounded-lg shadow-sm hover:brightness-105 transition-all" type="submit">
                            Tải lên
                        </button>
                        <div class="text-xs text-[#8a8060]">
                            <p>Chọn 1 file ảnh hoặc video, dung lượng theo cấu hình hệ thống.</p>
                            <p class="mt-1" id="media-filename">Chưa chọn file.</p>
                        </div>
                    </div>
                </form>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-bold text-gray-700">Danh sách ảnh/video</p>
                        <span class="text-xs text-[#8a8060]" id="media-total">Tổng: {{ $product->media->count() }}</span>
                    </div>
                    @if($product->media->isEmpty())
                    <p class="text-sm text-[#8a8060]">Chưa có ảnh/video nào.</p>
                    @else
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($product->media as $media)
                        <div class="group border border-gray-200 rounded-lg overflow-hidden bg-white" data-media-card data-media-id="{{ $media->id }}">
                            <div class="relative aspect-square bg-gray-50">
                                @if($media->type === 'video')
                                <video class="w-full h-full object-cover" controls src="{{ asset('storage/' . $media->path) }}"></video>
                                @else
                                <img class="w-full h-full object-cover" src="{{ asset('storage/' . $media->path) }}" alt="" />
                                @endif
                                <span class="absolute top-2 left-2 text-[10px] font-bold px-2 py-1 rounded {{ $media->is_primary ? 'bg-primary text-[#181611]' : 'bg-white/90 text-[#181611]' }}" data-media-badge>
                                    {{ $media->is_primary ? 'Ảnh chính' : 'Ảnh phụ' }}
                                </span>
                            </div>
                            <div class="p-3 flex items-center justify-between gap-2">
                                <button class="text-xs font-semibold text-[#181611] px-2 py-1 rounded border border-gray-200 hover:bg-gray-50" type="button" data-media-primary-url="{{ route('products.media.set_primary', $media) }}">
                                    Đặt ảnh chính
                                </button>
                                <button class="text-xs font-semibold text-red-600 px-2 py-1 rounded border border-red-100 hover:bg-red-50" type="button" data-media-delete-url="{{ route('products.media.delete', $media) }}">
                                    Xóa
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                <input type="hidden" id="media-delete-csrf" value="{{ csrf_token() }}" />
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Link Video YouTube</label>
                    <div class="flex gap-2">
                        <input class="flex-1 rounded-lg border-gray-300 focus:ring-primary focus:border-primary" placeholder="https://youtube.com/watch?v=..." type="text" />
                        <button class="px-4 py-2 bg-gray-100 rounded-lg text-sm font-medium hover:bg-gray-200" type="button">Kiểm tra</button>
                    </div>
                </div>
            </section>

            <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between gap-4 mb-6 border-b border-gray-100 pb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">account_tree</span>
                        <h3 class="text-lg font-bold text-[#181611]">3. Biến thể sản phẩm</h3>
                    </div>
                    <a class="px-3 py-2 text-xs font-semibold text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200" href="{{ route('products.variants.index', $product) }}">
                        Quản lý biến thể
                    </a>
                </div>
                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-700">
                            <tr>
                                <th class="px-4 py-3">Biến thể</th>
                                <th class="px-4 py-3">SKU</th>
                                <th class="px-4 py-3">Giá bán (₫)</th>
                                <th class="px-4 py-3">Kho</th>
                                <th class="px-4 py-3">Trạng thái</th>
                                <th class="px-4 py-3 text-right">Hành động</th>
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
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium">
                                    <div>{{ $attrText ?: 'Mặc định' }}</div>
                                    <div class="text-[11px] text-gray-400">#{{ $variant->id }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <input class="w-28 text-xs rounded border-gray-200 bg-gray-50" type="text" value="{{ $variant->sku }}" disabled />
                                </td>
                                <td class="px-4 py-3">
                                    <input class="w-32 text-xs rounded border-gray-200 bg-gray-50" type="text" value="{{ number_format($variant->price ?? 0, 0, ',', '.') }}" disabled />
                                </td>
                                <td class="px-4 py-3">
                                    <input class="w-20 text-xs rounded border-gray-200 bg-gray-50" type="text" value="{{ $variant->stock ?? 0 }}" disabled />
                                </td>
                                <td class="px-4 py-3">
                                    <label class="relative inline-flex items-center cursor-not-allowed">
                                        <input class="sr-only" type="checkbox" {{ $variant->is_active ? 'checked' : '' }} disabled />
                                        <div class="w-8 h-4 bg-gray-200 rounded-full {{ $variant->is_active ? 'bg-primary' : 'bg-gray-200' }}">
                                            <div class="h-3 w-3 bg-white rounded-full translate-x-[2px] translate-y-[2px] {{ $variant->is_active ? 'translate-x-[18px]' : '' }}"></div>
                                        </div>
                                    </label>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a class="px-2.5 py-1.5 text-xs font-semibold text-amber-600 bg-amber-50 rounded-lg hover:bg-amber-100" href="{{ route('products.variants.edit', [$product, $variant]) }}">Sửa</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="px-4 py-6 text-center text-sm text-gray-500" colspan="6">Chưa có biến thể. Hãy thêm biến thể cho sản phẩm.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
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
                        <input type="hidden" name="is_new" value="0" form="product-update-form" />
                        <input type="hidden" name="is_featured" value="0" form="product-update-form" />
                        <input type="hidden" name="is_bestseller" value="0" form="product-update-form" />
                        <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-100 bg-gray-50 cursor-pointer">
                            <input class="rounded text-primary focus:ring-primary size-5" name="is_new" type="checkbox" value="1" form="product-update-form" {{ old('is_new', $product->is_new) ? 'checked' : '' }} />
                            <div>
                                <p class="text-sm font-bold">Sản phẩm mới</p>
                                <p class="text-[10px] text-gray-500">Hiển thị badge "New" trên thumbnail</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-100 hover:bg-gray-50 cursor-pointer transition-colors">
                            <input class="rounded text-primary focus:ring-primary size-5" name="is_featured" type="checkbox" value="1" form="product-update-form" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} />
                            <div>
                                <p class="text-sm font-bold">Sản phẩm nổi bật</p>
                                <p class="text-[10px] text-gray-500">Ưu tiên xuất hiện tại trang chủ</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-100 hover:bg-gray-50 cursor-pointer transition-colors">
                            <input class="rounded text-primary focus:ring-primary size-5" name="is_bestseller" type="checkbox" value="1" form="product-update-form" {{ old('is_bestseller', $product->is_bestseller) ? 'checked' : '' }} />
                            <div>
                                <p class="text-sm font-bold">Sản phẩm bán chạy</p>
                                <p class="text-[10px] text-gray-500">Hệ thống tự động đề xuất</p>
                            </div>
                        </label>
                    </div>
                </div>
            </section>

            <div class="bg-primary/10 rounded-xl p-6 border border-primary/20">
                <h4 class="text-sm font-bold mb-4">Thống kê tháng này</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white p-3 rounded-lg">
                        <p class="text-[10px] text-gray-500 uppercase">Đã bán</p>
                        <p class="text-lg font-bold">{{ number_format($soldThisMonth ?? 0) }}</p>
                    </div>
                    <div class="bg-white p-3 rounded-lg">
                        <p class="text-[10px] text-gray-500 uppercase">Số đơn</p>
                        <p class="text-lg font-bold">{{ number_format($orderCountThisMonth ?? 0) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const fileInput = document.getElementById('media-file');
        const filename = document.getElementById('media-filename');
        const preview = document.getElementById('media-preview');
        const placeholder = document.getElementById('media-placeholder');
        const deleteToken = document.getElementById('media-delete-csrf');
        const totalEl = document.getElementById('media-total');

        if (!fileInput || !filename || !preview || !placeholder) {
            return;
        }

        fileInput.addEventListener('change', () => {
            const file = fileInput.files && fileInput.files[0];
            if (!file) {
                filename.textContent = 'Chưa chọn file.';
                preview.classList.add('hidden');
                preview.removeAttribute('src');
                placeholder.classList.remove('hidden');
                return;
            }

            filename.textContent = file.name;
            placeholder.classList.add('hidden');
            preview.classList.remove('hidden');

            const url = URL.createObjectURL(file);
            preview.src = url;
        });

        document.querySelectorAll('[data-media-delete-url]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                if (!deleteToken) {
                    return;
                }

                const ok = window.confirm('Xóa ảnh này?');
                if (!ok) {
                    return;
                }

                try {
                    const response = await fetch(btn.dataset.mediaDeleteUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': deleteToken.value,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            _method: 'DELETE'
                        }),
                    });

                    if (!response.ok) {
                        throw new Error('Delete failed');
                    }

                    const card = btn.closest('[data-media-card]');
                    if (card) {
                        card.remove();
                    }

                    if (totalEl) {
                        const match = totalEl.textContent.match(/\d+/);
                        if (match) {
                            const next = Math.max(0, parseInt(match[0], 10) - 1);
                            totalEl.textContent = `Tổng: ${next}`;
                        }
                    }
                } catch (error) {
                    window.alert('Xóa ảnh thất bại.');
                }
            });
        });

        document.querySelectorAll('[data-media-primary-url]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                if (!deleteToken) {
                    return;
                }

                try {
                    const response = await fetch(btn.dataset.mediaPrimaryUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': deleteToken.value,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({}),
                    });

                    if (!response.ok) {
                        throw new Error('Set primary failed');
                    }

                    document.querySelectorAll('[data-media-card]').forEach((card) => {
                        const badge = card.querySelector('[data-media-badge]');
                        if (!badge) {
                            return;
                        }
                        if (card.contains(btn)) {
                            badge.textContent = 'Ảnh chính';
                            badge.classList.remove('bg-white/90');
                            badge.classList.add('bg-primary', 'text-[#181611]');
                        } else {
                            badge.textContent = 'Ảnh phụ';
                            badge.classList.remove('bg-primary');
                            badge.classList.add('bg-white/90', 'text-[#181611]');
                        }
                    });
                } catch (error) {
                    window.alert('Đặt ảnh chính thất bại.');
                }
            });
        });
    });
</script>
@endpush