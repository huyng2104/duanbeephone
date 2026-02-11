@extends('admin.layout')

@section('title', 'Quản lý bài viết')
@section('subtitle', 'Danh sách bài viết và tin tức')

@section('content')
@php
$totalArticles = $articles->total();
@endphp

<div class="flex flex-wrap justify-between items-end gap-3">
    <div class="flex min-w-72 flex-col gap-1">
        <p class="text-[#181611] text-4xl font-black leading-tight tracking-[-0.033em]">Quản lý Bài viết</p>
        <p class="text-[#8a8060] text-base font-normal leading-normal">Quản lý nội dung Blog, Tin tức và Đánh giá công nghệ Bee Phone</p>
    </div>
    <a href="/admin/articles/create" class="flex min-w-[180px] items-center justify-center overflow-hidden rounded-lg h-12 px-6 bg-primary text-[#181611] text-sm font-bold leading-normal tracking-[0.015em] hover:bg-[#e0b020] transition-all shadow-sm">
        <span class="material-symbols-outlined mr-2">add</span>
        <span class="truncate">Thêm bài viết mới</span>
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden border border-[#e6e3db]">
    <div class="flex border-b border-[#e6e3db] px-6 gap-8">
        <a class="flex flex-col items-center justify-center border-b-[3px] border-primary text-[#181611] pb-[13px] pt-4" href="#">
            <p class="text-sm font-bold leading-normal tracking-[0.015em]">Danh sách bài viết</p>
        </a>
        <a class="flex flex-col items-center justify-center border-b-[3px] border-transparent text-[#8a8060] pb-[13px] pt-4 hover:text-primary transition-colors" href="/admin/article-categories">
            <p class="text-sm font-bold leading-normal tracking-[0.015em]">Quản lý danh mục</p>
        </a>
        <a class="flex flex-col items-center justify-center border-b-[3px] border-transparent text-[#8a8060] pb-[13px] pt-4 hover:text-primary transition-colors" href="#">
            <p class="text-sm font-bold leading-normal tracking-[0.015em]">Bình luận</p>
        </a>
    </div>

    <div class="p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-1 min-w-[300px] max-w-md">
                <div class="relative w-full">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#8a8060]">search</span>
                    <input class="w-full pl-10 pr-4 py-2 rounded-lg border border-[#e6e3db] bg-[#f8f8f5] text-[#181611] focus:outline-none focus:ring-2 focus:ring-primary/50" placeholder="Tìm kiếm theo tiêu đề hoặc tác giả..." type="text" />
                </div>
            </div>
            <div class="flex gap-2 items-center">
                <span class="text-sm font-bold text-[#8a8060] mr-2">Bộ lọc:</span>
                <div class="flex gap-2">
                    <button class="flex h-9 items-center justify-center gap-x-2 rounded-lg bg-primary/10 text-primary px-4 border border-primary/20" type="button">
                        <p class="text-xs font-bold leading-normal uppercase">Tất cả</p>
                    </button>
                    <button class="flex h-9 items-center justify-center gap-x-2 rounded-lg bg-[#f5f3f0] text-[#181611] px-4" type="button">
                        <p class="text-xs font-bold leading-normal uppercase">Tin công nghệ</p>
                        <span class="material-symbols-outlined text-sm">expand_more</span>
                    </button>
                    <button class="flex h-9 items-center justify-center gap-x-2 rounded-lg bg-[#f5f3f0] text-[#181611] px-4" type="button">
                        <p class="text-xs font-bold leading-normal uppercase">Cẩm nang</p>
                        <span class="material-symbols-outlined text-sm">expand_more</span>
                    </button>
                    <button class="flex h-9 items-center justify-center gap-x-2 rounded-lg bg-[#f5f3f0] text-[#181611] px-4" type="button">
                        <p class="text-xs font-bold leading-normal uppercase">Đánh giá</p>
                        <span class="material-symbols-outlined text-sm">expand_more</span>
                    </button>
                </div>
                <button class="p-2 text-[#181611] hover:bg-gray-100 rounded-lg" type="button">
                    <span class="material-symbols-outlined">filter_list</span>
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[#8a8060] border-b border-[#e6e3db]">
                        <th class="py-4 px-2 font-bold text-xs uppercase tracking-wider">Bài viết</th>
                        <th class="py-4 px-2 font-bold text-xs uppercase tracking-wider">Danh mục</th>
                        <th class="py-4 px-2 font-bold text-xs uppercase tracking-wider">Tác giả</th>
                        <th class="py-4 px-2 font-bold text-xs uppercase tracking-wider">Ngày đăng</th>
                        <th class="py-4 px-2 font-bold text-xs uppercase tracking-wider text-center">Lượt xem</th>
                        <th class="py-4 px-2 font-bold text-xs uppercase tracking-wider text-center">Hiển thị</th>
                        <th class="py-4 px-2 font-bold text-xs uppercase tracking-wider text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e6e3db]">
                    @forelse($articles as $article)
                    <tr class="hover:bg-primary/5 transition-colors group">
                        <td class="py-4 px-2">
                            <div class="flex items-center gap-3">
                                <div class="w-16 h-12 rounded-lg overflow-hidden shrink-0 border border-[#e6e3db] bg-[#f5f3f0]">
                                    @if($article->image)
                                    <img class="w-full h-full object-cover" src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" />
                                    @endif
                                </div>
                                <div class="max-w-xs">
                                    <p class="text-[#181611] font-bold text-sm line-clamp-2">{{ $article->title }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-2">
                            <span class="px-2 py-1 rounded bg-[#f5f3f0] text-[#181611] text-[11px] font-bold uppercase tracking-wider">{{ $article->category->name ?? 'Chưa phân loại' }}</span>
                        </td>
                        <td class="py-4 px-2 text-sm text-[#181611]">{{ $article->author->name ?? 'N/A' }}</td>
                        <td class="py-4 px-2 text-sm text-[#8a8060]">{{ $article->created_at->format('d/m/Y') }}</td>
                        <td class="py-4 px-2 text-center">
                            <div class="flex items-center justify-center gap-1 text-sm text-[#8a8060]">
                                <span class="material-symbols-outlined text-[16px]">visibility</span>
                                0
                            </div>
                        </td>
                        <td class="py-4 px-2 text-center">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input class="sr-only toggle-checkbox" type="checkbox" {{ $article->is_active ? 'checked' : '' }} disabled />
                                <div class="toggle-label w-10 h-5 bg-gray-300 rounded-full transition-colors relative">
                                    <div class="toggle-dot absolute left-1 top-1 bg-white w-3 h-3 rounded-full transition-transform"></div>
                                </div>
                            </label>
                        </td>
                        <td class="py-4 px-2 text-right">
                            <div class="flex justify-end gap-2">
                                <a class="p-1.5 hover:bg-primary/20 text-primary rounded-md" href="/admin/articles/{{ $article->id }}/edit" title="Chỉnh sửa">
                                    <span class="material-symbols-outlined">edit</span>
                                </a>
                                <form method="POST" action="/admin/articles/{{ $article->id }}" data-ajax-delete data-remove-selector="tr" data-confirm="Chắc chắn xóa?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="p-1.5 hover:bg-red-50 text-red-600 rounded-md" title="Xóa" type="submit">
                                        <span class="material-symbols-outlined">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-6 text-center text-sm text-[#8a8060]">Chưa có dữ liệu</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-between py-4 border-t border-[#e6e3db]">
            @php
            $from = $articles->firstItem() ?? 0;
            $to = $articles->lastItem() ?? 0;
            $total = $articles->total();
            @endphp
            <p class="text-sm text-[#8a8060]">Hiển thị {{ $from }} - {{ $to }} của {{ $total }} bài viết</p>
            <div class="text-sm">{{ $articles->links() }}</div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white p-5 rounded-xl border border-[#e6e3db] shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-full bg-primary/20 flex items-center justify-center text-primary">
            <span class="material-symbols-outlined">article</span>
        </div>
        <div>
            <p class="text-xs font-bold text-[#8a8060] uppercase tracking-wider">Tổng bài viết</p>
            <p class="text-2xl font-black text-[#181611]">{{ number_format($totalArticles) }}</p>
        </div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-[#e6e3db] shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-green-600">
            <span class="material-symbols-outlined">trending_up</span>
        </div>
        <div>
            <p class="text-xs font-bold text-[#8a8060] uppercase tracking-wider">Lượt xem thángนี้</p>
            <p class="text-2xl font-black text-[#181611]">45.2k</p>
        </div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-[#e6e3db] shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
            <span class="material-symbols-outlined">category</span>
        </div>
        <div>
            <p class="text-xs font-bold text-[#8a8060] uppercase tracking-wider">Danh mục hoạt động</p>
            <p class="text-2xl font-black text-[#181611]">12</p>
        </div>
    </div>
</div>
@endsection