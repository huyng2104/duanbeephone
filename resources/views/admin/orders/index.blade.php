@extends('admin.layout')

@section('title', 'Quản lý đơn hàng')
@section('subtitle', 'Danh sách toàn bộ đơn hàng')

@section('content')
@php
$ordersCollection = collect($orders->items());
$returnRequestedCount = $ordersCollection->where('return_status', 'requested')->count();
$deliveredCount = $ordersCollection->where('status', 'delivered')->count();
$cancelledCount = $ordersCollection->where('status', 'cancelled')->count();
@endphp

<div class="flex flex-col gap-2">
    <div class="flex items-center gap-2 text-xs text-zinc-500">
        <span>Hệ thống</span>
        <span class="material-symbols-outlined text-xs">chevron_right</span>
        <span class="text-zinc-900 font-medium">Quản lý đơn hàng</span>
    </div>
    <h2 class="text-xl font-bold text-zinc-900">Danh sách đơn hàng</h2>
</div>

<div class="flex items-center justify-end">
    <button class="bg-primary hover:bg-primary/90 text-zinc-900 px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2 shadow-sm" type="button">
        <span class="material-symbols-outlined text-sm">download</span>
        Xuất báo cáo Excel
    </button>
</div>

<form class="bg-white p-6 rounded-xl shadow-sm border border-zinc-200 flex flex-col gap-6" method="GET" action="/admin/orders">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="col-span-1 md:col-span-2">
            <label class="text-xs font-bold text-zinc-500 mb-2 block uppercase tracking-wide">Tìm kiếm</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-zinc-400">search</span>
                <input class="w-full pl-10 pr-4 py-2 bg-zinc-50 border-zinc-200 rounded-lg text-sm focus:ring-primary focus:border-primary" name="q" value="{{ request('q') }}" placeholder="Mã đơn hàng hoặc số điện thoại khách hàng..." type="text" />
            </div>
        </div>
        <div>
            <label class="text-xs font-bold text-zinc-500 mb-2 block uppercase tracking-wide">Trạng thái</label>
            <select class="w-full py-2 bg-zinc-50 border-zinc-200 rounded-lg text-sm focus:ring-primary focus:border-primary" name="status">
                <option value="">Tất cả trạng thái</option>
                @foreach(\App\Models\Order::STATUSES as $st)
                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ \App\Models\Order::STATUS_LABELS[$st] ?? $st }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-xs font-bold text-zinc-500 mb-2 block uppercase tracking-wide">Ngày đặt</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-zinc-400 text-sm">calendar_month</span>
                <input class="w-full pl-10 pr-4 py-2 bg-zinc-50 border-zinc-200 rounded-lg text-sm focus:ring-primary focus:border-primary" name="date" value="{{ request('date') }}" type="date" />
            </div>
        </div>
    </div>
</form>

<div class="flex items-center gap-8 border-b border-zinc-200 px-2">
    <button class="pb-3 text-sm font-bold active-tab transition-all" type="button">Tất cả đơn hàng ({{ $orders->total() }})</button>
    <button class="pb-3 text-sm font-medium text-zinc-500 hover:text-zinc-900 transition-all flex items-center gap-2" type="button">
        Yêu cầu Đổi/Trả
        <span class="bg-red-100 text-red-600 text-[10px] px-1.5 py-0.5 rounded-full font-bold">{{ $returnRequestedCount }}</span>
    </button>
    <button class="pb-3 text-sm font-medium text-zinc-500 hover:text-zinc-900 transition-all" type="button">Đã giao hàng ({{ $deliveredCount }})</button>
    <button class="pb-3 text-sm font-medium text-zinc-500 hover:text-zinc-900 transition-all" type="button">Đã hủy ({{ $cancelledCount }})</button>
</div>

<div class="bg-white rounded-xl shadow-sm border border-zinc-200 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-zinc-50 border-b border-zinc-200">
            <tr>
                <th class="p-4 text-xs font-bold text-zinc-500 uppercase tracking-wide">Mã đơn</th>
                <th class="p-4 text-xs font-bold text-zinc-500 uppercase tracking-wide">Khách hàng</th>
                <th class="p-4 text-xs font-bold text-zinc-500 uppercase tracking-wide">Ngày đặt</th>
                <th class="p-4 text-xs font-bold text-zinc-500 uppercase tracking-wide">Tổng tiền</th>
                <th class="p-4 text-xs font-bold text-zinc-500 uppercase tracking-wide">Trạng thái</th>
                <th class="p-4 text-xs font-bold text-zinc-500 uppercase tracking-wide text-right">Hành động</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-zinc-100">
            @forelse($orders as $order)
            @php
            $status = $order->status;
            $badgeClasses = match ($status) {
            'shipping' => 'bg-blue-100 text-blue-800',
            'pending' => 'bg-amber-100 text-amber-800',
            'packing' => 'bg-amber-100 text-amber-800',
            'delivered', 'received' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-zinc-100 text-zinc-600',
            };
            $dotClasses = match ($status) {
            'shipping' => 'bg-blue-600',
            'pending' => 'bg-amber-600',
            'packing' => 'bg-amber-600',
            'delivered', 'received' => 'bg-green-600',
            'cancelled' => 'bg-red-600',
            default => 'bg-zinc-400',
            };
            $phone = $order->shipping_phone ?? ($order->user->phone ?? '');
            @endphp
            <tr class="hover:bg-zinc-50 transition-colors {{ $order->return_status === 'requested' ? 'bg-red-50/30' : '' }}">
                <td class="p-4">
                    <span class="text-sm font-bold text-primary">#BP-{{ $order->id }}</span>
                </td>
                <td class="p-4">
                    <div class="flex flex-col">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-semibold text-zinc-900">{{ $order->shipping_name ?? ($order->user->name ?? 'N/A') }}</span>
                            @if($order->return_status === 'requested')
                            <span class="bg-red-500 text-white text-[8px] px-1 py-0.5 rounded font-bold uppercase">Đổi trả</span>
                            @endif
                        </div>
                        <span class="text-xs text-zinc-500">{{ $phone ?: '—' }}</span>
                    </div>
                </td>
                <td class="p-4">
                    <span class="text-sm text-zinc-600">{{ $order->created_at->format('H:i, d/m/Y') }}</span>
                </td>
                <td class="p-4">
                    <span class="text-sm font-bold text-zinc-900">{{ number_format($order->total_price, 0, ',', '.') }} ₫</span>
                </td>
                <td class="p-4">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeClasses }}">
                        <span class="size-1.5 rounded-full {{ $dotClasses }} mr-1.5"></span>
                        {{ $order->status_label }}
                    </span>
                </td>
                <td class="p-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a class="p-2 text-zinc-400 hover:text-zinc-600" href="{{ route('orders.print', $order) }}" title="In đơn hàng (PDF)">
                            <span class="material-symbols-outlined">picture_as_pdf</span>
                        </a>
                        <a class="p-2 text-zinc-400 hover:text-zinc-600" href="/admin/orders/{{ $order->id }}" title="Xem chi tiết">
                            <span class="material-symbols-outlined">visibility</span>
                        </a>
                        <a class="p-2 text-zinc-400 hover:text-zinc-600" href="/admin/orders/{{ $order->id }}/edit" title="Chỉnh sửa">
                            <span class="material-symbols-outlined">edit</span>
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-6 text-center text-sm text-zinc-500">Chưa có dữ liệu</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4 bg-zinc-50 flex items-center justify-between border-t border-zinc-200">
        @php
        $from = $orders->firstItem() ?? 0;
        $to = $orders->lastItem() ?? 0;
        $total = $orders->total();
        @endphp
        <p class="text-xs text-zinc-500">Hiển thị {{ $from }} - {{ $to }} trên tổng số {{ $total }} đơn hàng</p>
        <div class="text-sm">{{ $orders->links() }}</div>
    </div>
</div>
@endsection