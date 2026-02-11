@extends('admin.layout')

@section('title', 'Quản lý điểm thưởng')
@section('subtitle', 'Danh sách điểm tích lũy khách hàng')

@section('content')
<section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white p-5 rounded-xl border border-[#e6e3db] flex flex-col gap-2">
        <div class="flex justify-between items-start">
            <p class="text-[#8a8060] text-sm font-medium">Tổng điểm phát hành</p>
            <span class="material-symbols-outlined text-primary">toll</span>
        </div>
        <p class="text-2xl font-extrabold text-[#181611]">{{ number_format($totalIssued) }}</p>
        <div class="flex items-center gap-1 text-green-600 text-xs font-bold mt-1">
            <span class="material-symbols-outlined text-[16px]">trending_up</span>
            <span>+12.5% so với tháng trước</span>
        </div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-[#e6e3db] flex flex-col gap-2">
        <div class="flex justify-between items-start">
            <p class="text-[#8a8060] text-sm font-medium">Tổng điểm đã đổi</p>
            <span class="material-symbols-outlined text-orange-500">redeem</span>
        </div>
        <p class="text-2xl font-extrabold text-[#181611]">{{ number_format($totalRedeemed) }}</p>
        <div class="flex items-center gap-1 text-green-600 text-xs font-bold mt-1">
            <span class="material-symbols-outlined text-[16px]">trending_up</span>
            <span>+5.2% hiệu suất đổi quà</span>
        </div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-[#e6e3db] flex flex-col gap-2">
        <div class="flex justify-between items-start">
            <p class="text-[#8a8060] text-sm font-medium">Khách hàng tích cực</p>
            <span class="material-symbols-outlined text-blue-500">person_celebrate</span>
        </div>
        <p class="text-2xl font-extrabold text-[#181611]">{{ number_format($activeCustomers) }}</p>
        <div class="flex items-center gap-1 text-green-600 text-xs font-bold mt-1">
            <span class="material-symbols-outlined text-[16px]">trending_up</span>
            <span>+812 người dùng mới</span>
        </div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-[#e6e3db] flex flex-col gap-2">
        <div class="flex justify-between items-start">
            <p class="text-[#8a8060] text-sm font-medium">Tỷ lệ quy đổi trung bình</p>
            <span class="material-symbols-outlined text-purple-500">currency_exchange</span>
        </div>
        <p class="text-2xl font-extrabold text-[#181611]">{{ number_format($redeemRate ?: 1000, 0, ',', '.') }}đ/đ</p>
        <div class="flex items-center gap-1 text-zinc-500 text-xs font-bold mt-1">
            <span class="material-symbols-outlined text-[16px]">info</span>
            <span>Cố định theo chính sách</span>
        </div>
    </div>
</section>

<section>
    <h3 class="text-[#181611] text-xl font-extrabold mb-5 flex items-center gap-2">
        <span class="material-symbols-outlined text-primary">tune</span>
        Cấu hình tỷ lệ và quy đổi
    </h3>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <form class="bg-white p-6 rounded-xl border border-[#e6e3db]" method="POST" action="/admin/loyalty-points/config">
            @csrf
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h4 class="text-lg font-bold text-[#181611]">Tỷ lệ tích điểm</h4>
                    <p class="text-sm text-[#8a8060]">Cài đặt số tiền chi tiêu để nhận được 1 điểm thưởng.</p>
                </div>
                <div class="bg-primary/10 p-2 rounded-lg">
                    <span class="material-symbols-outlined text-primary">add_shopping_cart</span>
                </div>
            </div>
            <div class="flex flex-col gap-4">
                <div class="flex items-center gap-4">
                    <div class="flex-1">
                        <label class="block text-xs font-bold text-[#8a8060] mb-1 uppercase tracking-wider">Giá trị chi tiêu (VNĐ)</label>
                        <input class="w-full bg-background-light border-none rounded-lg font-bold text-[#181611] focus:ring-primary" name="earn_rate" type="number" step="0.01" value="{{ $earnRate }}" />
                    </div>
                    <div class="mt-5 text-xl font-bold text-[#8a8060]">=</div>
                    <div class="w-24">
                        <label class="block text-xs font-bold text-[#8a8060] mb-1 uppercase tracking-wider">Điểm</label>
                        <input class="w-full bg-zinc-100 border-none rounded-lg font-bold text-[#181611]" readonly type="number" value="1" />
                    </div>
                </div>
                <div class="p-3 bg-primary/5 rounded-lg border border-primary/20">
                    <p class="text-sm text-[#181611]">
                        <span class="font-bold">Mẹo:</span> Tương đương <span class="text-primary font-bold">1%</span> giá trị đơn hàng. Đây là tỷ lệ tiêu chuẩn cho thành viên Đồng.
                    </p>
                </div>
                <button class="mt-2 w-full bg-primary hover:bg-yellow-500 text-[#181611] font-bold py-2.5 rounded-lg transition-all flex items-center justify-center gap-2" type="submit">
                    <span class="material-symbols-outlined text-[20px]">save</span>
                    Lưu cấu hình tích điểm
                </button>
            </div>
        </form>
        <form class="bg-white p-6 rounded-xl border border-[#e6e3db]" method="POST" action="/admin/loyalty-points/config">
            @csrf
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h4 class="text-lg font-bold text-[#181611]">Giá trị quy đổi</h4>
                    <p class="text-sm text-[#8a8060]">Cài đặt giá trị của 1 điểm khi sử dụng thanh toán.</p>
                </div>
                <div class="bg-green-100 p-2 rounded-lg">
                    <span class="material-symbols-outlined text-green-600">payments</span>
                </div>
            </div>
            <div class="flex flex-col gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-24">
                        <label class="block text-xs font-bold text-[#8a8060] mb-1 uppercase tracking-wider">1 Điểm</label>
                        <input class="w-full bg-zinc-100 border-none rounded-lg font-bold text-[#181611]" readonly type="number" value="1" />
                    </div>
                    <div class="mt-5 text-xl font-bold text-[#8a8060]">=</div>
                    <div class="flex-1">
                        <label class="block text-xs font-bold text-[#8a8060] mb-1 uppercase tracking-wider">Giá trị tiền mặt (VNĐ)</label>
                        <input class="w-full bg-background-light border-none rounded-lg font-bold text-[#181611] focus:ring-primary" name="redeem_rate" type="number" step="0.01" value="{{ $redeemRate }}" />
                    </div>
                </div>
                <div class="p-3 bg-green-50 rounded-lg border border-green-100">
                    <p class="text-sm text-green-800">
                        <span class="font-bold">Lưu ý:</span> Việc thay đổi tỷ lệ quy đổi sẽ ảnh hưởng đến giá trị ví điểm của tất cả khách hàng ngay lập tức.
                    </p>
                </div>
                <button class="mt-2 w-full bg-primary hover:bg-yellow-500 text-[#181611] font-bold py-2.5 rounded-lg transition-all flex items-center justify-center gap-2" type="submit">
                    <span class="material-symbols-outlined text-[20px]">save</span>
                    Lưu cấu hình quy đổi
                </button>
            </div>
        </form>
    </div>
</section>

<section>
    <div class="flex items-center justify-between mb-5">
        <h3 class="text-[#181611] text-xl font-extrabold flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">featured_seasonal_and_gifts</span>
            Quản lý Đổi quà &amp; Mã giảm giá
        </h3>
        <button class="bg-[#181611] text-white px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2 hover:opacity-90 transition-all" type="button">
            <span class="material-symbols-outlined text-[20px]">add</span>
            Thêm phần quà mới
        </button>
    </div>
    <div class="bg-white rounded-xl border border-[#e6e3db] overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-background-light border-b border-[#e6e3db]">
                <tr>
                    <th class="px-6 py-4 text-xs font-extrabold text-[#8a8060] uppercase tracking-wider">Quà tặng / Mã giảm giá</th>
                    <th class="px-6 py-4 text-xs font-extrabold text-[#8a8060] uppercase tracking-wider">Điểm cần đổi</th>
                    <th class="px-6 py-4 text-xs font-extrabold text-[#8a8060] uppercase tracking-wider">Kho hàng</th>
                    <th class="px-6 py-4 text-xs font-extrabold text-[#8a8060] uppercase tracking-wider">Điều kiện áp dụng</th>
                    <th class="px-6 py-4 text-xs font-extrabold text-[#8a8060] uppercase tracking-wider">Trạng thái</th>
                    <th class="px-6 py-4 text-xs font-extrabold text-[#8a8060] uppercase tracking-wider text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e6e3db]">
                @forelse($redemptions as $redemption)
                @php
                $statusClass = match ($redemption->status) {
                'approved' => 'bg-green-100 text-green-800',
                'rejected' => 'bg-red-100 text-red-600',
                default => 'bg-yellow-100 text-yellow-700',
                };
                $title = $redemption->title ?: $redemption->type_label;
                @endphp
                <tr class="hover:bg-background-light transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="size-12 rounded-lg bg-yellow-100 flex items-center justify-center border border-primary/20">
                                <span class="material-symbols-outlined text-primary text-3xl">confirmation_number</span>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-[#181611]">{{ $title }}</p>
                                <p class="text-xs text-[#8a8060]">{{ $redemption->type_label }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-1">
                            <span class="text-sm font-bold text-[#181611]">{{ $redemption->points }}</span>
                            <span class="material-symbols-outlined text-primary text-[18px]">toll</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-sm text-[#181611]">—</p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xs font-medium px-2 py-1 bg-zinc-100 rounded">{{ $redemption->promotion?->code ?? 'Không có' }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $statusClass }}">{{ $redemption->status_label }}</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <a class="p-2 text-[#8a8060] hover:text-primary transition-colors" href="/admin/loyalty-points/{{ $redemption->id }}" title="Xem">
                                <span class="material-symbols-outlined">visibility</span>
                            </a>
                            @if($redemption->status === 'pending')
                            <form method="POST" action="/admin/loyalty-points/redemptions/{{ $redemption->id }}/approve">
                                @csrf
                                <button class="p-2 text-[#8a8060] hover:text-primary transition-colors" title="Duyệt" type="submit">
                                    <span class="material-symbols-outlined">check_circle</span>
                                </button>
                            </form>
                            <form method="POST" action="/admin/loyalty-points/redemptions/{{ $redemption->id }}/reject">
                                @csrf
                                <button class="p-2 text-[#8a8060] hover:text-red-500 transition-colors" title="Từ chối" type="submit">
                                    <span class="material-symbols-outlined">cancel</span>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-6 text-center text-sm text-[#8a8060]">Chưa có dữ liệu</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 bg-background-light flex items-center justify-between border-t border-[#e6e3db]">
            <p class="text-sm text-[#8a8060]">Hiển thị {{ $redemptions->count() }} trên {{ $redemptions->total() }} yêu cầu</p>
            <div class="text-sm">{{ $redemptions->links() }}</div>
        </div>
    </div>
</section>

<section>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <h3 class="text-[#181611] text-xl font-extrabold mb-5 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">emoji_events</span>
                Khách hàng có điểm cao nhất
            </h3>
            <div class="bg-white rounded-xl border border-[#e6e3db] overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-background-light border-b border-[#e6e3db]">
                        <tr>
                            <th class="px-6 py-4 text-xs font-extrabold text-[#8a8060] uppercase tracking-wider">Hạng</th>
                            <th class="px-6 py-4 text-xs font-extrabold text-[#8a8060] uppercase tracking-wider">Khách hàng</th>
                            <th class="px-6 py-4 text-xs font-extrabold text-[#8a8060] uppercase tracking-wider">Tổng điểm</th>
                            <th class="px-6 py-4 text-xs font-extrabold text-[#8a8060] uppercase tracking-wider">Hạng thành viên</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e6e3db]">
                        @forelse($topCustomers as $index => $customer)
                        <tr>
                            <td class="px-6 py-4">
                                <span class="size-6 {{ $index === 0 ? 'bg-yellow-400' : ($index === 1 ? 'bg-zinc-300' : 'bg-orange-300') }} text-[#181611] rounded-full flex items-center justify-center text-xs font-bold">{{ $index + 1 }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="size-8 rounded-full bg-cover bg-center"></div>
                                    <span class="text-sm font-bold">{{ $customer->user?->name ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-bold text-primary">{{ number_format($customer->total_points) }}</td>
                            <td class="px-6 py-4"><span class="px-2 py-0.5 bg-black text-white text-[10px] font-bold rounded uppercase tracking-tighter">Kim Cương</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-6 text-center text-sm text-[#8a8060]">Chưa có dữ liệu</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="flex flex-col gap-6">
            <h3 class="text-[#181611] text-xl font-extrabold flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">pie_chart</span>
                Phân bổ tích điểm
            </h3>
            <div class="bg-white p-6 rounded-xl border border-[#e6e3db] flex flex-col gap-6">
                <div>
                    <div class="flex justify-between text-sm font-bold mb-2">
                        <span>Điểm thưởng mua hàng</span>
                        <span class="text-primary">75%</span>
                    </div>
                    <div class="w-full bg-zinc-100 rounded-full h-2">
                        <div class="bg-primary h-2 rounded-full" style="width: 75%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm font-bold mb-2">
                        <span>Điểm thưởng sự kiện</span>
                        <span class="text-blue-500">15%</span>
                    </div>
                    <div class="w-full bg-zinc-100 rounded-full h-2">
                        <div class="bg-blue-500 h-2 rounded-full" style="width: 15%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm font-bold mb-2">
                        <span>Điểm thưởng sinh nhật</span>
                        <span class="text-pink-500">10%</span>
                    </div>
                    <div class="w-full bg-zinc-100 rounded-full h-2">
                        <div class="bg-pink-500 h-2 rounded-full" style="width: 10%"></div>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-[#e6e3db]">
                    <p class="text-xs text-[#8a8060] leading-relaxed">
                        Dữ liệu được cập nhật tự động mỗi 15 phút. Hệ thống đang hoạt động ổn định.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection