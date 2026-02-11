@extends('admin.layout')

@section('title', 'Quản lý thanh toán')
@section('subtitle', 'Danh sách giao dịch thanh toán')

@section('content')
@php
$paymentsCollection = collect($payments->items());
$totalCod = $paymentsCollection->where('method', 'cod')->sum('amount');
$totalWallet = $paymentsCollection->where('method', 'wallet')->sum('amount');
$totalVnpay = $paymentsCollection->where('method', 'vnpay')->sum('amount');
$totalMomo = $paymentsCollection->where('method', 'momo')->sum('amount');
$totalZalo = $paymentsCollection->where('method', 'zalopay')->sum('amount');
$completedCount = $paymentsCollection->where('status', 'completed')->count();
$failedCount = $paymentsCollection->where('status', 'failed')->count();
@endphp

<div class="flex flex-wrap justify-between gap-3">
    <div class="flex flex-col gap-1">
        <p class="text-[#181611] text-4xl font-black leading-tight tracking-[-0.033em]">Quản lý Thanh toán</p>
        <p class="text-[#8a8060] text-base font-normal leading-normal">Theo dõi, đối soát và quản lý dòng tiền toàn hệ thống Bee Phone</p>
    </div>
    <div class="flex items-end text-[#8a8060] text-sm italic">
        Cập nhật lần cuối: {{ now()->format('H:i - d/m/Y') }}
    </div>
</div>

<div class="flex flex-wrap gap-4">
    <div class="flex min-w-[190px] flex-1 flex-col gap-2 rounded-xl p-6 border border-[#e6e3db] bg-white shadow-sm">
        <div class="flex justify-between items-start">
            <p class="text-[#8a8060] text-sm font-medium uppercase tracking-wider">Tổng COD</p>
            <span class="material-symbols-outlined text-gray-400">local_shipping</span>
        </div>
        <p class="text-[#181611] tracking-light text-2xl font-extrabold leading-tight">{{ number_format($totalCod, 0, ',', '.') }}đ</p>
        <p class="text-[#078812] text-sm font-bold flex items-center">
            <span class="material-symbols-outlined text-sm mr-1">trending_up</span>+12%
        </p>
    </div>
    <div class="flex min-w-[190px] flex-1 flex-col gap-2 rounded-xl p-6 border border-[#e6e3db] bg-white shadow-sm">
        <div class="flex justify-between items-start">
            <p class="text-[#8a8060] text-sm font-medium uppercase tracking-wider">Ví Bee Pay</p>
            <span class="material-symbols-outlined text-primary">account_balance_wallet</span>
        </div>
        <p class="text-[#181611] tracking-light text-2xl font-extrabold leading-tight">{{ number_format($totalWallet, 0, ',', '.') }}đ</p>
        <p class="text-[#078812] text-sm font-bold flex items-center">
            <span class="material-symbols-outlined text-sm mr-1">trending_up</span>+25%
        </p>
    </div>
    <div class="flex min-w-[190px] flex-1 flex-col gap-2 rounded-xl p-6 border border-[#e6e3db] bg-white shadow-sm">
        <div class="flex justify-between items-start">
            <p class="text-[#8a8060] text-sm font-medium uppercase tracking-wider">VNPAY</p>
            <span class="material-symbols-outlined text-blue-500">qr_code_2</span>
        </div>
        <p class="text-[#181611] tracking-light text-2xl font-extrabold leading-tight">{{ number_format($totalVnpay, 0, ',', '.') }}đ</p>
        <p class="text-[#078812] text-sm font-bold flex items-center">
            <span class="material-symbols-outlined text-sm mr-1">trending_up</span>+18%
        </p>
    </div>
    <div class="flex min-w-[190px] flex-1 flex-col gap-2 rounded-xl p-6 border border-[#e6e3db] bg-white shadow-sm">
        <div class="flex justify-between items-start">
            <p class="text-[#8a8060] text-sm font-medium uppercase tracking-wider">Momo</p>
            <span class="material-symbols-outlined text-pink-500">payments</span>
        </div>
        <p class="text-[#181611] tracking-light text-2xl font-extrabold leading-tight">{{ number_format($totalMomo, 0, ',', '.') }}đ</p>
        <p class="text-[#e71408] text-sm font-bold flex items-center">
            <span class="material-symbols-outlined text-sm mr-1">trending_down</span>-5%
        </p>
    </div>
    <div class="flex min-w-[190px] flex-1 flex-col gap-2 rounded-xl p-6 border border-[#e6e3db] bg-white shadow-sm">
        <div class="flex justify-between items-start">
            <p class="text-[#8a8060] text-sm font-medium uppercase tracking-wider">ZaloPay</p>
            <span class="material-symbols-outlined text-blue-400">account_balance</span>
        </div>
        <p class="text-[#181611] tracking-light text-2xl font-extrabold leading-tight">{{ number_format($totalZalo, 0, ',', '.') }}đ</p>
        <p class="text-[#e71408] text-sm font-bold flex items-center">
            <span class="material-symbols-outlined text-sm mr-1">trending_down</span>-2%
        </p>
    </div>
</div>

<div class="flex flex-col lg:flex-row gap-6">
    <div class="flex-1 min-w-0">
        <div class="bg-white rounded-xl border border-[#e6e3db] p-6 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-[#181611] text-lg font-bold">Phân bổ Phương thức</h3>
                    <p class="text-[#8a8060] text-sm">Doanh thu theo kênh tháng này</p>
                </div>
                <div class="text-right">
                    <p class="text-[#181611] text-2xl font-bold">{{ number_format($paymentsCollection->sum('amount'), 0, ',', '.') }}đ</p>
                    <span class="text-[#078812] text-sm font-medium">+15% so với tháng trước</span>
                </div>
            </div>
            <div class="flex flex-col md:flex-row items-center gap-8">
                <div class="relative w-48 h-48 flex items-center justify-center">
                    <svg class="w-full h-full transform -rotate-90">
                        <circle cx="96" cy="96" fill="transparent" r="80" stroke="#f4c025" stroke-dasharray="175.9 326.7" stroke-dashoffset="0" stroke-width="24"></circle>
                        <circle cx="96" cy="96" fill="transparent" r="80" stroke="#3b82f6" stroke-dasharray="125.6 377" stroke-dashoffset="-175.9" stroke-width="24"></circle>
                        <circle cx="96" cy="96" fill="transparent" r="80" stroke="#ec4899" stroke-dasharray="90.4 412.2" stroke-dashoffset="-301.5" stroke-width="24"></circle>
                        <circle cx="96" cy="96" fill="transparent" r="80" stroke="#8a8060" stroke-dasharray="110.5 392.1" stroke-dashoffset="-391.9" stroke-width="24"></circle>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                        <span class="text-xs text-[#8a8060] font-bold uppercase">Phổ biến nhất</span>
                        <span class="text-sm font-black">BeePay</span>
                    </div>
                </div>
                <div class="flex-1 grid grid-cols-2 gap-4">
                    <div class="flex items-center gap-2">
                        <div class="size-3 rounded-full bg-primary"></div>
                        <div class="flex flex-col">
                            <span class="text-xs text-[#8a8060]">BeePay</span>
                            <span class="text-sm font-bold">35%</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="size-3 rounded-full bg-blue-500"></div>
                        <div class="flex flex-col">
                            <span class="text-xs text-[#8a8060]">VNPAY</span>
                            <span class="text-sm font-bold">25%</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="size-3 rounded-full bg-pink-500"></div>
                        <div class="flex flex-col">
                            <span class="text-xs text-[#8a8060]">Momo</span>
                            <span class="text-sm font-bold">18%</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="size-3 rounded-full bg-[#8a8060]"></div>
                        <div class="flex flex-col">
                            <span class="text-xs text-[#8a8060]">Khác</span>
                            <span class="text-sm font-bold">22%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="w-full lg:w-80">
        <form class="bg-white rounded-xl border border-[#e6e3db] p-6 shadow-sm h-full" method="GET" action="/admin/payments">
            <h3 class="text-[#181611] text-lg font-bold mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined">filter_list</span>
                Bộ lọc nâng cao
            </h3>
            <div class="flex flex-col gap-4">
                <div>
                    <label class="text-sm font-bold text-[#8a8060] mb-1 block">Phương thức</label>
                    <select class="w-full rounded-lg border-[#e6e3db] text-sm" name="method">
                        <option value="">Tất cả phương thức</option>
                        @foreach(\App\Models\Payment::METHODS as $m)
                        <option value="{{ $m }}" {{ request('method') === $m ? 'selected' : '' }}>{{ \App\Models\Payment::METHOD_LABELS[$m] ?? $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm font-bold text-[#8a8060] mb-1 block">Trạng thái</label>
                    <select class="w-full rounded-lg border-[#e6e3db] text-sm" name="status">
                        <option value="">Tất cả trạng thái</option>
                        @foreach(\App\Models\Payment::STATUSES as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ \App\Models\Payment::STATUS_LABELS[$st] ?? $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm font-bold text-[#8a8060] mb-1 block">Khoảng thời gian</label>
                    <div class="flex flex-col gap-2">
                        <input class="w-full rounded-lg border-[#e6e3db] text-sm" type="date" name="from" value="{{ request('from') }}" />
                        <input class="w-full rounded-lg border-[#e6e3db] text-sm" type="date" name="to" value="{{ request('to') }}" />
                    </div>
                </div>
                <button class="mt-2 w-full bg-primary text-[#181611] font-bold py-2 rounded-lg hover:bg-opacity-90 transition-all" type="submit">
                    Áp dụng lọc
                </button>
            </div>
        </form>
    </div>
</div>

<div class="flex items-center justify-between">
    <h2 class="text-[#181611] text-2xl font-bold tracking-tight">Danh sách giao dịch</h2>
    <div class="flex gap-2">
        <span class="flex items-center gap-1 text-sm text-[#8a8060]">
            <span class="size-2 rounded-full bg-green-500"></span> {{ $completedCount }} Thành công
        </span>
        <span class="flex items-center gap-1 text-sm text-[#8a8060]">
            <span class="size-2 rounded-full bg-red-500"></span> {{ $failedCount }} Thất bại
        </span>
    </div>
</div>

<div class="overflow-hidden rounded-xl border border-[#e6e3db] bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#f8f8f5] border-b border-[#e6e3db]">
                    <th class="px-6 py-4 text-[#8a8060] text-xs font-bold uppercase tracking-wider">Mã giao dịch</th>
                    <th class="px-6 py-4 text-[#8a8060] text-xs font-bold uppercase tracking-wider">Khách hàng</th>
                    <th class="px-6 py-4 text-[#8a8060] text-xs font-bold uppercase tracking-wider">Phương thức</th>
                    <th class="px-6 py-4 text-[#8a8060] text-xs font-bold uppercase tracking-wider">Số tiền</th>
                    <th class="px-6 py-4 text-[#8a8060] text-xs font-bold uppercase tracking-wider">Thời gian</th>
                    <th class="px-6 py-4 text-[#8a8060] text-xs font-bold uppercase tracking-wider text-center">Trạng thái</th>
                    <th class="px-6 py-4 text-[#8a8060] text-xs font-bold uppercase tracking-wider text-right">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e6e3db]">
                @forelse($payments as $payment)
                @php
                $method = $payment->method;
                $methodIcon = match ($method) {
                'wallet' => 'account_balance_wallet',
                'momo' => 'payments',
                'vnpay' => 'qr_code_2',
                'zalopay' => 'account_balance',
                'cod' => 'local_shipping',
                default => 'payments',
                };
                $methodBadge = match ($method) {
                'wallet' => 'bg-primary/20 text-primary',
                'momo' => 'bg-pink-100 text-pink-500',
                'vnpay' => 'bg-blue-100 text-blue-500',
                'zalopay' => 'bg-blue-100 text-blue-500',
                'cod' => 'bg-gray-100 text-gray-500',
                default => 'bg-gray-100 text-gray-500',
                };
                $statusBadge = match ($payment->status) {
                'completed' => 'bg-green-100 text-green-700',
                'failed' => 'bg-red-100 text-red-700',
                default => 'bg-yellow-100 text-yellow-700',
                };
                @endphp
                <tr class="hover:bg-[#fcfbf9] transition-colors">
                    <td class="px-6 py-4">
                        <p class="font-bold text-sm text-[#181611]">#{{ $payment->transaction_id ?? ('TXN-' . $payment->id) }}</p>
                        <p class="text-[10px] text-[#8a8060]">ĐH: #BP-{{ $payment->order_id }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="size-8 rounded-full bg-gray-200"></div>
                            <div>
                                <p class="text-sm font-bold">{{ $payment->order?->shipping_name ?? ($payment->order?->user?->name ?? 'N/A') }}</p>
                                <p class="text-[10px] text-[#8a8060]">{{ $payment->order?->shipping_phone ?? ($payment->order?->user?->phone ?? '—') }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="size-6 rounded flex items-center justify-center {{ $methodBadge }}">
                                <span class="material-symbols-outlined text-sm">{{ $methodIcon }}</span>
                            </div>
                            <span class="text-sm">{{ $payment->method_label }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-black text-[#181611]">{{ number_format($payment->amount, 0, ',', '.') }}đ</span>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-sm">{{ $payment->created_at->format('H:i') }}</p>
                        <p class="text-[10px] text-[#8a8060]">{{ $payment->created_at->format('d/m/Y') }}</p>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $statusBadge }}">{{ $payment->status_label }}</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-3">
                            <a class="text-[#8a8060] hover:text-primary" href="/admin/payments/{{ $payment->id }}" title="Xem chi tiết">
                                <span class="material-symbols-outlined">visibility</span>
                            </a>
                            <a class="text-[#8a8060] hover:text-primary" href="/admin/payments/{{ $payment->id }}/edit" title="Chỉnh sửa">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-6 text-center text-sm text-[#8a8060]">Chưa có dữ liệu</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="flex items-center justify-between px-6 py-4 bg-[#fcfbf9] border-t border-[#e6e3db]">
        @php
        $from = $payments->firstItem() ?? 0;
        $to = $payments->lastItem() ?? 0;
        $total = $payments->total();
        @endphp
        <p class="text-xs text-[#8a8060]">Hiển thị {{ $from }} - {{ $to }} trên tổng số {{ $total }} giao dịch</p>
        <div class="text-sm">{{ $payments->links() }}</div>
    </div>
</div>
@endsection