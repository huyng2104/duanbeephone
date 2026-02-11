@extends('admin.layout')

@section('title', 'Tổng quan')
@section('subtitle', 'Bảng điều khiển quản trị Bee Phone')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="bg-white p-6 rounded-xl border border-[#e6e3db] shadow-sm">
        <div class="flex justify-between items-start mb-4">
            <p class="text-[#8a8060] text-sm font-medium">Tổng doanh thu</p>
            <span class="material-symbols-outlined text-primary">payments</span>
        </div>
        <h3 class="text-2xl font-bold text-[#181611] mb-1">{{ number_format($revenueMonth ?? 0, 0, ',', '.') }} ₫</h3>
        <div class="flex items-center gap-2">
            @if($revenueChange !== null)
            <span class="text-xs font-bold flex items-center px-2 py-0.5 rounded {{ $revenueChange >= 0 ? 'text-[#078812] bg-green-50' : 'text-[#e71408] bg-red-50' }}">
                {{ $revenueChange >= 0 ? '+' : '' }}{{ number_format($revenueChange, 1, ',', '.') }}%
            </span>
            <span class="text-[#8a8060] text-[11px]">so với tháng trước</span>
            @else
            <span class="text-[#8a8060] text-[11px]">Chưa có dữ liệu so sánh</span>
            @endif
        </div>
    </div>
    <div class="bg-white p-6 rounded-xl border border-[#e6e3db] shadow-sm">
        <div class="flex justify-between items-start mb-4">
            <p class="text-[#8a8060] text-sm font-medium">Tổng đơn hàng mới</p>
            <span class="material-symbols-outlined text-primary">shopping_basket</span>
        </div>
        <h3 class="text-2xl font-bold text-[#181611] mb-1">{{ $ordersToday ?? 0 }}</h3>
        <div class="flex items-center gap-2">
            @if($ordersChange !== null)
            <span class="text-xs font-bold flex items-center px-2 py-0.5 rounded {{ $ordersChange >= 0 ? 'text-[#078812] bg-green-50' : 'text-[#e71408] bg-red-50' }}">
                {{ $ordersChange >= 0 ? '+' : '' }}{{ number_format($ordersChange, 1, ',', '.') }}%
            </span>
            <span class="text-[#8a8060] text-[11px]">từ hôm qua</span>
            @else
            <span class="text-[#8a8060] text-[11px]">Chưa có dữ liệu so sánh</span>
            @endif
        </div>
    </div>
    <div class="bg-white p-6 rounded-xl border border-[#e6e3db] shadow-sm">
        <div class="flex justify-between items-start mb-4">
            <p class="text-[#8a8060] text-sm font-medium">Khách hàng mới</p>
            <span class="material-symbols-outlined text-primary">person_add</span>
        </div>
        <h3 class="text-2xl font-bold text-[#181611] mb-1">{{ $newCustomersWeek ?? 0 }}</h3>
        <div class="flex items-center gap-2">
            @if($customersChange !== null)
            <span class="text-xs font-bold flex items-center px-2 py-0.5 rounded {{ $customersChange >= 0 ? 'text-[#078812] bg-green-50' : 'text-[#e71408] bg-red-50' }}">
                {{ $customersChange >= 0 ? '+' : '' }}{{ number_format($customersChange, 1, ',', '.') }}%
            </span>
            <span class="text-[#8a8060] text-[11px]">trong tuần này</span>
            @else
            <span class="text-[#8a8060] text-[11px]">Chưa có dữ liệu so sánh</span>
            @endif
        </div>
    </div>
    <div class="bg-white p-6 rounded-xl border border-[#e6e3db] shadow-sm">
        <div class="flex justify-between items-start mb-4">
            <p class="text-[#8a8060] text-sm font-medium">Sản phẩm sắp hết</p>
            <span class="material-symbols-outlined text-red-500">warning</span>
        </div>
        <h3 class="text-2xl font-bold text-[#181611] mb-1">{{ $lowStockCount ?? 0 }}</h3>
        <div class="flex items-center gap-2">
            <span class="text-[#e71408] text-xs font-bold flex items-center bg-red-50 px-2 py-0.5 rounded">Cần nhập thêm</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-[#e6e3db] shadow-sm">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-lg font-bold text-[#181611]">Biểu đồ doanh thu</h2>
                <p class="text-sm text-[#8a8060]">Thống kê biến động trong 30 ngày qua</p>
            </div>
            <select class="bg-[#f5f3f0] border-none text-xs font-bold rounded-lg px-3 py-2 text-[#181611] focus:ring-primary/30">
                <option>30 ngày gần nhất</option>
                <option>Tuần này</option>
                <option>Quý này</option>
            </select>
        </div>
        <div class="h-64 flex flex-col gap-4">
            <svg class="w-full h-full" fill="none" preserveAspectRatio="none" viewBox="0 0 500 150">
                <path d="M0 120C20 120 40 40 60 40C80 40 100 80 120 80C140 80 160 20 180 20C200 20 220 100 240 100C260 100 280 60 300 60C320 60 340 130 360 130C380 130 400 30 420 30C440 30 460 90 480 90C500 90 500 150 500 150H0V120Z" fill="url(#chartGradient)"></path>
                <path d="M0 120C20 120 40 40 60 40C80 40 100 80 120 80C140 80 160 20 180 20C200 20 220 100 240 100C260 100 280 60 300 60C320 60 340 130 360 130C380 130 400 30 420 30C440 30 460 90 480 90" stroke="#f4c025" stroke-linecap="round" stroke-width="3"></path>
                <defs>
                    <linearGradient id="chartGradient" x1="0" x2="0" y1="0" y2="1">
                        <stop offset="0%" stop-color="#f4c025" stop-opacity="0.2"></stop>
                        <stop offset="100%" stop-color="#f4c025" stop-opacity="0"></stop>
                    </linearGradient>
                </defs>
            </svg>
            <div class="flex justify-between px-2 text-[11px] font-bold text-[#8a8060] tracking-wider">
                <span>TUẦN 1</span>
                <span>TUẦN 2</span>
                <span>TUẦN 3</span>
                <span>TUẦN 4</span>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl border border-[#e6e3db] shadow-sm">
        <h2 class="text-lg font-bold text-[#181611] mb-6">Sản phẩm bán chạy</h2>
        <div class="space-y-5">
            @forelse($bestSelling as $item)
            @php
            $product = $item->product;
            $media = $product?->media?->firstWhere('is_primary', true) ?? $product?->media?->first();
            @endphp
            <div class="flex items-center gap-4">
                <div class="size-12 rounded-lg bg-center bg-no-repeat bg-cover bg-[#f5f3f0]" data-alt="{{ $product?->name ?? 'Sản phẩm' }}" style="background-image: {{ $media ? 'url(' . asset('storage/' . $media->path) . ')' : 'none' }};"></div>
                <div class="flex-1">
                    <p class="text-sm font-bold text-[#181611] truncate">{{ $product?->name ?? 'Sản phẩm' }}</p>
                    <div class="w-full bg-[#f5f3f0] h-1.5 rounded-full mt-2">
                        <div class="bg-primary h-1.5 rounded-full" style="width: {{ min(100, ($item->total_qty ?? 0) * 5) }}%"></div>
                    </div>
                </div>
                <span class="text-sm font-bold text-[#181611]">{{ number_format($item->total_qty ?? 0) }}</span>
            </div>
            @empty
            <p class="text-sm text-[#8a8060]">Chưa có dữ liệu bán hàng.</p>
            @endforelse
        </div>
        <button class="w-full mt-6 py-2.5 rounded-lg border border-[#e6e3db] text-sm font-bold text-[#181611] hover:bg-gray-50 transition-colors" type="button">
            Xem tất cả báo cáo
        </button>
    </div>
</div>

<div class="bg-white rounded-xl border border-[#e6e3db] shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-[#e6e3db] flex justify-between items-center">
        <h2 class="text-lg font-bold text-[#181611]">Đơn hàng mới nhất</h2>
        <button class="text-primary text-sm font-bold hover:underline" type="button">Xem tất cả</button>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-[#fcfcfc] border-b border-[#e6e3db]">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase tracking-wider">Mã đơn</th>
                    <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase tracking-wider">Khách hàng</th>
                    <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase tracking-wider">Ngày tạo</th>
                    <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase tracking-wider">Trạng thái</th>
                    <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase tracking-wider text-right">Tổng cộng</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e6e3db]">
                @forelse($recentOrders as $order)
                @php
                $status = $order->status;
                $statusLabel = $order->status_label;
                $statusClass = match ($status) {
                'pending' => 'bg-yellow-100 text-yellow-700',
                'packing' => 'bg-blue-100 text-blue-700',
                'shipping' => 'bg-blue-100 text-blue-700',
                'delivered', 'received' => 'bg-green-100 text-green-700',
                'cancelled' => 'bg-red-100 text-red-700',
                default => 'bg-gray-100 text-gray-700',
                };
                @endphp
                <tr class="hover:bg-[#fcfcfc]">
                    <td class="px-6 py-4 text-sm font-bold text-primary">#BP-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td class="px-6 py-4">
                        <p class="text-sm font-bold text-[#181611]">{{ $order->user->name ?? $order->shipping_name ?? 'Khách hàng' }}</p>
                        <p class="text-[11px] text-[#8a8060]">{{ $order->user->email ?? '—' }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-[#5e5a4d]">{{ $order->created_at?->format('H:i, d/m') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-[10px] font-bold rounded-full uppercase {{ $statusClass }}">{{ $statusLabel }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-[#181611] text-right">{{ number_format($order->total_price ?? 0, 0, ',', '.') }} ₫</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-6 text-center text-sm text-[#8a8060]">Chưa có đơn hàng.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection