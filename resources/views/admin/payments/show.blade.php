@extends('admin.layout')

@section('title', 'Chi tiết thanh toán')

@php
$order = $payment->order;
$user = $order?->user;
$methodToneMap = [
'cod' => 'bg-primary text-black',
'wallet' => 'bg-blue-100 text-blue-700',
'vnpay' => 'bg-blue-50 text-blue-600',
'momo' => 'bg-pink-100 text-pink-700',
'zalopay' => 'bg-blue-50 text-blue-600',
'bank_transfer' => 'bg-gray-100 text-gray-700',
'credit_card' => 'bg-emerald-100 text-emerald-700',
];
$methodTone = $methodToneMap[$payment->method ?? ''] ?? 'bg-gray-100 text-gray-700';
$statusToneMap = [
'pending' => 'bg-amber-100 text-amber-700',
'completed' => 'bg-green-100 text-green-700',
'failed' => 'bg-red-100 text-red-700',
];
$statusTone = $statusToneMap[$payment->status ?? ''] ?? 'bg-gray-100 text-gray-700';
@endphp

@section('content')
<div class="flex flex-col w-full">
    <main class="max-w-[900px] mx-auto w-full px-6 py-8">
        <div class="flex items-center gap-4 mb-8">
            <a class="flex size-10 items-center justify-center rounded-lg border border-[#e6e3db] bg-white text-[#8a8060] hover:text-primary hover:border-primary transition-all shadow-sm" href="/admin/payments">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <div class="flex flex-col">
                <div class="flex items-center gap-3">
                    <h1 class="text-[#181611] text-2xl font-black tracking-tight">Chi tiết thanh toán #{{ $payment->id }}</h1>
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold border {{ $statusTone }}">
                        {{ $payment->status_label }}
                    </span>
                </div>
                <p class="text-[#8a8060] text-sm">Đơn hàng: <a href="/admin/orders/{{ $order?->id }}" class="text-primary font-bold hover:underline">#{{ $order?->code ?? $order?->order_number ?? $payment->order_id }}</a></p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-[#e6e3db] p-6 shadow-sm flex flex-col gap-4">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-lg">payments</span>
                    <h3 class="text-sm font-bold text-[#181611] uppercase tracking-wider">Thông tin giao dịch</h3>
                </div>
                <div class="space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-[#8a8060]">Phương thức</span>
                        <span class="font-semibold px-3 py-1 rounded-full border {{ $methodTone }}">{{ $payment->method_label }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#8a8060]">Số tiền</span>
                        <span class="font-bold text-primary text-lg">{{ number_format($payment->amount, 0, ',', '.') }}đ</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#8a8060]">Trạng thái</span>
                        <span class="font-semibold px-3 py-1 rounded-full border {{ $statusTone }}">{{ $payment->status_label }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#8a8060]">Mã giao dịch</span>
                        <span class="font-mono text-[#181611]">{{ $payment->transaction_id ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-[#e6e3db] p-6 shadow-sm flex flex-col gap-4">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-lg">person</span>
                    <h3 class="text-sm font-bold text-[#181611] uppercase tracking-wider">Khách hàng</h3>
                </div>
                <div class="space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-[#8a8060]">Tên</span>
                        <span class="font-semibold text-[#181611]">{{ $user?->name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#8a8060]">Số điện thoại</span>
                        <span class="font-semibold text-[#181611]">{{ $user?->phone ?? $order?->shipping_phone ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#8a8060]">Email</span>
                        <span class="font-semibold text-[#181611]">{{ $user?->email ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4 mt-8">
            <a class="inline-flex items-center gap-2 rounded-lg h-10 px-5 bg-white border border-[#e6e3db] text-[#181611] text-sm font-bold hover:bg-gray-50" href="/admin/payments/{{ $payment->id }}/edit">
                <span class="material-symbols-outlined text-lg">edit_square</span>
                Chỉnh sửa
            </a>
        </div>
    </main>
</div>
@endsection