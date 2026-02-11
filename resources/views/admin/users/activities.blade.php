@extends('admin.layout')

@section('title', 'Lịch sử hoạt động - Bee Phone Admin')

@section('content')
<main class="flex-1 flex flex-col px-4 py-10 max-w-[1100px] mx-auto w-full">
    <nav class="flex items-center gap-2 text-sm text-[#8a8060] mb-6">
        <a class="hover:text-primary transition-colors" href="/admin/users">Người dùng</a>
        <span class="material-symbols-outlined text-sm">chevron_right</span>
        <span class="text-[#181611] font-bold">Lịch sử hoạt động</span>
    </nav>

    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-black text-[#181611]">Lịch sử hành động</h1>
            <p class="text-[#8a8060] mt-1">Theo dõi các thao tác của {{ $user->name }} trong hệ thống.</p>
        </div>
        <a class="h-10 px-4 rounded-lg border border-[#d1cfc7] text-[#181611] font-bold text-sm hover:bg-[#f5f3f0] transition-colors flex items-center gap-2" href="/admin/users">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Quay lại danh sách
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-[#e6e3db] p-5">
            <p class="text-xs font-bold text-[#8a8060] uppercase tracking-wider">Tổng số hoạt động</p>
            <p class="text-2xl font-black text-[#181611] mt-2">{{ number_format($logs->total()) }}</p>
        </div>
        <div class="bg-white rounded-xl border border-[#e6e3db] p-5">
            <p class="text-xs font-bold text-[#8a8060] uppercase tracking-wider">Hoạt động gần nhất</p>
            <p class="text-sm font-bold text-[#181611] mt-2">
                {{ $logs->first()?->action ?? 'Chưa có dữ liệu' }}
            </p>
            <p class="text-xs text-[#8a8060] mt-1">
                {{ $logs->first()?->created_at?->format('d/m/Y H:i') ?? '' }}
            </p>
        </div>
        <div class="bg-white rounded-xl border border-[#e6e3db] p-5">
            <p class="text-xs font-bold text-[#8a8060] uppercase tracking-wider">Người thao tác gần nhất</p>
            <p class="text-sm font-bold text-[#181611] mt-2">
                {{ $logs->first()?->actor?->name ?? '—' }}
            </p>
            <p class="text-xs text-[#8a8060] mt-1">ID: {{ $logs->first()?->id ?? '—' }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-[#e6e3db] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#f5f3f0] flex items-center justify-between">
            <h2 class="text-lg font-bold text-[#181611]">Danh sách hoạt động</h2>
            <span class="text-xs text-[#8a8060]">{{ $logs->total() }} bản ghi</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-[#fcfbf9]">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#8a8060]">ID</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#8a8060]">Hành động</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#8a8060]">Người thao tác</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#8a8060]">Meta</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#8a8060]">Thời gian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f2efe7]">
                    @forelse($logs as $log)
                    @php
                    $action = $log->action ?? 'unknown';
                    $badgeClass = match (true) {
                    \Illuminate\Support\Str::contains($action, ['created', 'create', 'add']) => 'bg-green-100 text-green-700',
                    \Illuminate\Support\Str::contains($action, ['updated', 'update', 'edit']) => 'bg-blue-100 text-blue-700',
                    \Illuminate\Support\Str::contains($action, ['deleted', 'delete', 'remove']) => 'bg-red-100 text-red-700',
                    \Illuminate\Support\Str::contains($action, ['locked', 'unlock']) => 'bg-amber-100 text-amber-700',
                    default => 'bg-gray-100 text-gray-700',
                    };
                    $metaText = $log->meta ? json_encode($log->meta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '-';
                    @endphp
                    <tr class="hover:bg-[#fcfbf9]">
                        <td class="px-6 py-4 text-sm font-bold text-primary">#{{ $log->id }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-[11px] font-bold rounded-full {{ $badgeClass }}">
                                {{ $action }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-[#181611] font-semibold">{{ $log->actor->name ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <pre class="text-[11px] text-[#5e5a4d] whitespace-pre-wrap break-words">{{ $metaText }}</pre>
                        </td>
                        <td class="px-6 py-4 text-sm text-[#5e5a4d]">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-6 text-center text-sm text-[#8a8060]">Chưa có dữ liệu</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-[#f5f3f0]">
            {{ $logs->links() }}
        </div>
    </div>
</main>
@endsection