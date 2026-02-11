ngrok http http://127.0.0.1:8000ngrok http http://127.0.0.1:8000@extends('admin.layout')

@section('title', 'Đổi/trả hàng')

@section('content')
<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #e2e2e2;
        border-radius: 10px;
    }
</style>

<div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
    <main class="flex flex-1 flex-col px-4 md:px-10 lg:px-20 py-8 gap-8 max-w-[1440px] mx-auto w-full">
        @php
        $focusRequest = $requests->first();
        $focusImages = collect();
        if ($focusRequest) {
        $focusImages = collect($focusRequest->items ?? [])
        ->map(function ($item) {
        $product = $item->orderItem->product ?? null;
        if (! $product) {
        return null;
        }
        $media = $product->media->firstWhere('is_primary', true) ?? $product->media->first();
        return $media ? asset('storage/' . $media->path) : null;
        })
        ->filter()
        ->unique()
        ->values();
        }
        @endphp
        <div class="flex flex-wrap justify-between items-end gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="text-[#181611] text-3xl font-black tracking-tight">Quản lý Đổi/Trả hàng</h1>
                <p class="text-[#8a8060] text-sm">Xử lý yêu cầu hoàn tiền và đổi trả sản phẩm từ khách hàng chuyên nghiệp.</p>
            </div>
            <div class="flex gap-3">
                <button class="flex items-center gap-2 rounded-lg h-10 px-4 bg-white border border-[#e6e3db] text-[#181611] text-sm font-bold transition-all hover:bg-gray-50 shadow-sm">
                    <span class="material-symbols-outlined text-lg">download</span>
                    <span>Xuất báo cáo</span>
                </button>
                <button class="flex items-center gap-2 rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold transition-all hover:brightness-105 shadow-md shadow-primary/20">
                    <span class="material-symbols-outlined text-lg">add</span>
                    <span>Tạo yêu cầu mới</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="flex flex-col gap-2 rounded-xl p-6 bg-white border border-[#e6e3db] shadow-sm">
                <div class="flex justify-between items-start">
                    <p class="text-[#8a8060] text-xs font-bold uppercase tracking-wider">Yêu cầu mới (24h)</p>
                    <div class="size-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-xl">new_releases</span>
                    </div>
                </div>
                <p class="text-[#181611] text-3xl font-extrabold">{{ $newCount }}</p>
                <div class="flex items-center gap-1 text-green-600 text-xs font-bold">
                    <span class="material-symbols-outlined text-sm">trending_up</span>
                    <span>24 giờ gần nhất</span>
                </div>
            </div>
            <div class="flex flex-col gap-2 rounded-xl p-6 bg-white border border-[#e6e3db] shadow-sm">
                <div class="flex justify-between items-start">
                    <p class="text-[#8a8060] text-xs font-bold uppercase tracking-wider">Tỉ lệ hàng lỗi/tháng</p>
                    <div class="size-8 rounded-lg bg-red-100 flex items-center justify-center text-red-600">
                        <span class="material-symbols-outlined text-xl">report</span>
                    </div>
                </div>
                <p class="text-[#181611] text-3xl font-extrabold">{{ number_format($defectRate, 1) }}%</p>
                <div class="flex items-center gap-1 text-red-600 text-xs font-bold">
                    <span class="material-symbols-outlined text-sm">trending_down</span>
                    <span>So với tổng đơn tháng</span>
                </div>
            </div>
            <div class="flex flex-col gap-2 rounded-xl p-6 bg-white border border-[#e6e3db] shadow-sm">
                <div class="flex justify-between items-start">
                    <p class="text-[#8a8060] text-xs font-bold uppercase tracking-wider">Đang kiểm định</p>
                    <div class="size-8 rounded-lg bg-blue-100 flex items-center justify-center text-blue-600">
                        <span class="material-symbols-outlined text-xl">biotech</span>
                    </div>
                </div>
                <p class="text-[#181611] text-3xl font-extrabold">{{ $approvedCount }}</p>
                <p class="text-[#8a8060] text-xs">Đã tiếp nhận xử lý</p>
            </div>
            <div class="flex flex-col gap-2 rounded-xl p-6 bg-white border border-[#e6e3db] shadow-sm">
                <div class="flex justify-between items-start">
                    <p class="text-[#8a8060] text-xs font-bold uppercase tracking-wider">Tổng hoàn tiền</p>
                    <div class="size-8 rounded-lg bg-green-100 flex items-center justify-center text-green-600">
                        <span class="material-symbols-outlined text-xl">payments</span>
                    </div>
                </div>
                <p class="text-[#181611] text-2xl font-extrabold">{{ number_format($refundTotal, 0, ',', '.') }}đ</p>
                <p class="text-[#8a8060] text-xs">Tháng này qua Ví Bee Pay</p>
            </div>
        </div>

        <div class="flex flex-col gap-4 bg-white rounded-xl border border-[#e6e3db] overflow-hidden shadow-sm">
            <div class="border-b border-[#e6e3db] px-4 overflow-x-auto custom-scrollbar flex items-center justify-between">
                <div class="flex gap-4">
                    <a class="flex items-center justify-center border-b-2 {{ $activeStatus ? 'border-transparent text-[#8a8060] hover:text-[#181611]' : 'border-primary text-primary' }} px-4 py-4 text-sm font-bold transition-all" href="/admin/return-requests">
                        Tất cả <span class="ml-2 bg-primary/10 px-2 rounded-full text-[10px]">{{ $totalRequests }}</span>
                    </a>
                    <a class="flex items-center justify-center border-b-2 {{ $activeStatus === 'requested' ? 'border-primary text-primary' : 'border-transparent text-[#8a8060] hover:text-[#181611]' }} px-4 py-4 text-sm font-bold transition-all" href="/admin/return-requests?status=requested">
                        Chờ xác nhận <span class="ml-2 bg-blue-100 text-blue-600 px-2 rounded-full text-[10px]">{{ $requestedCount }}</span>
                    </a>
                    <a class="flex items-center justify-center border-b-2 {{ $activeStatus === 'approved' ? 'border-primary text-primary' : 'border-transparent text-[#8a8060] hover:text-[#181611]' }} px-4 py-4 text-sm font-bold transition-all" href="/admin/return-requests?status=approved">
                        Đã tiếp nhận <span class="ml-2 bg-yellow-100 text-yellow-600 px-2 rounded-full text-[10px]">{{ $approvedCount }}</span>
                    </a>
                    <a class="flex items-center justify-center border-b-2 {{ $activeStatus === 'refunded' ? 'border-primary text-primary' : 'border-transparent text-[#8a8060] hover:text-[#181611]' }} px-4 py-4 text-sm font-bold transition-all" href="/admin/return-requests?status=refunded">
                        Hoàn thành <span class="ml-2 bg-green-100 text-green-600 px-2 rounded-full text-[10px]">{{ $refundedCount }}</span>
                    </a>
                    <a class="flex items-center justify-center border-b-2 {{ $activeStatus === 'rejected' ? 'border-primary text-primary' : 'border-transparent text-[#8a8060] hover:text-[#181611]' }} px-4 py-4 text-sm font-bold transition-all" href="/admin/return-requests?status=rejected">
                        Từ chối <span class="ml-2 bg-red-100 text-red-600 px-2 rounded-full text-[10px]">{{ $rejectedCount }}</span>
                    </a>
                </div>
                <div class="hidden sm:flex items-center gap-2">
                    <span class="material-symbols-outlined text-gray-400">filter_alt</span>
                    <span class="text-xs font-bold text-gray-500">Lọc nâng cao</span>
                </div>
            </div>

            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse min-w-[1000px]">
                    <thead>
                        <tr class="bg-[#fafafa]">
                            <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase tracking-wider">Mã yêu cầu / Đơn hàng</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase tracking-wider">Khách hàng</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase tracking-wider">Sản phẩm</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase tracking-wider">Lý do</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase tracking-wider">Ngày gửi</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase tracking-wider">Trạng thái</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase tracking-wider text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e6e3db]">
                        @forelse($requests as $req)
                        @php
                        $firstItem = $req->items->first();
                        $product = $firstItem?->orderItem?->product;
                        $media = $product?->media?->firstWhere('is_primary', true) ?? $product?->media?->first();
                        $imageUrl = $media ? asset('storage/' . $media->path) : null;
                        $statusClasses = [
                        'requested' => 'bg-blue-50 text-blue-600',
                        'approved' => 'bg-yellow-50 text-yellow-600',
                        'refunded' => 'bg-green-50 text-green-600',
                        'rejected' => 'bg-red-50 text-red-600',
                        ];
                        $statusClass = $statusClasses[$req->status] ?? 'bg-gray-100 text-gray-600';
                        @endphp
                        <tr class="hover:bg-[#fcfbf9] transition-colors">
                            <td class="px-6 py-4">
                                <p class="text-[#181611] text-sm font-bold">RT-{{ str_pad((string) $req->id, 4, '0', STR_PAD_LEFT) }}</p>
                                <p class="text-[#8a8060] text-xs">#OR-{{ $req->order_id }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-[#181611] text-sm font-semibold">{{ $req->user->name ?? '-' }}</p>
                                <p class="text-[#8a8060] text-xs">{{ $req->user->email ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="size-10 rounded-lg bg-cover bg-center border border-[#e6e3db] bg-[#f5f3f0]" data-alt="{{ $product?->name ?? 'Sản phẩm' }}" style="{{ $imageUrl ? "background-image: url('" . $imageUrl . "');" : '' }}"></div>
                                    <div>
                                        <p class="text-[#181611] text-sm font-semibold truncate max-w-[150px]">{{ $product?->name ?? 'N/A' }}</p>
                                        <p class="text-[#8a8060] text-xs">{{ $req->items->count() }} sản phẩm</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-block max-w-[180px] truncate text-[#8a8060] text-sm">{{ $req->reason }}</span>
                            </td>
                            <td class="px-6 py-4 text-[#181611] text-sm">{{ $req->created_at->format('d/m/Y') }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold {{ $statusClass }}">
                                    {{ $req->status_label }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a class="text-primary hover:underline text-sm font-bold" href="/admin/return-requests/{{ $req->id }}">Chi tiết</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-[#8a8060]">Chưa có yêu cầu đổi/trả.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex items-center justify-between px-6 py-4 border-t border-[#e6e3db]">
                <p class="text-xs text-[#8a8060]">Hiển thị {{ $requests->count() }} trên {{ $requests->total() }} yêu cầu</p>
                <div class="text-sm">
                    {{ $requests->links() }}
                </div>
            </div>
        </div>

    </main>

    <footer class="bg-white border-t border-[#e6e3db] mt-auto py-6 px-10">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 max-w-[1440px] mx-auto w-full">
            <div class="flex items-center gap-2">
                <div class="bg-primary size-6 rounded flex items-center justify-center">
                    <span class="material-symbols-outlined text-white text-xs font-bold">smartphone</span>
                </div>
                <span class="text-sm font-bold text-[#181611]">Bee Phone Admin v2.1.0</span>
            </div>
            <div class="flex gap-6">
                <a class="text-xs text-[#8a8060] hover:text-primary" href="#">Hướng dẫn xử lý</a>
                <a class="text-xs text-[#8a8060] hover:text-primary" href="#">Chính sách bảo hành</a>
                <a class="text-xs text-[#8a8060] hover:text-primary" href="#">Liên hệ kỹ thuật</a>
            </div>
            <p class="text-xs text-[#8a8060]">© 2023 Bee Phone. Tất cả quyền được bảo lưu.</p>
        </div>
    </footer>
</div>

@endsection
