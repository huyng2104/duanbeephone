@extends('admin.layout')

@section('title', 'Quản lý ví tiền')
@section('subtitle', 'Theo dõi số dư và giao dịch ví hệ thống')

@section('content')
<div class="flex items-center gap-2">
    <h2 class="text-xl font-bold tracking-tight">Quản lý Ví tiền Quản trị</h2>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-xl border border-[#e6e3db] shadow-sm flex flex-col gap-2">
        <div class="flex justify-between items-start">
            <p class="text-[#8a8060] text-sm font-medium">Tổng số dư toàn hệ thống</p>
            <span class="material-symbols-outlined text-primary">account_balance</span>
        </div>
        <h3 class="text-2xl font-extrabold tracking-tight">{{ number_format($totalBalance, 0, ',', '.') }} ₫</h3>
        <p class="text-emerald-600 text-sm font-bold flex items-center gap-1">
            <span class="material-symbols-outlined text-xs">trending_up</span> +5.2% tháng này
        </p>
    </div>
    <div class="bg-white p-6 rounded-xl border border-[#e6e3db] shadow-sm flex flex-col gap-2">
        <div class="flex justify-between items-start">
            <p class="text-[#8a8060] text-sm font-medium">Tổng tiền nạp trong tháng</p>
            <span class="material-symbols-outlined text-blue-500">add_circle</span>
        </div>
        <h3 class="text-2xl font-extrabold tracking-tight">{{ number_format($totalDeposits, 0, ',', '.') }} ₫</h3>
        <p class="text-emerald-600 text-sm font-bold flex items-center gap-1">
            <span class="material-symbols-outlined text-xs">trending_up</span> +12.8% so với T11
        </p>
    </div>
    <div class="bg-white p-6 rounded-xl border border-[#e6e3db] shadow-sm flex flex-col gap-2">
        <div class="flex justify-between items-start">
            <p class="text-[#8a8060] text-sm font-medium">Tổng hoàn tiền &amp; chi tiêu</p>
            <span class="material-symbols-outlined text-red-500">payments</span>
        </div>
        <h3 class="text-2xl font-extrabold tracking-tight">{{ number_format($totalSpendRefund, 0, ',', '.') }} ₫</h3>
        <p class="text-red-500 text-sm font-bold flex items-center gap-1">
            <span class="material-symbols-outlined text-xs">trending_down</span> -2.4% so với T11
        </p>
    </div>
</div>

<div class="bg-white p-4 rounded-xl border border-[#e6e3db] shadow-sm">
    <div class="flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-[240px]">
            <label class="block text-sm font-bold text-[#181611] mb-2">Tìm kiếm khách hàng/Mã GD</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#8a8060]">person_search</span>
                <input class="w-full pl-10 pr-4 py-3 bg-[#f8f8f5] border border-[#e6e3db] rounded-lg focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition-all" placeholder="Nhập tên, email hoặc mã giao dịch..." type="text" />
            </div>
        </div>
        <div class="flex-1 min-w-[200px]">
            <label class="block text-sm font-bold text-[#181611] mb-2">Khoảng thời gian</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#8a8060]">calendar_today</span>
                <input class="w-full pl-10 pr-4 py-3 bg-[#f8f8f5] border border-[#e6e3db] rounded-lg focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition-all" placeholder="Chọn ngày bắt đầu - kết thúc" type="text" />
            </div>
        </div>
        <button class="px-6 py-3.5 bg-primary text-white font-bold rounded-lg hover:brightness-105 transition-all flex items-center gap-2" type="button">
            <span class="material-symbols-outlined">filter_list</span>
            Lọc kết quả
        </button>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
    <div class="xl:col-span-2 space-y-4">
        <div class="flex justify-between items-center">
            <h2 class="text-lg font-bold flex items-center gap-2">
                <span class="material-symbols-outlined">group</span>
                Danh sách ví người dùng
            </h2>
            <button class="text-sm text-primary font-bold hover:underline" type="button">Xem tất cả</button>
        </div>
        <div class="bg-white rounded-xl border border-[#e6e3db] overflow-hidden shadow-sm">
            <table class="w-full text-left">
                <thead class="bg-[#f8f8f5] border-b border-[#e6e3db]">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase">Khách hàng</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase text-right">Số dư hiện tại</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase">Ngày GD cuối</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f5f3f0]">
                    @forelse($wallets as $wallet)
                    <tr class="hover:bg-[#fcfcfb] transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="size-9 rounded-full bg-cover bg-center border border-[#e6e3db]"></div>
                                <div>
                                    <p class="text-sm font-bold">{{ $wallet->user?->name ?? 'N/A' }}</p>
                                    <p class="text-xs text-[#8a8060]">{{ $wallet->user?->phone ?? '—' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <p class="text-sm font-bold">{{ number_format($wallet->balance, 0, ',', '.') }} ₫</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-[#8a8060]">{{ $wallet->updated_at->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4 text-center">
                            <a class="px-4 py-1.5 text-xs font-bold bg-[#f5f3f0] hover:bg-primary/20 rounded-lg transition-colors" href="/admin/wallets/{{ $wallet->id }}">
                                Xem chi tiết
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-6 text-center text-sm text-[#8a8060]">Chưa có dữ liệu</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-[#f5f3f0] bg-[#f8f8f5] flex justify-between items-center">
                @php
                $from = $wallets->firstItem() ?? 0;
                $to = $wallets->lastItem() ?? 0;
                $total = $wallets->total();
                @endphp
                <p class="text-xs text-[#8a8060]">Hiển thị {{ $from }} trong {{ $total }} khách hàng</p>
                <div class="text-sm">{{ $wallets->links() }}</div>
            </div>
        </div>

        <div class="flex justify-between items-center pt-4">
            <h2 class="text-lg font-bold flex items-center gap-2">
                <span class="material-symbols-outlined">history</span>
                Lịch sử giao dịch hệ thống
            </h2>
        </div>
        <div class="bg-white rounded-xl border border-[#e6e3db] overflow-hidden shadow-sm">
            <table class="w-full text-left">
                <thead class="bg-[#f8f8f5] border-b border-[#e6e3db]">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase">Mã GD</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase">Loại</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase text-right">Số tiền</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#8a8060] uppercase">Trạng thái</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f5f3f0]">
                    @forelse($recentTransactions as $transaction)
                    @php
                    $typeBadge = match ($transaction->type) {
                    'refund' => 'bg-emerald-100 text-emerald-700',
                    'deposit' => 'bg-primary/20 text-[#181611]',
                    'spend' => 'bg-blue-100 text-blue-700',
                    'withdraw' => 'bg-red-100 text-red-700',
                    default => 'bg-gray-100 text-gray-600',
                    };
                    $statusDot = match ($transaction->status) {
                    'completed' => 'bg-emerald-600',
                    'pending' => 'bg-yellow-500',
                    'rejected' => 'bg-red-600',
                    default => 'bg-gray-400',
                    };
                    $amountClass = $transaction->type === 'spend' || $transaction->type === 'withdraw' ? 'text-red-500' : 'text-emerald-600';
                    $amountPrefix = $transaction->type === 'spend' || $transaction->type === 'withdraw' ? '-' : '+';
                    @endphp
                    <tr class="hover:bg-[#fcfcfb]">
                        <td class="px-6 py-4 font-mono text-xs font-bold">#WAL-{{ $transaction->id }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full {{ $typeBadge }} text-[11px] font-bold">{{ $transaction->type_label }}</span>
                        </td>
                        <td class="px-6 py-4 text-right font-bold {{ $amountClass }}">{{ $amountPrefix }} {{ number_format($transaction->amount, 0, ',', '.') }} ₫</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-1.5 text-emerald-600 text-xs font-bold">
                                <span class="size-1.5 rounded-full {{ $statusDot }}"></span>
                                {{ $transaction->status_label }}
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-6 text-center text-sm text-[#8a8060]">Chưa có giao dịch</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-4">
        <div class="flex justify-between items-center">
            <h2 class="text-lg font-bold flex items-center gap-2">
                <span class="material-symbols-outlined">outbox</span>
                Yêu cầu rút tiền
            </h2>
            <span class="bg-red-100 text-red-600 text-[10px] font-black px-2 py-0.5 rounded-full uppercase tracking-wider">{{ $pendingWithdrawals->count() }} Chờ duyệt</span>
        </div>
        <div class="space-y-4">
            @forelse($pendingWithdrawals as $withdrawal)
            <div class="bg-white p-5 rounded-xl border border-[#e6e3db] shadow-sm relative overflow-hidden group">
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-primary"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-center gap-3">
                        <div class="size-10 rounded-lg bg-[#f5f3f0] flex items-center justify-center font-bold text-sm">
                            {{ strtoupper(mb_substr($withdrawal->wallet?->user?->name ?? 'NA', 0, 2)) }}
                        </div>
                        <div>
                            <p class="text-sm font-bold">{{ $withdrawal->wallet?->user?->name ?? 'N/A' }}</p>
                            <p class="text-[10px] text-[#8a8060] uppercase font-bold tracking-tighter">{{ $withdrawal->created_at->format('d/m/Y • H:i') }}</p>
                        </div>
                    </div>
                    <p class="text-lg font-extrabold text-[#181611]">{{ number_format($withdrawal->amount, 0, ',', '.') }} ₫</p>
                </div>
                <div class="bg-[#f8f8f5] p-3 rounded-lg border border-[#e6e3db] mb-4 text-xs space-y-1">
                    <div class="flex justify-between">
                        <span class="text-[#8a8060]">Ngân hàng:</span>
                        <span class="font-bold">{{ $withdrawal->note ?? 'Chưa cập nhật' }}</span>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <form method="POST" action="{{ route('wallets.withdrawals.approve', ['wallet' => $withdrawal->wallet_id, 'transaction' => $withdrawal->id]) }}">
                        @csrf
                        <button class="py-2.5 bg-emerald-600 text-white text-xs font-bold rounded-lg hover:bg-emerald-700 transition-colors flex items-center justify-center gap-1 w-full" type="submit">
                            <span class="material-symbols-outlined text-sm">check_circle</span> Duyệt
                        </button>
                    </form>
                    <button class="py-2.5 bg-red-500 text-white text-xs font-bold rounded-lg hover:bg-red-600 transition-colors flex items-center justify-center gap-1" type="button">
                        <span class="material-symbols-outlined text-sm">cancel</span> Từ chối
                    </button>
                </div>
            </div>
            @empty
            <div class="bg-white p-5 rounded-xl border border-[#e6e3db] text-sm text-[#8a8060]">Không có yêu cầu rút tiền chờ duyệt.</div>
            @endforelse
        </div>

        <div class="pt-4">
            <div class="bg-primary/5 border border-primary/20 rounded-xl p-4">
                <h4 class="text-xs font-bold text-[#181611] mb-2 uppercase tracking-widest">Mẹo quản trị</h4>
                <p class="text-xs text-[#8a8060] leading-relaxed">Luôn kiểm tra lịch sử đơn hàng đã hủy trước khi duyệt yêu cầu rút tiền lớn từ tài khoản mới.</p>
            </div>
        </div>
    </div>
</div>
@endsection