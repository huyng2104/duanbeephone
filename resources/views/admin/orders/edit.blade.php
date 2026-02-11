@extends('admin.layout')

@section('title', 'Cập nhật trạng thái đơn hàng')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="text-sm text-[#8a8060]">Quản lý đơn hàng / Cập nhật trạng thái</p>
            <h1 class="text-3xl font-black text-[#181611]">Đơn hàng #{{ $order->id }}</h1>
            <p class="text-sm text-[#8a8060] mt-1">Trạng thái hiện tại: <span class="font-semibold text-[#181611]">{{ $order->status_label }}</span></p>
        </div>
        <a class="px-4 py-2 text-sm font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50" href="/admin/orders">
            Quay lại danh sách
        </a>
    </div>

    @if(session('error'))
    <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
        {{ session('error') }}
    </div>
    @endif

    @if($errors->any())
    <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
        <p class="font-semibold">Không thể lưu. Vui lòng kiểm tra lại dữ liệu.</p>
        <ul class="mt-2 list-disc pl-5 space-y-1">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <form method="POST" action="/admin/orders/{{ $order->id }}" class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Trạng thái mới</label>
                    <select class="w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary" name="status" required>
                        @foreach($statuses as $status)
                        @if($status === 'cancelled')
                        @continue
                        @endif
                        <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                            {{ \App\Models\Order::STATUS_LABELS[$status] ?? $status }}
                        </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-[#8a8060] mt-2">Chỉ được chuyển sang bước kế tiếp theo quy trình hệ thống.</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Ghi chú nội bộ</label>
                    <textarea class="w-full rounded-lg border-gray-300 focus:ring-primary focus:border-primary p-3 text-sm" name="notes" rows="5" placeholder="Nhập ghi chú cho nhân viên khác...">{{ old('notes', $order->notes) }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <a class="px-4 py-2 text-sm font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50" href="/admin/orders">
                        Hủy thay đổi
                    </a>
                    <button type="submit" class="px-5 py-2 text-sm font-bold text-[#181611] bg-primary rounded-lg shadow-sm hover:brightness-105 transition-all">
                        Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
            <h2 class="text-base font-bold text-[#181611]">Gợi ý luồng trạng thái</h2>
            <div class="space-y-3 text-sm text-[#5e5a4d]">
                <div class="flex items-center gap-2">
                    <span class="size-2 rounded-full bg-amber-400"></span>
                    <span>Chờ xử lý → Đang đóng hàng → Đang giao</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="size-2 rounded-full bg-emerald-400"></span>
                    <span>Giao thành công → Đã nhận được hàng</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="size-2 rounded-full bg-red-400"></span>
                    <span>Hủy đơn cần thực hiện ở trang chi tiết với lý do.</span>
                </div>
            </div>
            <div class="border-t border-gray-100 pt-4 text-sm">
                <p class="text-[#8a8060]">Khách hàng: <span class="text-[#181611] font-semibold">{{ $order->user->name ?? $order->shipping_name ?? 'N/A' }}</span></p>
                <p class="text-[#8a8060]">SĐT: <span class="text-[#181611] font-semibold">{{ $order->shipping_phone ?? 'N/A' }}</span></p>
                <p class="text-[#8a8060]">Ngày tạo: <span class="text-[#181611] font-semibold">{{ $order->created_at?->format('d/m/Y H:i') ?? '-' }}</span></p>
            </div>
        </div>
    </div>
</div>
@endsection