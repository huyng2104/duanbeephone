@extends('admin.layout')

@section('title', 'Chi tiết đổi/trả')

@php
$ticketCode = 'RT-' . str_pad((string) $returnRequest->id, 4, '0', STR_PAD_LEFT);
$order = $returnRequest->order;
$user = $returnRequest->user;
$createdAt = $returnRequest->created_at ? $returnRequest->created_at->format('d/m/Y - H:i') : '-';
$updatedAt = $returnRequest->updated_at ? $returnRequest->updated_at->format('d/m/Y - H:i') : '-';
$statusToneMap = [
'requested' => 'bg-blue-50 text-blue-600 border-blue-100',
'approved' => 'bg-amber-50 text-amber-600 border-amber-100',
'refunded' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
'rejected' => 'bg-red-50 text-red-600 border-red-100',
];
$statusTone = $statusToneMap[$returnRequest->status ?? ''] ?? 'bg-gray-100 text-gray-600 border-gray-200';
$paymentMethodLabels = [
'cod' => 'COD',
'wallet' => 'Ví',
'vnpay' => 'VNPay',
'momo' => 'MoMo',
'zalopay' => 'ZaloPay',
];
$paymentMethod = $order->payment_method ?? '-';
$paymentMethodText = $paymentMethodLabels[$paymentMethod] ?? $paymentMethod;
$shippingAddress = $order ? implode(', ', array_filter([
$order->shipping_address_line,
$order->shipping_ward,
$order->shipping_district,
$order->shipping_province,
])) : '-';
$activeStep = match ($returnRequest->status) {
'requested' => 2,
'approved' => 3,
'refunded' => 4,
'rejected' => 4,
default => 2,
};
$isRejected = $returnRequest->status === 'rejected';
@endphp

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

<div class="flex flex-col w-full">
    <main class="max-w-[1440px] mx-auto w-full">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div class="flex items-center gap-4">
                <a class="flex size-10 items-center justify-center rounded-lg border border-[#e6e3db] bg-white text-[#8a8060] hover:text-primary hover:border-primary transition-all shadow-sm" href="/admin/return-requests">
                    <span class="material-symbols-outlined">arrow_back</span>
                </a>
                <div class="flex flex-col">
                    <div class="flex items-center gap-3">
                        <h1 class="text-[#181611] text-2xl font-black tracking-tight">Chi tiết yêu cầu #{{ $ticketCode }}</h1>
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold border {{ $statusTone }}">
                            {{ $returnRequest->status_label }}
                        </span>
                    </div>
                    <p class="text-[#8a8060] text-sm">Gửi vào lúc: {{ $createdAt }}</p>
                </div>
            </div>
            <div class="flex gap-3">
                <button class="flex items-center gap-2 rounded-lg h-10 px-4 bg-white border border-[#e6e3db] text-[#181611] text-sm font-bold transition-all hover:bg-gray-50 shadow-sm" type="button" onclick="window.print()">
                    <span class="material-symbols-outlined text-lg">print</span>
                    <span>In phiếu đổi trả</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 flex flex-col gap-6">
                <div class="bg-white rounded-xl border border-[#e6e3db] overflow-hidden shadow-sm">
                    <div class="px-6 py-4 border-b border-[#e6e3db] bg-[#fafafa]">
                        <h3 class="text-sm font-bold text-[#181611] uppercase tracking-wider flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-lg">person_pin</span>
                            Thông tin khách hàng & Đơn hàng
                        </h3>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-8">
                        <div class="flex flex-col gap-1">
                            <span class="text-[10px] font-bold text-[#8a8060] uppercase">Khách hàng</span>
                            <p class="text-sm font-bold text-[#181611]">{{ $user->name ?? '-' }}</p>
                            <p class="text-xs text-[#8a8060]">{{ $user->phone ?? $order->shipping_phone ?? '-' }}</p>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="text-[10px] font-bold text-[#8a8060] uppercase">Mã đơn hàng gốc</span>
                            <p class="text-sm font-bold text-primary">#{{ $order->code ?? $order->order_number ?? $returnRequest->order_id }}</p>
                            <p class="text-xs text-[#8a8060]">Đặt ngày: {{ $order && $order->created_at ? $order->created_at->format('d/m/Y') : '-' }}</p>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="text-[10px] font-bold text-[#8a8060] uppercase">Phương thức thanh toán</span>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-green-600 text-sm">account_balance_wallet</span>
                                <p class="text-sm text-[#181611]">{{ $paymentMethodText }}</p>
                            </div>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="text-[10px] font-bold text-[#8a8060] uppercase">Địa chỉ thu hồi</span>
                            <p class="text-sm text-[#181611]">{{ $shippingAddress ?: '-' }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-[#e6e3db] overflow-hidden shadow-sm">
                    <div class="px-6 py-4 border-b border-[#e6e3db] bg-[#fafafa]">
                        <h3 class="text-sm font-bold text-[#181611] uppercase tracking-wider flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-lg">shopping_cart</span>
                            Thông tin sản phẩm đổi trả
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#fcfbf9]">
                                    <th class="px-6 py-3 text-[10px] font-bold text-[#8a8060] uppercase">Sản phẩm</th>
                                    <th class="px-6 py-3 text-[10px] font-bold text-[#8a8060] uppercase">Biến thể</th>
                                    <th class="px-6 py-3 text-[10px] font-bold text-[#8a8060] uppercase text-center">Số lượng</th>
                                    <th class="px-6 py-3 text-[10px] font-bold text-[#8a8060] uppercase text-right">Đơn giá</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#e6e3db]">
                                @forelse($returnRequest->items as $item)
                                @php
                                $orderItem = $item->orderItem;
                                $product = $orderItem?->product;
                                $variant = $orderItem?->variant;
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
                                            <div class="size-14 rounded-lg bg-cover bg-center border border-[#e6e3db] shrink-0" data-alt="{{ $product?->name ?? 'Sản phẩm' }}" style="{{ $imageUrl ? "background-image: url('" . $imageUrl . "');" : '' }}"></div>
                                            <div>
                                                <p class="text-sm font-bold text-[#181611]">{{ $product?->name ?? 'Sản phẩm' }}</p>
                                                @if($sku)
                                                <p class="text-xs text-[#8a8060]">SKU: {{ $sku }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <p class="text-sm text-[#181611]">{{ $variantLabel ?: '-' }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center justify-center size-8 rounded-lg bg-gray-100 text-sm font-bold text-[#181611]">{{ str_pad((string) $item->quantity, 2, '0', STR_PAD_LEFT) }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <p class="text-sm font-bold text-[#181611]">{{ number_format($item->unit_price ?? 0, 0, ',', '.') }}đ</p>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-6 text-center text-sm text-[#8a8060]">Chưa có sản phẩm đổi trả</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-[#e6e3db] overflow-hidden shadow-sm">
                    <div class="px-6 py-4 border-b border-[#e6e3db] bg-[#fafafa]">
                        <h3 class="text-sm font-bold text-[#181611] uppercase tracking-wider flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-lg">report_problem</span>
                            Nội dung khiếu nại & Bằng chứng
                        </h3>
                    </div>
                    <div class="p-6 flex flex-col gap-6">
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-[#8a8060] uppercase">Lý do:</span>
                                <span class="px-2 py-0.5 rounded bg-red-50 text-red-600 text-xs font-bold border border-red-100">{{ $returnRequest->reason }}</span>
                            </div>
                            <p class="text-sm text-[#181611] leading-relaxed italic bg-[#fcfbf9] p-4 rounded-lg border border-[#e6e3db]">
                                "{{ $returnRequest->admin_note ?? 'Chưa có ghi chú từ quản trị.' }}"
                            </p>
                        </div>
                        <div class="flex flex-col gap-3">
                            <span class="text-xs font-bold text-[#8a8060] uppercase">Thư viện bằng chứng</span>
                            <div class="rounded-lg border border-dashed border-[#e6e3db] bg-[#fcfbf9] p-4 text-xs text-[#8a8060]">
                                Chưa có bằng chứng được tải lên.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-6">
                <div class="bg-white rounded-xl border border-[#e6e3db] p-6 shadow-sm">
                    <h3 class="text-sm font-bold text-[#181611] mb-6 uppercase tracking-wider flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-lg">pending_actions</span>
                        Tiến trình xử lý
                    </h3>
                    <div class="relative flex flex-col gap-6">
                        <div class="absolute left-4 top-1 bottom-1 w-0.5 bg-gray-100"></div>
                        <div class="flex gap-4 relative z-10">
                            <div class="size-8 rounded-full bg-primary text-white flex items-center justify-center shadow-md">
                                <span class="material-symbols-outlined text-sm">check</span>
                            </div>
                            <div class="flex flex-col">
                                <p class="text-sm font-bold text-[#181611]">Gửi yêu cầu</p>
                                <p class="text-[10px] text-[#8a8060]">{{ $createdAt }}</p>
                            </div>
                        </div>
                        <div class="flex gap-4 relative z-10">
                            <div class="size-8 rounded-full {{ $activeStep >= 2 ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-400 border border-gray-200' }} flex items-center justify-center shadow-md">
                                <span class="material-symbols-outlined text-sm">sync</span>
                            </div>
                            <div class="flex flex-col">
                                <p class="text-sm font-bold {{ $activeStep >= 2 ? 'text-blue-600' : 'text-gray-400' }}">Chờ xác nhận</p>
                                <p class="text-[10px] text-[#8a8060]">{{ $activeStep === 2 ? 'Bước hiện tại' : '' }}</p>
                            </div>
                        </div>
                        <div class="flex gap-4 relative z-10">
                            <div class="size-8 rounded-full {{ $activeStep >= 3 ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400 border border-gray-200' }} flex items-center justify-center shadow-md">
                                <span class="text-xs font-bold">3</span>
                            </div>
                            <div class="flex flex-col">
                                <p class="text-sm font-bold {{ $activeStep >= 3 ? 'text-[#181611]' : 'text-gray-400' }}">Đã chấp nhận</p>
                            </div>
                        </div>
                        <div class="flex gap-4 relative z-10">
                            <div class="size-8 rounded-full {{ $activeStep >= 4 ? ($isRejected ? 'bg-red-500 text-white' : 'bg-green-600 text-white') : 'bg-gray-100 text-gray-400 border border-gray-200' }} flex items-center justify-center shadow-md">
                                <span class="text-xs font-bold">4</span>
                            </div>
                            <div class="flex flex-col">
                                <p class="text-sm font-bold {{ $activeStep >= 4 ? ($isRejected ? 'text-red-600' : 'text-green-600') : 'text-gray-400' }}">{{ $isRejected ? 'Từ chối yêu cầu' : 'Hoàn thành / Hoàn tiền' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-[#e6e3db] p-6 shadow-sm">
                    <h3 class="text-sm font-bold text-[#181611] mb-6 uppercase tracking-wider flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-lg">settings_applications</span>
                        Điều hành xử lý
                    </h3>
                    <div class="space-y-4">
                        <div class="flex flex-col gap-4">
                            <a class="w-full flex items-center justify-center gap-2 rounded-lg h-11 bg-primary text-white text-sm font-extrabold hover:brightness-105 shadow-md shadow-primary/20 transition-all" href="/admin/return-requests/{{ $returnRequest->id }}/edit">
                                <span class="material-symbols-outlined">edit</span>
                                <span>Cập nhật xử lý</span>
                            </a>
                            <div class="w-full flex items-center justify-center gap-2 rounded-lg h-11 bg-gray-100 text-[#181611] text-sm font-extrabold">
                                <span class="material-symbols-outlined">payments</span>
                                <span>Tổng hoàn: {{ number_format($returnRequest->total_refund ?? 0, 0, ',', '.') }}đ</span>
                            </div>
                        </div>
                        <div class="h-[1px] bg-[#e6e3db] my-2"></div>
                        <div class="flex flex-col gap-4">
                            <label class="block">
                                <span class="text-xs font-bold text-[#8a8060] mb-2 block">Phản hồi cho khách hàng</span>
                                <textarea class="w-full rounded-lg border-[#e6e3db] focus:border-primary focus:ring-primary text-sm min-h-[100px] resize-none" placeholder="Nhập nội dung phản hồi cho khách..." disabled>{{ $returnRequest->admin_note }}</textarea>
                            </label>
                            <label class="block">
                                <span class="text-xs font-bold text-[#8a8060] mb-2 block">Ghi chú nội bộ</span>
                                <textarea class="w-full rounded-lg border-[#e6e3db] bg-[#fcfbf9] text-sm min-h-[80px] resize-none" placeholder="Ghi chú riêng cho nhân viên điều kho..." disabled>{{ $returnRequest->admin_note }}</textarea>
                            </label>
                            <div class="w-full h-10 rounded-lg bg-gray-100 text-[#181611] text-xs font-bold flex items-center justify-center">
                                Lưu ghi chú & Gửi phản hồi
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-[#e6e3db] p-6 shadow-sm overflow-hidden">
                    <h3 class="text-sm font-bold text-[#181611] mb-6 uppercase tracking-wider flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-lg">history</span>
                        Lịch sử cập nhật
                    </h3>
                    <div class="flex flex-col gap-6 relative">
                        <div class="absolute left-[15px] top-2 bottom-2 w-0.5 bg-gray-100"></div>
                        <div class="flex gap-4 relative z-10">
                            <div class="size-8 rounded-full bg-blue-100 border-2 border-white flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-blue-600 text-xs">edit</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-[#181611]">Cập nhật trạng thái: <span class="text-blue-600">{{ $returnRequest->status_label }}</span></p>
                                <p class="text-[10px] text-[#8a8060] mt-0.5">Hệ thống • {{ $updatedAt }}</p>
                            </div>
                        </div>
                        <div class="flex gap-4 relative z-10">
                            <div class="size-8 rounded-full bg-green-100 border-2 border-white flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-green-600 text-xs">add_task</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-[#181611]">Khách hàng gửi yêu cầu thành công</p>
                                <p class="text-[10px] text-[#8a8060] mt-0.5">{{ $user->name ?? 'Khách hàng' }} • {{ $createdAt }}</p>
                                <p class="text-[10px] italic text-gray-500 mt-1">"{{ $returnRequest->reason }}"</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection