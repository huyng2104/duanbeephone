@extends('admin.layout')

@section('title', 'Chi tiết xử lý đơn hàng Admin - Bee Phone')

@php
$paymentMethodLabels = [
'cod' => 'COD',
'wallet' => 'Ví',
'vnpay' => 'VNPay',
'momo' => 'MoMo',
'zalopay' => 'ZaloPay',
];
$paymentStatusLabels = [
'pending' => 'Chờ xử lý',
'completed' => 'Hoàn thành',
'failed' => 'Thất bại',
'cancelled' => 'Đã hủy',
];
$paymentMethod = $order->payment_method ?? '-';
$paymentStatus = $order->payment_status ?? '-';
$paymentMethodText = $paymentMethodLabels[$paymentMethod] ?? $paymentMethod;
$paymentStatusText = $paymentStatusLabels[$paymentStatus] ?? $paymentStatus;
$orderNumber = $order->code ?? $order->order_number ?? $order->id;
$channel = $order->channel ?? $order->source ?? 'Website';
$createdAt = $order->created_at ? $order->created_at->format('H:i - d/m/Y') : '-';
$itemsTotal = $order->items->count();
$itemsCount = $order->items->sum('quantity');
$itemsTotalText = str_pad((string) $itemsTotal, 2, '0', STR_PAD_LEFT);
$subtotal = $order->subtotal ?? $order->items->sum(fn ($item) => $item->quantity * $item->price);
$shippingFee = $order->shipping_fee ?? 0;
$discountAmount = $order->discount_amount ?? 0;
$totalPrice = $order->total_price ?? ($subtotal + $shippingFee - $discountAmount);
$returnRequest = $order->returnRequests->sortByDesc('created_at')->first();
$shippingAddress = implode(', ', array_filter([
$order->shipping_address_line,
$order->shipping_ward,
$order->shipping_district,
$order->shipping_province,
]));
$statusToneMap = [
'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
'packing' => 'bg-blue-100 text-blue-700 border-blue-200',
'shipping' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
'delivered' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
'received' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
'cancelled' => 'bg-red-100 text-red-700 border-red-200',
];
$statusTone = $statusToneMap[$order->status ?? ''] ?? 'bg-gray-100 text-gray-700 border-gray-200';
$shippingProvider = $order->shipping_provider ?? 'Chưa cập nhật';
$trackingCode = $order->shipping_tracking_code ?? 'Chưa có';
$paymentSummary = $paymentStatus === 'completed' ? 'Đã thanh toán' : 'Thanh toán';
@endphp

@section('content')
<div class="flex flex-col w-full">
    <main class="max-w-[1200px] mx-auto w-full px-6 py-8">
        <div class="flex flex-wrap items-center gap-2 mb-6">
            <a class="text-[#8a8060] dark:text-[#b0a88e] text-sm font-medium hover:text-primary" href="#">Hệ thống</a>
            <span class="text-[#8a8060] dark:text-[#b0a88e] text-sm font-medium">/</span>
            <a class="text-[#8a8060] dark:text-[#b0a88e] text-sm font-medium hover:text-primary" href="#">Quản lý đơn hàng</a>
            <span class="text-[#8a8060] dark:text-[#b0a88e] text-sm font-medium">/</span>
            <span class="text-[#181611] dark:text-white text-sm font-bold">Chi tiết đơn hàng #{{ $orderNumber }}</span>
        </div>
        <div class="flex flex-wrap justify-between items-end gap-4 mb-8 bg-white dark:bg-[#2c281a] p-6 rounded-xl shadow-sm border border-[#e6e3db] dark:border-[#4d4632]">
            <div class="flex flex-col gap-2">
                <div class="flex items-center gap-3">
                    <h1 class="text-[#181611] dark:text-white text-3xl font-black tracking-tight">Đơn hàng #{{ $orderNumber }}</h1>
                    <span class="{{ $statusTone }} px-3 py-1 rounded-full text-xs font-bold uppercase border">{{ $order->status_label }}</span>
                </div>
                <p class="text-[#8a8060] dark:text-[#b0a88e] text-base font-normal">Ngày đặt: {{ $createdAt }} | Kênh: {{ $channel }}</p>
            </div>
            <div class="flex gap-3">
                <a class="flex items-center justify-center gap-2 rounded-lg h-11 px-6 bg-[#f5f3f0] dark:bg-[#3d3829] text-[#181611] dark:text-white text-sm font-bold hover:bg-[#e6e3db] transition-all" href="/admin/orders/{{ $order->id }}/print" target="_blank" rel="noopener">
                    <span class="material-symbols-outlined text-lg">print</span>
                    <span>In hóa đơn PDF</span>
                </a>
                <a class="flex items-center justify-center gap-2 rounded-lg h-11 px-8 bg-primary text-black text-sm font-bold hover:brightness-110 shadow-lg shadow-primary/20 transition-all" href="/admin/orders/{{ $order->id }}/edit">
                    <span class="material-symbols-outlined text-lg">edit_square</span>
                    <span>Cập nhật trạng thái</span>
                </a>
                @if($order->status !== 'cancelled')
                <button class="flex items-center justify-center gap-2 rounded-lg h-11 px-6 bg-red-50 text-red-600 text-sm font-bold border border-red-200 hover:bg-red-100 transition-all" type="button" data-cancel-open>
                    <span class="material-symbols-outlined text-lg">cancel</span>
                    <span>Hủy đơn hàng</span>
                </button>
                @endif
            </div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white dark:bg-[#2c281a] rounded-xl shadow-sm border border-[#e6e3db] dark:border-[#4d4632] overflow-hidden">
                    <div class="p-6 border-b border-[#e6e3db] dark:border-[#4d4632] flex justify-between items-center">
                        <h3 class="text-lg font-bold flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">inventory_2</span>
                            Danh sách sản phẩm ({{ $itemsTotalText }})
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-[#fcfbf9] dark:bg-[#3d3829]">
                                <tr>
                                    <th class="px-6 py-4 text-xs font-bold text-[#8a8060] dark:text-[#b0a88e] uppercase">Sản phẩm</th>
                                    <th class="px-6 py-4 text-xs font-bold text-[#8a8060] dark:text-[#b0a88e] uppercase text-center">Số lượng</th>
                                    <th class="px-6 py-4 text-xs font-bold text-[#8a8060] dark:text-[#b0a88e] uppercase text-right">Đơn giá</th>
                                    <th class="px-6 py-4 text-xs font-bold text-[#8a8060] dark:text-[#b0a88e] uppercase text-right">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#e6e3db] dark:divide-[#4d4632]">
                                @forelse($order->items as $item)
                                @php
                                $product = $item->product;
                                $variant = $item->variant;
                                $variantLabel = $variant && is_array($variant->attributes)
                                ? collect($variant->attributes)->values()->implode(' | ')
                                : '';
                                $imageUrl = $variant?->image_url;
                                if (! $imageUrl && $product) {
                                $media = $product->media->firstWhere('is_primary', true) ?? $product->media->first();
                                $imageUrl = $media ? asset('storage/' . $media->path) : null;
                                }
                                $sku = $variant?->sku ?? $product?->sku;
                                @endphp
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            <div class="size-14 rounded-lg bg-background-light dark:bg-[#181611] flex-shrink-0 bg-center bg-cover border border-[#e6e3db] dark:border-[#4d4632]" data-alt="{{ $product?->name ?? 'Sản phẩm' }}" style="{{ $imageUrl ? "background-image: url('" . $imageUrl . "');" : '' }}"></div>
                                            <div>
                                                <p class="font-bold text-[#181611] dark:text-white">{{ $product?->name ?? 'N/A' }}</p>
                                                @if($variantLabel)
                                                <p class="text-xs text-[#8a8060] dark:text-[#b0a88e]">{{ $variantLabel }}</p>
                                                @endif
                                                @if($sku)
                                                <p class="text-[10px] text-[#8a8060] dark:text-[#b0a88e] mt-1 uppercase tracking-wider">SKU: {{ $sku }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center font-medium">{{ $item->quantity }}</td>
                                    <td class="px-6 py-4 text-right font-medium">{{ number_format($item->price, 0, ',', '.') }}đ</td>
                                    <td class="px-6 py-4 text-right font-bold text-primary">{{ number_format($item->quantity * $item->price, 0, ',', '.') }}đ</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-[#8a8060] dark:text-[#b0a88e]">Chưa có sản phẩm</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="space-y-8">
                <div class="space-y-4">
                    <div class="flex flex-col gap-3 rounded-xl border border-[#e6e3db] dark:border-[#4d4632] bg-white dark:bg-[#2c281a] p-5">
                        <div class="flex items-center gap-3">
                            <div class="size-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                                <span class="material-symbols-outlined">person</span>
                            </div>
                            <div>
                                <h2 class="text-[#181611] dark:text-white text-base font-bold leading-tight">Khách hàng</h2>
                                <p class="text-primary text-xs font-bold">Thành viên Vàng</p>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[#181611] dark:text-white text-sm font-semibold">{{ $order->user->name ?? $order->shipping_name ?? 'N/A' }}</p>
                            <p class="text-[#8a8060] dark:text-[#b0a88e] text-sm">{{ $order->shipping_phone ?? 'N/A' }}</p>
                            <p class="text-[#8a8060] dark:text-[#b0a88e] text-sm italic">{{ $order->user->email ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-3 rounded-xl border border-[#e6e3db] dark:border-[#4d4632] bg-white dark:bg-[#2c281a] p-5">
                        <div class="flex items-center gap-3">
                            <div class="size-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                                <span class="material-symbols-outlined">map</span>
                            </div>
                            <h2 class="text-[#181611] dark:text-white text-base font-bold leading-tight">Địa chỉ nhận hàng</h2>
                        </div>
                        <p class="text-[#8a8060] dark:text-[#b0a88e] text-sm leading-relaxed">{{ $shippingAddress ?: '-' }}</p>
                    </div>
                    <div class="flex flex-col gap-3 rounded-xl border border-[#e6e3db] dark:border-[#4d4632] bg-white dark:bg-[#2c281a] p-5">
                        <div class="flex items-center gap-3">
                            <div class="size-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                                <span class="material-symbols-outlined">local_shipping</span>
                            </div>
                            <h2 class="text-[#181611] dark:text-white text-base font-bold leading-tight">Vận chuyển</h2>
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-medium">Đơn vị:</span>
                                <span class="text-sm font-bold bg-[#f5f3f0] dark:bg-[#3d3829] px-2 py-0.5 rounded text-primary">{{ $shippingProvider }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-medium">Mã vận đơn:</span>
                                <span class="text-sm font-bold underline cursor-pointer hover:text-primary transition-colors">{{ $trackingCode }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-[#181611] dark:bg-black p-6 rounded-xl shadow-xl text-white">
                    <h3 class="text-lg font-bold mb-6 flex items-center gap-2 border-b border-white/10 pb-4">
                        <span class="material-symbols-outlined text-primary">payments</span>
                        Tổng kết tài chính
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between text-white/70">
                            <span>Tạm tính ({{ $itemsCount }} SP)</span>
                            <span>{{ number_format($subtotal, 0, ',', '.') }}đ</span>
                        </div>
                        <div class="flex justify-between text-white/70">
                            <span>Phí vận chuyển</span>
                            <span>{{ number_format($shippingFee, 0, ',', '.') }}đ</span>
                        </div>
                        <div class="flex justify-between text-green-400">
                            <span>Giảm giá{{ $order->coupon_code ? ' (' . $order->coupon_code . ')' : '' }}</span>
                            <span>- {{ number_format($discountAmount, 0, ',', '.') }}đ</span>
                        </div>
                        <div class="pt-4 border-t border-white/10 flex justify-between items-end">
                            <span class="text-lg font-bold">Tổng thanh toán</span>
                            <div class="text-right">
                                <p class="text-2xl font-black text-primary">{{ number_format($totalPrice, 0, ',', '.') }}đ</p>
                                <p class="text-[10px] text-white/50 uppercase tracking-widest mt-1">{{ $paymentSummary }} ({{ $paymentMethodText }})</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white dark:bg-[#2c281a] p-6 rounded-xl shadow-sm border border-[#e6e3db] dark:border-[#4d4632]">
                    <h3 class="text-base font-bold mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">sticky_note_2</span>
                        Ghi chú nội bộ (Staff only)
                    </h3>
                    <form method="POST" action="/admin/orders/{{ $order->id }}">
                        @csrf
                        @method('PUT')
                        <textarea class="w-full bg-[#f5f3f0] dark:bg-[#3d3829] border-none rounded-lg text-sm focus:ring-1 focus:ring-primary p-4 h-32 placeholder:text-[#8a8060]" name="notes" placeholder="Nhập ghi chú cho nhân viên khác...">{{ old('notes', $order->notes) }}</textarea>
                        <button class="mt-3 w-full py-2 bg-[#f5f3f0] dark:bg-[#3d3829] text-[#181611] dark:text-white rounded-lg text-sm font-bold hover:bg-[#e6e3db] transition-all" type="submit">
                            Lưu ghi chú
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="fixed inset-0 bg-black/40 hidden items-center justify-center p-4" data-cancel-modal>
            <div class="bg-white dark:bg-[#2c281a] w-full max-w-lg rounded-xl shadow-xl border border-[#e6e3db] dark:border-[#4d4632]">
                <div class="flex items-center justify-between px-6 py-4 border-b border-[#e6e3db] dark:border-[#4d4632]">
                    <h3 class="text-lg font-bold text-[#181611] dark:text-white">Xác nhận hủy đơn hàng</h3>
                    <button class="text-[#8a8060] hover:text-[#181611]" type="button" data-cancel-close>
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
                <form class="px-6 py-5 space-y-4" method="POST" action="/admin/orders/{{ $order->id }}/cancel">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Lý do hủy *</label>
                        <textarea class="w-full rounded-lg border border-gray-200 bg-[#f5f3f0] dark:bg-[#3d3829] text-sm p-3 focus:ring-1 focus:ring-primary" name="cancel_reason" rows="4" placeholder="Nhập lý do hủy đơn hàng..." required></textarea>
                    </div>
                    <div class="flex gap-3 justify-end">
                        <button class="px-4 py-2 rounded-lg border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50" type="button" data-cancel-close>Đóng</button>
                        <button class="px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-bold hover:brightness-110" type="submit">Xác nhận hủy</button>
                    </div>
                </form>
            </div>
        </div>
        <footer class="mt-12 py-8 border-t border-[#e6e3db] dark:border-[#4d4632] flex flex-col md:flex-row justify-between items-center text-[#8a8060] dark:text-[#b0a88e] text-xs gap-4">
            <p>© 2023 Bee Phone Management System - Version 2.4.0</p>
            <div class="flex gap-6">
                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-xs">shield_person</span> Chế độ Admin</span>
                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-xs">history</span> Lần chỉnh sửa cuối: 10:00 26/10 bởi Admin01</span>
            </div>
        </footer>
    </main>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.querySelector('[data-cancel-modal]');
        const openBtn = document.querySelector('[data-cancel-open]');
        const closeButtons = document.querySelectorAll('[data-cancel-close]');

        if (!modal || !openBtn) {
            return;
        }

        const openModal = () => {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        };

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        openBtn.addEventListener('click', openModal);
        closeButtons.forEach((btn) => btn.addEventListener('click', closeModal));
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });
    });
</script>
@endpush