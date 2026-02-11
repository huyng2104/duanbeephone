@extends('admin.layout')

@section('title', 'Cập nhật đổi/trả')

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
@endphp

@section('content')
<div class="flex flex-col w-full">
    <main class="max-w-[1200px] mx-auto w-full">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div class="flex items-center gap-4">
                <a class="flex size-10 items-center justify-center rounded-lg border border-[#e6e3db] bg-white text-[#8a8060] hover:text-primary hover:border-primary transition-all shadow-sm" href="/admin/return-requests/{{ $returnRequest->id }}">
                    <span class="material-symbols-outlined">arrow_back</span>
                </a>
                <div class="flex flex-col">
                    <div class="flex items-center gap-3">
                        <h1 class="text-[#181611] text-2xl font-black tracking-tight">Cập nhật yêu cầu #{{ $ticketCode }}</h1>
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold border {{ $statusTone }}">
                            {{ $returnRequest->status_label }}
                        </span>
                    </div>
                    <p class="text-[#8a8060] text-sm">Gửi vào lúc: {{ $createdAt }} • Cập nhật: {{ $updatedAt }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                @if($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <p class="font-semibold mb-1">Có lỗi xảy ra:</p>
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="bg-white rounded-xl border border-[#e6e3db] p-6 shadow-sm">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-sm font-bold text-[#181611] uppercase tracking-wider flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-lg">edit_note</span>
                            Cập nhật trạng thái
                        </h3>
                    </div>
                    <form method="POST" action="/admin/return-requests/{{ $returnRequest->id }}" class="space-y-5">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="text-xs font-bold text-[#8a8060] uppercase mb-2 block">Trạng thái</label>
                            <select name="status" class="w-full rounded-lg border-[#e6e3db] focus:border-primary focus:ring-primary text-sm" required>
                                @foreach($statuses as $status)
                                <option value="{{ $status }}" {{ $returnRequest->status === $status ? 'selected' : '' }}>
                                    {{ \App\Models\ReturnRequest::STATUS_LABELS[$status] ?? $status }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-[#8a8060] uppercase mb-2 block">Ghi chú phản hồi</label>
                            <textarea name="admin_note" rows="5" class="w-full rounded-lg border-[#e6e3db] focus:border-primary focus:ring-primary text-sm" placeholder="Nhập phản hồi cho khách">{{ old('admin_note', $returnRequest->admin_note) }}</textarea>
                            <p class="text-[11px] text-[#8a8060] mt-2">Nội dung này sẽ hiển thị cho khách hàng trong thông báo.</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button class="inline-flex items-center gap-2 rounded-lg h-10 px-5 bg-primary text-white text-sm font-bold hover:brightness-105 shadow-md shadow-primary/20" type="submit">
                                <span class="material-symbols-outlined text-lg">check</span>
                                Lưu cập nhật
                            </button>
                            <a class="inline-flex items-center gap-2 rounded-lg h-10 px-5 bg-white border border-[#e6e3db] text-[#181611] text-sm font-bold hover:bg-gray-50" href="/admin/return-requests/{{ $returnRequest->id }}">
                                <span class="material-symbols-outlined text-lg">close</span>
                                Hủy
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-xl border border-[#e6e3db] p-6 shadow-sm">
                    <h3 class="text-sm font-bold text-[#181611] mb-4 uppercase tracking-wider">Tóm tắt</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-[#8a8060]">Khách</span>
                            <span class="font-semibold text-[#181611]">{{ $user->name ?? '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#8a8060]">Đơn hàng</span>
                            <span class="font-semibold text-[#181611]">#{{ $order->code ?? $order->order_number ?? $returnRequest->order_id }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#8a8060]">Tổng hoàn</span>
                            <span class="font-semibold text-primary">{{ number_format($returnRequest->total_refund ?? 0, 0, ',', '.') }}đ</span>
                        </div>
                        <div class="pt-2 border-t border-dashed border-[#e6e3db]">
                            <p class="text-[#8a8060] text-xs uppercase font-bold mb-1">Lý do</p>
                            <p class="text-[#181611] text-sm">{{ $returnRequest->reason }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-[#e6e3db] p-6 shadow-sm">
                    <h3 class="text-sm font-bold text-[#181611] mb-4 uppercase tracking-wider">Liên kết nhanh</h3>
                    <div class="space-y-3">
                        <a class="flex items-center justify-between rounded-lg border border-[#e6e3db] px-4 py-3 text-sm text-[#181611] hover:bg-gray-50" href="/admin/return-requests/{{ $returnRequest->id }}">
                            <span>Chi tiết yêu cầu</span>
                            <span class="material-symbols-outlined text-base">arrow_forward</span>
                        </a>
                        @if($order)
                        <a class="flex items-center justify-between rounded-lg border border-[#e6e3db] px-4 py-3 text-sm text-[#181611] hover:bg-gray-50" href="/admin/orders/{{ $order->id }}">
                            <span>Chi tiết đơn hàng</span>
                            <span class="material-symbols-outlined text-base">arrow_forward</span>
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection