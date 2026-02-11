@extends('admin.layout')

@section('title', 'Quản lý khuyến mãi')
@section('subtitle', 'Danh sách mã giảm giá và khuyến mãi')

@section('content')
@php
$promotionsCollection = collect($promotions->items());
$activeCount = $promotionsCollection->where('is_active', true)->count();
$usageCount = $promotionsCollection->sum('used_count');
$estimatedSavings = $promotionsCollection->sum(function ($promotion) {
if ($promotion->discount_type === 'percentage') {
return 0;
}
return (float) $promotion->discount_value * (int) ($promotion->used_count ?? 0);
});
$topPromotions = $promotionsCollection->sortByDesc('used_count')->take(5);
@endphp

<div class="flex flex-wrap justify-between items-end gap-4">
    <div class="flex flex-col gap-1">
        <h2 class="text-[#181611] text-3xl font-black tracking-tight">Quản lý khuyến mãi</h2>
        <p class="text-[#8a8060] text-sm font-normal">Theo dõi và cấu hình các chương trình ưu đãi của Bee Phone.</p>
    </div>
    <a href="/admin/promotions/create" class="flex items-center gap-2 rounded-lg h-11 px-6 bg-primary text-[#181611] text-sm font-bold shadow-sm hover:scale-[1.02] active:scale-95 transition-all">
        <span class="material-symbols-outlined">add_circle</span>
        <span>Tạo mã mới</span>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="flex flex-col gap-2 rounded-xl p-6 bg-white border border-[#e6e3db]">
            <p class="text-[#8a8060] text-sm font-medium">Tổng mã đang chạy</p>
            <p class="text-[#181611] text-3xl font-bold">{{ $activeCount }}</p>
            <div class="flex items-center gap-1 text-[#078812] text-xs font-bold bg-[#078812]/10 px-2 py-0.5 rounded w-fit">
                <span class="material-symbols-outlined text-sm">trending_up</span>
                <span>+5%</span>
            </div>
        </div>
        <div class="flex flex-col gap-2 rounded-xl p-6 bg-white border border-[#e6e3db]">
            <p class="text-[#8a8060] text-sm font-medium">Lượt sử dụng (30 ngày)</p>
            <p class="text-[#181611] text-3xl font-bold">{{ number_format($usageCount) }}</p>
            <div class="flex items-center gap-1 text-[#078812] text-xs font-bold bg-[#078812]/10 px-2 py-0.5 rounded w-fit">
                <span class="material-symbols-outlined text-sm">trending_up</span>
                <span>+12%</span>
            </div>
        </div>
        <div class="flex flex-col gap-2 rounded-xl p-6 bg-white border border-[#e6e3db]">
            <p class="text-[#8a8060] text-sm font-medium">Tiết kiệm cho khách</p>
            <p class="text-[#181611] text-3xl font-bold">{{ number_format($estimatedSavings / 1000000, 1) }}M</p>
            <div class="flex items-center gap-1 text-[#e71408] text-xs font-bold bg-[#e71408]/10 px-2 py-0.5 rounded w-fit">
                <span class="material-symbols-outlined text-sm">trending_down</span>
                <span>-2%</span>
            </div>
        </div>
    </div>
    <div class="flex flex-col gap-4 rounded-xl p-6 bg-white border border-[#e6e3db]">
        <div class="flex justify-between items-start">
            <p class="text-[#181611] text-sm font-bold">Lượt dùng theo ngày</p>
            <p class="text-[#8a8060] text-xs">7 ngày qua</p>
        </div>
        <div class="flex items-end justify-between h-32 gap-2 px-1">
            <div class="bg-primary/20 hover:bg-primary transition-colors w-full rounded-t" style="height: 40%;" title="Thứ 2"></div>
            <div class="bg-primary/20 hover:bg-primary transition-colors w-full rounded-t" style="height: 60%;" title="Thứ 3"></div>
            <div class="bg-primary/20 hover:bg-primary transition-colors w-full rounded-t" style="height: 30%;" title="Thứ 4"></div>
            <div class="bg-primary/20 hover:bg-primary transition-colors w-full rounded-t" style="height: 95%;" title="Thứ 5"></div>
            <div class="bg-primary/20 hover:bg-primary transition-colors w-full rounded-t" style="height: 20%;" title="Thứ 6"></div>
            <div class="bg-primary/20 hover:bg-primary transition-colors w-full rounded-t" style="height: 70%;" title="Thứ 7"></div>
            <div class="bg-primary/20 hover:bg-primary transition-colors w-full rounded-t" style="height: 85%;" title="Chủ nhật"></div>
        </div>
        <div class="flex justify-between text-[10px] text-[#8a8060] font-bold">
            <span>T2</span><span>T3</span><span>T4</span><span>T5</span><span>T6</span><span>T7</span><span>CN</span>
        </div>
    </div>
</div>

<div class="bg-white border border-[#e6e3db] rounded-xl overflow-hidden flex flex-col">
    <div class="p-6 border-b border-[#e6e3db] flex flex-wrap justify-between items-center gap-4">
        <h3 class="text-lg font-bold text-[#181611]">Danh sách mã giảm giá</h3>
        <div class="flex gap-2">
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#8a8060] text-lg">search</span>
                <input class="pl-10 pr-4 py-2 bg-background-light border-none rounded-lg text-sm w-64 focus:ring-2 focus:ring-primary" placeholder="Tìm mã..." type="text" />
            </div>
            <button class="flex items-center gap-2 px-4 py-2 border border-[#e6e3db] rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors" type="button">
                <span class="material-symbols-outlined text-sm">filter_list</span>
                <span>Bộ lọc</span>
            </button>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-background-light text-[#8a8060] text-xs uppercase tracking-wider font-bold">
                    <th class="px-6 py-4">Mã Code</th>
                    <th class="px-6 py-4">Loại giảm giá</th>
                    <th class="px-6 py-4">Trạng thái</th>
                    <th class="px-6 py-4">Sử dụng / Tổng</th>
                    <th class="px-6 py-4 text-right">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e6e3db]">
                @forelse($promotions as $promotion)
                @php
                $isExpired = $promotion->end_date && $promotion->end_date->isPast();
                $statusLabel = $isExpired ? 'Đã hết hạn' : ($promotion->is_active ? 'Đang chạy' : 'Tạm dừng');
                $statusColor = $isExpired ? 'bg-red-500 text-red-600' : ($promotion->is_active ? 'bg-green-500 text-green-600' : 'bg-yellow-500 text-yellow-600');
                $discountLabel = $promotion->discount_type === 'percentage'
                ? 'Giảm ' . $promotion->discount_value . '%'
                : 'Giảm ' . number_format($promotion->discount_value, 0, ',', '.') . 'đ';
                $usageMax = $promotion->max_uses ?? 0;
                $usagePercent = $usageMax > 0 ? min(100, round(($promotion->used_count / $usageMax) * 100)) : 0;
                @endphp
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="font-bold text-[#181611]">{{ $promotion->code }}</span>
                            <span class="text-xs text-[#8a8060]">Mã khuyến mãi</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 bg-blue-50 text-blue-600 text-xs font-bold rounded">{{ $discountLabel }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="size-2 rounded-full {{ $statusColor }}"></div>
                            <span class="text-sm font-medium {{ $statusColor }}">{{ $statusLabel }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col gap-1.5 w-40">
                            <div class="flex justify-between text-xs font-bold">
                                <span>{{ $promotion->used_count }} / {{ $promotion->max_uses ?? '∞' }}</span>
                                <span>{{ $usagePercent }}%</span>
                            </div>
                            <div class="w-full bg-[#f5f3f0] h-1.5 rounded-full overflow-hidden">
                                <div class="bg-primary h-full" style="width: {{ $usagePercent }}%"></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <a class="p-2 hover:bg-gray-100 rounded-lg text-[#8a8060] hover:text-primary transition-colors" href="/admin/promotions/{{ $promotion->id }}/edit" title="Sửa">
                                <span class="material-symbols-outlined text-lg">edit</span>
                            </a>
                            <form method="POST" action="/admin/promotions/{{ $promotion->id }}" onsubmit="return confirm('Chắc chắn xóa?')">
                                @csrf
                                @method('DELETE')
                                <button class="p-2 hover:bg-red-50 rounded-lg text-[#8a8060] hover:text-red-500 transition-colors" title="Xóa" type="submit">
                                    <span class="material-symbols-outlined text-lg">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-6 text-center text-sm text-[#8a8060]">Chưa có dữ liệu</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-[#e6e3db] flex justify-between items-center bg-gray-50/50">
        @php
        $from = $promotions->firstItem() ?? 0;
        $to = $promotions->lastItem() ?? 0;
        $total = $promotions->total();
        @endphp
        <p class="text-xs text-[#8a8060]">Hiển thị {{ $from }} - {{ $to }} trong tổng số {{ $total }} mã</p>
        <div class="text-sm">{{ $promotions->links() }}</div>
    </div>
</div>

<div class="grid grid-cols-1 gap-8 pb-20">
    <div class="flex flex-col gap-6">
        <div class="bg-white border border-[#e6e3db] rounded-xl p-6">
            <h3 class="text-sm font-bold uppercase tracking-wider text-[#8a8060] mb-4">Top 5 mã hiệu quả</h3>
            <div class="flex flex-col gap-4">
                @forelse($topPromotions as $index => $top)
                @php
                $rank = $index + 1;
                $rankClass = $rank === 1 ? 'bg-primary/20 text-primary' : 'bg-gray-100 text-[#8a8060]';
                $savings = $top->discount_type === 'percentage' ? null : $top->discount_value * ($top->used_count ?? 0);
                @endphp
                <div class="flex items-center gap-3">
                    <span class="size-6 {{ $rankClass }} flex items-center justify-center rounded-full text-xs font-bold">{{ $rank }}</span>
                    <div class="flex-1 flex flex-col">
                        <span class="text-sm font-bold">{{ $top->code }}</span>
                        <span class="text-[10px] text-[#8a8060]">{{ $top->used_count }} lượt sử dụng</span>
                    </div>
                    <span class="text-sm font-bold text-green-600">{{ $savings ? number_format($savings / 1000000, 1) . 'M' : '—' }}</span>
                </div>
                @empty
                <div class="text-sm text-[#8a8060]">Chưa có dữ liệu</div>
                @endforelse
            </div>
        </div>
        <div class="bg-primary/10 border border-primary/20 rounded-xl p-6 flex flex-col gap-3">
            <span class="material-symbols-outlined text-primary">lightbulb</span>
            <h4 class="text-sm font-bold">Mẹo tối ưu!</h4>
            <p class="text-xs text-[#8a8060] leading-relaxed">Các chương trình giảm giá theo <strong>phần trăm (%)</strong> thường có lượt sử dụng cao hơn 25% so với số tiền cố định cho các sản phẩm phụ kiện.</p>
        </div>
    </div>
</div>
@endsection