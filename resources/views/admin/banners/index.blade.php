@extends('admin.layout')

@section('title', 'Quản lý banner')
@section('subtitle', 'Danh sách banner trang chủ')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-4 mb-6">
    <div class="flex flex-col gap-1">
        <h2 class="text-[#181611] text-3xl font-black tracking-tight">Quản lý Banner</h2>
        <p class="text-[#8a8060] text-sm">Sắp xếp hình ảnh hero, CTA và băng chuyền nổi bật trên trang của bạn.</p>
    </div>
    <div class="flex gap-3">
        <a class="flex items-center bg-primary text-[#181611] px-4 py-2 rounded-lg text-sm font-bold hover:opacity-90 shadow-sm" href="{{ route('banners.create') }}">
            <span class="material-symbols-outlined mr-1">add</span>
            Thêm Banner mới
        </a>
    </div>
</div>

@php
$pageActive = $banners->where('active', true)->count();
$pageInactive = $banners->count() - $pageActive;
@endphp

<div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-8">
    <div class="bg-white border border-[#e6e3db] rounded-xl p-4 shadow-[0_6px_16px_rgba(24,22,17,0.04)]">
        <p class="text-xs font-semibold text-[#8a8060] uppercase">Tổng banner</p>
        <div class="flex items-end justify-between mt-2">
            <span class="text-2xl font-black text-[#181611]">{{ $banners->total() }}</span>
            <span class="text-xs px-2 py-1 rounded-full bg-[#fcfbf9] border border-[#e6e3db] text-[#5e5a4d]">Tất cả trang</span>
        </div>
    </div>
    <div class="bg-white border border-[#e6e3db] rounded-xl p-4 shadow-[0_6px_16px_rgba(24,22,17,0.04)]">
        <p class="text-xs font-semibold text-[#8a8060] uppercase">Đang hiển thị (trang này)</p>
        <div class="flex items-end justify-between mt-2">
            <span class="text-2xl font-black text-[#181611]">{{ $pageActive }}</span>
            <span class="inline-flex items-center gap-1 text-xs px-2 py-1 rounded-full bg-green-50 text-green-700 border border-green-100">
                <span class="material-symbols-outlined text-base">visibility</span>
                Live
            </span>
        </div>
    </div>
    <div class="bg-white border border-[#e6e3db] rounded-xl p-4 shadow-[0_6px_16px_rgba(24,22,17,0.04)]">
        <p class="text-xs font-semibold text-[#8a8060] uppercase">Đang tạm tắt (trang này)</p>
        <div class="flex items-end justify-between mt-2">
            <span class="text-2xl font-black text-[#181611]">{{ $pageInactive }}</span>
            <span class="inline-flex items-center gap-1 text-xs px-2 py-1 rounded-full bg-zinc-50 text-[#5e5a4d] border border-[#e6e3db]">
                <span class="material-symbols-outlined text-base">pause</span>
                Pause
            </span>
        </div>
    </div>
</div>

@php
$positionLabels = [
'home' => 'Trang chủ',
'category' => 'Danh mục',
'product' => 'Sản phẩm',
];
@endphp

<section class="mb-10 bg-white rounded-2xl border border-[#e6e3db] shadow-[0_12px_32px_rgba(24,22,17,0.05)] overflow-hidden">
    <div class="p-6 border-b border-[#e6e3db] flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-lg font-bold">
            <span class="material-symbols-outlined text-primary">view_carousel</span>
            Danh sách Banner
        </div>
        <span class="text-xs font-bold px-3 py-1 rounded-full bg-[#f8f8f5] border border-[#e6e3db]">{{ $banners->total() }} mục</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 p-6">
        @forelse($banners as $banner)
        @php
        $img = $banner->image_url ?: 'https://via.placeholder.com/640x280?text=Banner';
        $statusClass = $banner->active ? 'bg-green-100 text-green-800 border-green-200' : 'bg-zinc-100 text-zinc-700 border-[#e6e3db]';
        $statusText = $banner->active ? 'Đang hiển thị' : 'Đã tắt';
        @endphp
        <article class="group relative border border-[#e6e3db] rounded-2xl bg-[#fdfdfb] hover:bg-white hover:border-primary/40 transition-all duration-200 shadow-[0_8px_20px_rgba(24,22,17,0.03)]">
            <div class="flex flex-col md:flex-row gap-4 p-4">
                <div class="relative w-full md:w-56">
                    <div class="overflow-hidden rounded-xl aspect-[16/7] bg-[#f6f6f3] border border-[#e6e3db]">
                        <img src="{{ $img }}" alt="Banner {{ $banner->title }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                    </div>
                    <span class="absolute top-2 left-2 text-[11px] px-2 py-1 rounded-full bg-[#181611] text-white/90 font-semibold">#{{ $banner->id }}</span>
                    <span class="absolute bottom-2 left-2 text-[11px] px-2 py-1 rounded-full bg-white/90 border border-[#e6e3db] text-[#5e5a4d]">{{ $positionLabels[$banner->position] ?? 'Khác' }}</span>
                </div>
                <div class="flex-1 flex flex-col gap-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="space-y-1.5">
                            <p class="text-xs font-semibold text-[#8a8060] uppercase">Tiêu đề</p>
                            <h4 class="text-lg font-bold text-[#181611] leading-tight">{{ $banner->title }}</h4>
                            <div class="flex items-center gap-2 text-sm text-[#5e5a4d]">
                                <span class="material-symbols-outlined text-base">link</span>
                                @if($banner->link)
                                <a class="text-blue-700 hover:underline truncate max-w-[320px]" href="{{ $banner->link }}" target="_blank" rel="noreferrer">{{ $banner->link }}</a>
                                @else
                                <span class="text-[#8a8060]">Không có liên kết</span>
                                @endif
                            </div>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border {{ $statusClass }}">{{ $statusText }}</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 text-xs text-[#5e5a4d]">
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-[#fcfbf9] border border-[#e6e3db]">
                            <span class="material-symbols-outlined text-base">push_pin</span>
                            Vị trí: {{ $positionLabels[$banner->position] ?? 'Khác' }}
                        </span>
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-[#fcfbf9] border border-[#e6e3db]">
                            <span class="material-symbols-outlined text-base">schedule</span>
                            Cập nhật {{ $banner->updated_at ? $banner->updated_at->diffForHumans() : '—' }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-3 mt-auto">
                        <div class="flex gap-2">
                            <a class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-[#e6e3db] text-[#181611] font-semibold hover:border-primary hover:text-primary transition" href="{{ route('banners.edit', $banner) }}">
                                <span class="material-symbols-outlined text-base">edit</span>
                                Chỉnh sửa
                            </a>
                            <form method="POST" action="{{ route('banners.destroy', $banner) }}" onsubmit="return confirm('Xóa banner này?')">
                                @csrf
                                @method('DELETE')
                                <button class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-[#e6e3db] text-red-700 font-semibold hover:border-red-300 hover:bg-red-50 transition" type="submit">
                                    <span class="material-symbols-outlined text-base">delete</span>
                                    Xóa
                                </button>
                            </form>
                        </div>
                        <span class="text-xs text-[#8a8060]">Hiển thị {{ $statusText }}</span>
                    </div>
                </div>
            </div>
        </article>
        @empty
        <div class="col-span-full border border-dashed border-[#e6e3db] rounded-2xl p-10 text-center bg-[#fcfbf9]">
            <div class="mx-auto w-14 h-14 rounded-full bg-white border border-[#e6e3db] flex items-center justify-center mb-3">
                <span class="material-symbols-outlined text-primary">photo_size_select_large</span>
            </div>
            <p class="text-[#181611] font-bold text-lg">Chưa có banner</p>
            <p class="text-[#8a8060] text-sm mt-1">Tạo banner đầu tiên để bắt đầu thu hút khách hàng.</p>
            <a class="inline-flex items-center justify-center gap-2 mt-4 px-4 py-2 rounded-lg bg-primary text-[#181611] font-semibold hover:opacity-90" href="{{ route('banners.create') }}">
                <span class="material-symbols-outlined text-base">add_circle</span>
                Thêm Banner mới
            </a>
        </div>
        @endforelse
    </div>

    @if($banners->hasPages())
    <div class="px-6 py-4 border-t border-[#f5f3f0] bg-[#f8f8f5] flex flex-wrap justify-between items-center gap-3 text-sm text-[#8a8060]">
        <span>Hiển thị {{ $banners->firstItem() }}–{{ $banners->lastItem() }} / {{ $banners->total() }}</span>
        <div class="text-sm">{{ $banners->links() }}</div>
    </div>
    @endif
</section>
@endsection
