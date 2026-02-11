@extends('admin.layout')

@section('title', 'Danh sách Sản phẩm')
@section('subtitle', 'Quản lý kho hàng, thông tin kỹ thuật và chiến dịch khuyến mãi')

@section('content')
<div class="flex flex-wrap justify-between items-end gap-3">
    <div class="flex flex-col gap-1">
        <h1 class="text-zinc-900 text-3xl font-black leading-tight tracking-[-0.033em]">Danh sách Sản phẩm</h1>
        <p class="text-gray-500 text-base font-normal">Quản lý kho hàng, thông tin kỹ thuật và chiến dịch khuyến mãi</p>
    </div>
    <div class="flex gap-3">
        <button class="flex items-center justify-center gap-2 rounded-lg h-11 px-6 bg-white border border-gray-200 text-zinc-900 text-sm font-bold hover:bg-gray-50 transition-colors" type="button">
            <span class="material-symbols-outlined text-lg">download</span>
            <span>Xuất báo cáo</span>
        </button>
        <a href="{{ route('products.create') }}" class="flex items-center justify-center gap-2 rounded-lg h-11 px-6 bg-primary text-zinc-900 text-sm font-bold shadow-sm hover:brightness-105 transition-all">
            <span class="material-symbols-outlined text-lg font-bold">add</span>
            <span>Thêm sản phẩm mới</span>
        </a>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-200 p-4">
    <div class="flex flex-wrap items-center gap-4">
        <div class="flex-1 min-w-[300px]">
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">search</span>
                <input class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-primary focus:border-primary" placeholder="Tìm theo tên sản phẩm, mã SKU hoặc thương hiệu..." type="text" />
            </div>
        </div>
        <div class="flex gap-3 flex-wrap">
            <select class="bg-gray-50 border border-gray-200 rounded-lg text-sm px-4 py-2 focus:ring-primary focus:border-primary pr-10">
                <option>Tất cả Danh mục</option>
            </select>
            <select class="bg-gray-50 border border-gray-200 rounded-lg text-sm px-4 py-2 focus:ring-primary focus:border-primary pr-10">
                <option>Tất cả Thương hiệu</option>
            </select>
            <select class="bg-gray-50 border border-gray-200 rounded-lg text-sm px-4 py-2 focus:ring-primary focus:border-primary pr-10">
                <option>Tất cả Trạng thái</option>
                <option>Đang hiển thị</option>
                <option>Đã ẩn</option>
                <option>Hết hàng</option>
            </select>
            <button class="p-2 bg-gray-50 rounded-lg border border-gray-200 text-gray-600 hover:text-primary" type="button">
                <span class="material-symbols-outlined">filter_list</span>
            </button>
        </div>
    </div>

    <div class="flex gap-2 mt-4 pt-4 border-t border-gray-100 flex-wrap">
        <button class="flex h-8 items-center gap-2 rounded-full bg-primary/20 text-zinc-900 px-4 text-xs font-bold border border-primary/30" type="button">
            Tất cả ({{ $products->total() }})
        </button>
        <button class="flex h-8 items-center gap-2 rounded-full bg-gray-100 text-gray-600 px-4 text-xs font-medium hover:bg-gray-200" type="button">
            Đang hiển thị
        </button>
        <button class="flex h-8 items-center gap-2 rounded-full bg-gray-100 text-gray-600 px-4 text-xs font-medium hover:bg-gray-200" type="button">
            Đã ẩn
        </button>
        <button class="flex h-8 items-center gap-2 rounded-full bg-gray-100 text-gray-600 px-4 text-xs font-medium hover:bg-gray-200" type="button">
            Sắp hết hàng
        </button>
        <button class="flex h-8 items-center gap-2 rounded-full bg-red-50 text-red-600 px-4 text-xs font-medium border border-red-100" type="button">
            Hết hàng
        </button>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider w-20">Ảnh</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Thông tin sản phẩm</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Thương hiệu</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Giá niêm yết</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Tồn kho</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Trạng thái</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Nhãn</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($products as $p)
                @php
                $img = $p->media->firstWhere('is_primary', true) ?? $p->media->first();
                $category = optional($p->categories->first())->name;
                $brand = optional($p->brand)->name;
                @endphp
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="w-14 h-14 rounded-lg bg-gray-100 border border-gray-100 overflow-hidden flex items-center justify-center" data-alt="{{ $p->name }}">
                            @if($img)
                            <img alt="{{ $p->name }}" class="w-full h-full object-cover" src="{{ asset('storage/' . $img->path) }}" />
                            @else
                            <div class="w-full h-full bg-gray-100"></div>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-zinc-900">{{ $p->name }}</span>
                            <span class="text-xs text-gray-500">SKU: {{ $p->sku ?? '—' }}</span>
                            <span class="text-xs text-primary font-medium">
                                {{ $category ?? 'Chưa phân loại' }}{{ $brand ? ' / ' . $brand : '' }}
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm text-gray-700 font-medium">{{ $brand ?? '—' }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-zinc-900">{{ number_format($p->price, 0, ',', '.') }}đ</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col gap-1">
                            @php $stock = $p->stock ?? 0; @endphp
                            <div class="flex items-center gap-2 text-[10px] font-medium uppercase {{ $stock > 0 ? 'text-gray-500' : 'text-red-600' }}">
                                <span class="w-2 h-2 rounded-full {{ $stock > 10 ? 'bg-green-500' : ($stock > 0 ? 'bg-orange-400' : 'bg-red-500') }}"></span>
                                {{ $stock > 0 ? $stock . ' sản phẩm' : 'Hết hàng' }}
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input class="sr-only peer" type="checkbox" data-toggle-url="{{ route('products.toggle_active', $p) }}" {{ $p->is_active ? 'checked' : '' }} />
                                <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-500"></div>
                            </label>
                            <span class="text-xs font-bold {{ $p->is_active ? 'text-emerald-600' : 'text-gray-500' }}" data-status-label>
                                {{ $p->is_active ? 'Hiển thị' : 'Đã ẩn' }}
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap gap-1">
                            @if($p->is_new)
                            <span class="px-2 py-0.5 rounded bg-primary/10 text-primary text-[10px] font-bold uppercase">Mới</span>
                            @endif
                            @if($p->is_featured)
                            <span class="px-2 py-0.5 rounded bg-purple-50 text-purple-600 text-[10px] font-bold uppercase">Nổi bật</span>
                            @endif
                            @if($p->is_bestseller)
                            <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-600 text-[10px] font-bold uppercase">Bán chạy</span>
                            @endif
                            @if(!$p->is_new && !$p->is_featured && !$p->is_bestseller)
                            <span class="px-2 py-0.5 rounded bg-gray-50 text-gray-400 text-[10px] font-bold uppercase">Trống</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('products.show', $p) }}" class="p-1.5 text-gray-400 hover:text-blue-500 hover:bg-blue-50 rounded-lg transition-all" title="Chi tiết">
                                <span class="material-symbols-outlined text-xl">visibility</span>
                            </a>
                            <a href="{{ route('products.variants.index', $p) }}" class="p-1.5 text-gray-400 hover:text-primary hover:bg-primary/10 rounded-lg transition-all" title="Biến thể">
                                <span class="material-symbols-outlined text-xl">view_list</span>
                            </a>
                            <a href="{{ route('products.edit', $p) }}" class="p-1.5 text-gray-400 hover:text-amber-500 hover:bg-amber-50 rounded-lg transition-all" title="Chỉnh sửa">
                                <span class="material-symbols-outlined text-xl">edit</span>
                            </a>
                            <form action="{{ route('products.destroy', $p) }}" method="POST" data-ajax-delete data-remove-selector="tr" data-confirm="Chắc chắn xóa?">
                                @csrf
                                @method('DELETE')
                                <button class="p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all" title="Xóa" type="submit">
                                    <span class="material-symbols-outlined text-xl">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">Chưa có dữ liệu</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="flex items-center justify-between px-6 py-4 bg-white border-t border-gray-200">
        @php
        $from = $products->firstItem() ?? 0;
        $to = $products->lastItem() ?? 0;
        $total = $products->total();
        @endphp
        <div class="text-sm text-gray-500">
            Hiển thị <span class="font-bold text-zinc-900">{{ $from }}-{{ $to }}</span> trên <span class="font-bold text-zinc-900">{{ $total }}</span> sản phẩm
        </div>
        <div class="text-sm">{{ $products->links() }}</div>
    </div>
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('input[data-toggle-url]').forEach((toggle) => {
            toggle.addEventListener('change', async () => {
                const url = toggle.dataset.toggleUrl;
                const label = toggle.closest('td')?.querySelector('[data-status-label]');
                const original = !toggle.checked;
                const nextValue = toggle.checked ? 1 : 0;

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            is_active: nextValue
                        }),
                    });

                    if (!response.ok) {
                        throw new Error('Toggle failed');
                    }

                    if (label) {
                        if (nextValue === 1) {
                            label.textContent = 'Hiển thị';
                            label.classList.remove('text-gray-500');
                            label.classList.add('text-emerald-600');
                        } else {
                            label.textContent = 'Đã ẩn';
                            label.classList.remove('text-emerald-600');
                            label.classList.add('text-gray-500');
                        }
                    }
                } catch (error) {
                    toggle.checked = original;
                    window.alert('Không cập nhật được trạng thái.');
                }
            });
        });
    });
</script>
@endpush

@endsection