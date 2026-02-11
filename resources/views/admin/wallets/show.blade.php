@extends('admin.layout')

@section('title', 'Chi tiết ví tiền')

@section('content')
@php
$totalTransactions = $wallet->transactions->count();
$pendingTransactions = $wallet->transactions->where('status', 'pending')->count();
$lastTransaction = $wallet->transactions->sortByDesc('created_at')->first();
@endphp

<div class="flex items-center justify-between gap-4 flex-wrap mb-6">
    <div class="flex items-center gap-3">
        <a href="/admin/wallets" class="inline-flex items-center gap-2 px-3 py-2 bg-white border border-[#e6e3db] rounded-lg text-sm font-bold text-[#181611] hover:bg-[#f5f3f0] transition-colors">
            <span class="material-symbols-outlined text-base">arrow_back</span>
            Quay lại danh sách
        </a>
        <div class="flex items-center gap-2 px-3 py-2 bg-white border border-[#e6e3db] rounded-lg">
            <span class="material-symbols-outlined text-primary">account_balance_wallet</span>
            <div class="flex flex-col leading-tight">
                <p class="text-xs text-[#8a8060]">Mã ví</p>
                <p class="text-sm font-extrabold">#{{ $wallet->id }}</p>
            </div>
        </div>
    </div>
    <div class="flex items-center gap-2">
        <a href="/admin/wallets/{{ $wallet->id }}/edit" class="px-4 py-2 bg-[#f5f3f0] text-[#181611] border border-[#e6e3db] rounded-lg text-sm font-bold hover:bg-primary/20 transition-colors flex items-center gap-2">
            <span class="material-symbols-outlined text-base">edit</span> Chỉnh sửa
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white border border-[#e6e3db] rounded-xl shadow-sm p-6">
            <div class="flex items-start justify-between gap-4 flex-wrap">
                <div class="flex items-center gap-4">
                    <div class="size-12 rounded-2xl bg-primary/10 flex items-center justify-center border border-primary/30">
                        <span class="material-symbols-outlined text-primary">person</span>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs font-bold text-[#8a8060] uppercase tracking-wide">Chủ ví</p>
                        <p class="text-lg font-extrabold text-[#181611]">{{ $wallet->user->name }}</p>
                        <p class="text-sm text-[#8a8060]">{{ $wallet->user->email }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 w-full lg:w-auto">
                    <div class="bg-[#f8f8f5] rounded-lg border border-[#e6e3db] p-3">
                        <p class="text-[11px] text-[#8a8060] uppercase font-bold">Số dư hiện tại</p>
                        <p class="text-xl font-extrabold text-[#181611]">{{ number_format($wallet->balance, 0, ',', '.') }} ₫</p>
                    </div>
                    <div class="bg-[#f8f8f5] rounded-lg border border-[#e6e3db] p-3">
                        <p class="text-[11px] text-[#8a8060] uppercase font-bold">Giao dịch</p>
                        <p class="text-xl font-extrabold text-[#181611]">{{ $totalTransactions }}</p>
                    </div>
                    <div class="bg-[#f8f8f5] rounded-lg border border-[#e6e3db] p-3">
                        <p class="text-[11px] text-[#8a8060] uppercase font-bold">Cập nhật</p>
                        <p class="text-base font-bold text-[#181611]">{{ $wallet->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-3 text-xs font-bold text-[#8a8060]">
                <span class="material-symbols-outlined text-sm">info</span>
                {{ $pendingTransactions }} giao dịch đang chờ duyệt · Lần cuối: {{ $lastTransaction?->created_at?->format('d/m/Y H:i') ?? '—' }}
            </div>
        </div>

        <div class="bg-white border border-[#e6e3db] rounded-xl shadow-sm">
            <div class="flex items-center justify-between px-6 py-4 border-b border-[#f5f3f0]">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">history</span>
                    <p class="text-base font-bold">Lịch sử giao dịch</p>
                </div>
                <span class="text-xs font-bold px-2 py-1 rounded-full bg-[#f8f8f5] border border-[#e6e3db]">{{ $totalTransactions }} mục</span>
            </div>

            <div class="divide-y divide-[#f5f3f0]">
                @forelse($wallet->transactions->sortByDesc('created_at') as $t)
                @php
                $isDebit = in_array($t->type, ['withdraw', 'spend']);
                $amountClass = $isDebit ? 'text-red-500' : 'text-emerald-600';
                $amountPrefix = $isDebit ? '-' : '+';
                $statusBadge = match($t->status) {
                'completed' => 'bg-emerald-100 text-emerald-700 border border-emerald-200',
                'pending' => 'bg-yellow-50 text-yellow-700 border border-yellow-200',
                'rejected' => 'bg-red-50 text-red-700 border border-red-200',
                default => 'bg-gray-100 text-gray-700 border border-gray-200',
                };
                $typeBadge = match($t->type) {
                'deposit' => 'bg-primary/15 text-[#181611] border border-primary/30',
                'withdraw' => 'bg-red-50 text-red-600 border border-red-200',
                'refund' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                'spend' => 'bg-blue-50 text-blue-700 border border-blue-200',
                default => 'bg-gray-50 text-gray-700 border border-gray-200',
                };
                @endphp
                <div class="flex flex-col md:flex-row md:items-center gap-4 px-6 py-4 hover:bg-[#fcfcfb] transition-colors">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="size-10 rounded-lg bg-[#f8f8f5] border border-[#e6e3db] flex items-center justify-center">
                            <span class="material-symbols-outlined text-base text-[#8a8060]">receipt_long</span>
                        </div>
                        <div class="min-w-0 space-y-0.5">
                            <p class="text-sm font-extrabold text-[#181611] leading-tight">#WAL-{{ $t->id }}</p>
                            <p class="text-xs text-[#8a8060] truncate">{{ $t->note ?? 'Không có ghi chú' }}</p>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $typeBadge }}">{{ $t->type_label }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $statusBadge }}">{{ $t->status_label }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 md:gap-6 flex-wrap justify-between md:justify-end w-full md:w-auto">
                        <div class="text-right">
                            <p class="text-lg font-extrabold {{ $amountClass }}">{{ $amountPrefix }} {{ number_format($t->amount, 0, ',', '.') }} ₫</p>
                            <p class="text-[11px] text-[#8a8060] font-bold">{{ $t->created_at->format('d/m/Y • H:i') }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            @if($t->type === 'withdraw' && $t->status === 'pending')
                            <form method="POST" action="/admin/wallets/{{ $wallet->id }}/withdrawals/{{ $t->id }}/approve">
                                @csrf
                                <button class="px-3 py-2 bg-emerald-600 text-white text-xs font-bold rounded-lg hover:bg-emerald-700 transition-colors" onclick="return confirm('Duyệt rút tiền?')">
                                    Duyệt rút
                                </button>
                            </form>
                            @elseif($t->type === 'deposit' && $t->status === 'pending')
                            <form method="POST" action="/admin/wallets/{{ $wallet->id }}/deposits/{{ $t->id }}/approve">
                                @csrf
                                <button class="px-3 py-2 bg-primary text-[#181611] text-xs font-bold rounded-lg hover:brightness-105 transition-colors" onclick="return confirm('Duyệt nạp tiền?')">
                                    Duyệt nạp
                                </button>
                            </form>
                            @else
                            <span class="text-xs text-[#8a8060] font-bold">Không cần thao tác</span>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-sm text-[#8a8060]">Chưa có giao dịch</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="space-y-4">
        <div class="bg-white border border-[#e6e3db] rounded-xl shadow-sm p-5 space-y-3">
            <div class="flex items-center justify-between">
                <p class="text-sm font-bold text-[#181611]">Tình trạng ví</p>
                <span class="size-2 rounded-full bg-emerald-500"></span>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="text-[#8a8060]">Ngày tạo</span>
                <span class="font-bold text-[#181611]">{{ $wallet->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="text-[#8a8060]">Cập nhật gần nhất</span>
                <span class="font-bold text-[#181611]">{{ $wallet->updated_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="text-[#8a8060]">GD đang chờ</span>
                <span class="font-bold text-amber-600">{{ $pendingTransactions }}</span>
            </div>
        </div>

        <div class="bg-primary/5 border border-primary/20 rounded-xl p-4 space-y-2">
            <p class="text-xs font-bold text-[#181611] uppercase tracking-widest">Ghi chú nhanh</p>
            <p class="text-sm text-[#8a8060] leading-relaxed">Xác minh thông tin ngân hàng trước khi duyệt rút. Ưu tiên ghi chú đầy đủ cho các giao dịch bất thường.</p>
        </div>
    </div>
</div>
@endsection