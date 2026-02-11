@extends('admin.layout')

@section('title', 'Quản lý Hỗ trợ và Phản hồi Admin - Bee Phone')
@section('subtitle', 'Theo dõi và xử lý khiếu nại, hỗ trợ khách hàng Bee Phone')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-wrap justify-between items-end gap-4 mb-8">
        <div class="flex flex-col gap-2">
            <h2 class="text-3xl font-extrabold tracking-tight">Quản lý Yêu cầu Hỗ trợ</h2>
            <p class="text-[#8a8060] text-base">Theo dõi và xử lý khiếu nại, hỗ trợ khách hàng Bee Phone</p>
        </div>
        <button class="bg-primary hover:bg-primary/90 text-[#181611] font-bold py-2.5 px-6 rounded-lg transition-all flex items-center gap-2 shadow-sm">
            <span class="material-symbols-outlined">add</span>
            Tạo vé mới
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-xl border border-[#e6e3db] shadow-sm">
            <div class="flex justify-between items-start mb-2">
                <p class="text-[#8a8060] text-sm font-medium">Thời gian phản hồi TB</p>
                <span class="material-symbols-outlined text-blue-500">schedule</span>
            </div>
            <p class="text-2xl font-black">12 phút</p>
            <p class="text-[#e71408] text-xs font-bold mt-1 flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]">arrow_downward</span> -2% so với tháng trước
            </p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-[#e6e3db] shadow-sm">
            <div class="flex justify-between items-start mb-2">
                <p class="text-[#8a8060] text-sm font-medium">Tỉ lệ xử lý thành công</p>
                <span class="material-symbols-outlined text-green-500">check_circle</span>
            </div>
            <p class="text-2xl font-black">94.5%</p>
            <p class="text-[#078812] text-xs font-bold mt-1 flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]">arrow_upward</span> +1.2%
            </p>
        </div>
        <div class="md:col-span-2 bg-white p-5 rounded-xl border border-[#e6e3db] shadow-sm flex items-center gap-6">
            <div class="relative size-20 shrink-0">
                <svg class="size-full" viewBox="0 0 36 36">
                    <path class="stroke-current text-gray-200" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke-width="4"></path>
                    <path class="stroke-current text-primary" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke-dasharray="85, 100" stroke-linecap="round" stroke-width="4"></path>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-lg font-black">4.8</span>
                    <span class="text-[8px] uppercase tracking-wider font-bold">CSAT</span>
                </div>
            </div>
            <div class="flex-1">
                <h3 class="text-sm font-bold mb-2">Mức độ hài lòng khách hàng</h3>
                <div class="flex gap-4">
                    <div class="flex flex-col">
                        <span class="text-[10px] text-[#8a8060] uppercase font-bold">Rất hài lòng</span>
                        <span class="text-sm font-bold text-green-600">72%</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[10px] text-[#8a8060] uppercase font-bold">Hài lòng</span>
                        <span class="text-sm font-bold text-blue-500">22%</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[10px] text-[#8a8060] uppercase font-bold">Không hài lòng</span>
                        <span class="text-sm font-bold text-red-500">6%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-2 mb-6 border-b border-[#e6e3db] pb-px">
        <button class="px-4 py-2 text-sm font-bold border-b-2 border-primary text-primary transition-colors">Tất cả</button>
        <button class="px-4 py-2 text-sm font-medium text-[#8a8060] hover:text-[#181611] transition-colors">Mới <span class="ml-1 bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded-full">12</span></button>
        <button class="px-4 py-2 text-sm font-medium text-[#8a8060] hover:text-[#181611] transition-colors">Đang xử lý</button>
        <button class="px-4 py-2 text-sm font-medium text-[#8a8060] hover:text-[#181611] transition-colors">Đã đóng</button>
        <button class="px-4 py-2 text-sm font-medium text-[#8a8060] hover:text-[#181611] transition-colors">Khiếu nại</button>
        <div class="ml-auto flex items-center gap-2 mb-2">
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#8a8060] text-lg">search</span>
                <input class="pl-10 pr-4 py-2 text-sm rounded-lg border-[#e6e3db] focus:ring-primary focus:border-primary w-64" placeholder="Tìm ID, khách hàng..." type="text" />
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-[#e6e3db] overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#fcfbf9] border-b border-[#e6e3db]">
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#8a8060]">ID Vé</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#8a8060]">Khách hàng</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#8a8060]">Chủ đề</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#8a8060]">Ngày gửi</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#8a8060]">Mức độ ưu tiên</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#8a8060]">Nhân viên phụ trách</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#8a8060]">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e6e3db]">
                <tr class="hover:bg-primary/5 transition-colors">
                    <td class="px-6 py-4 text-sm font-bold text-primary">#BP-8821</td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="text-sm font-bold">Lê Minh Tuấn</span>
                            <span class="text-xs text-[#8a8060]">tuanlm@email.com</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-[11px] font-bold rounded bg-blue-100 text-blue-700">Kỹ thuật</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-[#8a8060]">14:30 - 24/05/2024</td>
                    <td class="px-6 py-4">
                        <span class="flex items-center gap-1.5 px-2 py-1 text-[11px] font-bold rounded bg-red-100 text-red-700 w-fit">
                            <span class="size-1.5 rounded-full bg-red-700"></span>
                            Cao
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="size-6 rounded-full bg-gray-200 bg-cover" data-alt="Ảnh nhân viên phụ trách" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBkcEVxBZd5HQBBVkjJdbwfXVALIJ24RialVCjhDLvNmR7aj9CLCoa80aKx7s4AjZQSRRWSIYtfQkpGlDROlZbO9YwIPhWfQmwuzyt_0i-75XQhfAZc2MHjXi2eyTKaiq9Bi2x3tSFCoJ4BnazjJhj1d41dzc6Oxfb90LvakCaNe2ARaFzv7BWPO1y7xg9BRynzvQK3WcBYI1QYl0Th3EgsHGiwz6A10gj1miZvY2nYZdPpMF_vSbux_WIOifJPM3G2jgUQG_Vzjj4')"></div>
                            <span class="text-xs font-medium">Hoàng Nam</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <button class="p-2 text-primary hover:bg-primary/10 rounded-lg transition-colors" title="Xem &amp; Trả lời">
                                <span class="material-symbols-outlined text-[20px]">chat</span>
                            </button>
                            <button class="p-2 text-[#8a8060] hover:bg-[#f5f3f0] rounded-lg transition-colors" title="Chuyển tiếp">
                                <span class="material-symbols-outlined text-[20px]">forward</span>
                            </button>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-primary/5 transition-colors">
                    <td class="px-6 py-4 text-sm font-bold text-primary">#BP-8819</td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="text-sm font-bold">Nguyễn Thị Thảo</span>
                            <span class="text-xs text-[#8a8060]">thaon@email.com</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-[11px] font-bold rounded bg-orange-100 text-orange-700">Đơn hàng</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-[#8a8060]">11:20 - 24/05/2024</td>
                    <td class="px-6 py-4">
                        <span class="flex items-center gap-1.5 px-2 py-1 text-[11px] font-bold rounded bg-yellow-100 text-yellow-700 w-fit">
                            <span class="size-1.5 rounded-full bg-yellow-700"></span>
                            Trung bình
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="size-6 rounded-full bg-gray-200 bg-cover" data-alt="Ảnh nhân viên phụ trách" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBs8P9lfEm_hbnDiRbUhR8Uha3GuqSsyHd9edCkxtMczdOeo67Li_DDo3f00-szae-WP_W_H3Bb1BXGYfeRIDlqv1yTAMUKmYctrQrsArFFrCdlVkuZvafAXkCn7bBAO4xjj95H4Umv0Wmb_hDWMl6iBwOj6La6BO3FP2k8W3lR5L_NbbyaZyM9HKgEvc9UN86QQmgjlBAMkq99jqa8Ve2l3Yc_ehnaGkwRUhfNf-7rDLe2g_kkWbyLAfFIz71w8w80aEuCAN7coyc')"></div>
                            <span class="text-xs font-medium">Bích Ngọc</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <button class="p-2 text-primary hover:bg-primary/10 rounded-lg transition-colors" title="Xem &amp; Trả lời">
                                <span class="material-symbols-outlined text-[20px]">chat</span>
                            </button>
                            <button class="p-2 text-[#8a8060] hover:bg-[#f5f3f0] rounded-lg transition-colors" title="Chuyển tiếp">
                                <span class="material-symbols-outlined text-[20px]">forward</span>
                            </button>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-primary/5 transition-colors">
                    <td class="px-6 py-4 text-sm font-bold text-primary">#BP-8815</td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="text-sm font-bold">Trần Văn Hoàng</span>
                            <span class="text-xs text-[#8a8060]">hoangtv@email.com</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-[11px] font-bold rounded bg-purple-100 text-purple-700">Đổi trả</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-[#8a8060]">09:15 - 24/05/2024</td>
                    <td class="px-6 py-4">
                        <span class="flex items-center gap-1.5 px-2 py-1 text-[11px] font-bold rounded bg-gray-100 text-gray-700 w-fit">
                            <span class="size-1.5 rounded-full bg-gray-700"></span>
                            Thấp
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xs font-medium italic text-[#8a8060]">Chưa chỉ định</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <button class="bg-primary text-[#181611] px-3 py-1.5 rounded text-xs font-bold hover:bg-primary/90 transition-colors">
                                Nhận vé
                            </button>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-red-50 bg-red-50/30 transition-colors">
                    <td class="px-6 py-4 text-sm font-bold text-red-600">#BP-8810</td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="text-sm font-bold">Phạm Anh Thư</span>
                            <span class="text-xs text-[#8a8060]">thupa@email.com</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-[11px] font-bold rounded bg-red-600 text-white">Khiếu nại</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-[#8a8060]">Hôm qua</td>
                    <td class="px-6 py-4">
                        <span class="flex items-center gap-1.5 px-2 py-1 text-[11px] font-bold rounded bg-red-100 text-red-700 w-fit">
                            <span class="size-1.5 rounded-full bg-red-700"></span>
                            Cao
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="size-6 rounded-full bg-gray-200 bg-cover" data-alt="Ảnh nhân viên phụ trách" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuC-gXEf-PcURe8u42Mjo28T-DPcspyPzfMYHNrfT7gHB8rBrkyRBCT5HrvDcxltvch1LxtGiAcWEV7EvqsdQUoV3r-lyX5kPJ7O1hTv8wpcryXfmU3FyR7yGOQjR5Uvar8L7invM8OcFiCFTq7rDeVRDTvx-Yk1xAOTKMl23tMjWOl_B-qql-q5ORwayYx-gne27owVOkpXA6k0wsjpUuCHA21O6S-8HtmoBhB_Rwt0OsBP-53Bif5S7mru8bCh8qq7SCfAm6YkrEg')"></div>
                            <span class="text-xs font-medium">Trưởng phòng</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <button class="bg-[#181611] text-white px-4 py-1.5 rounded text-xs font-bold hover:opacity-90 transition-all flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm">priority_high</span>
                                Xử lý gấp
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
        <div class="px-6 py-4 bg-[#fcfbf9] border-t border-[#e6e3db] flex items-center justify-between">
            <p class="text-xs text-[#8a8060] font-medium">Hiển thị 1-10 của 128 yêu cầu</p>
            <div class="flex gap-1">
                <button class="p-1 rounded border border-[#e6e3db] hover:bg-white transition-colors disabled:opacity-50">
                    <span class="material-symbols-outlined text-lg leading-none">chevron_left</span>
                </button>
                <button class="px-2.5 py-1 text-xs font-bold rounded bg-primary text-[#181611]">1</button>
                <button class="px-2.5 py-1 text-xs font-bold rounded hover:bg-white transition-colors">2</button>
                <button class="px-2.5 py-1 text-xs font-bold rounded hover:bg-white transition-colors">3</button>
                <span class="px-1 text-xs text-[#8a8060]">...</span>
                <button class="px-2.5 py-1 text-xs font-bold rounded hover:bg-white transition-colors">13</button>
                <button class="p-1 rounded border border-[#e6e3db] hover:bg-white transition-colors">
                    <span class="material-symbols-outlined text-lg leading-none">chevron_right</span>
                </button>
            </div>
        </div>
    </div>

    <div class="mt-8 flex flex-wrap gap-8">
        <div class="flex-1 min-w-[300px]">
            <h3 class="text-lg font-bold mb-4">Phân bổ theo chủ đề</h3>
            <div class="space-y-3">
                <div class="space-y-1">
                    <div class="flex justify-between text-xs font-bold">
                        <span>Kỹ thuật</span>
                        <span>45%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-1.5">
                        <div class="bg-blue-500 h-1.5 rounded-full" style="width: 45%"></div>
                    </div>
                </div>
                <div class="space-y-1">
                    <div class="flex justify-between text-xs font-bold">
                        <span>Đơn hàng</span>
                        <span>30%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-1.5">
                        <div class="bg-orange-500 h-1.5 rounded-full" style="width: 30%"></div>
                    </div>
                </div>
                <div class="space-y-1">
                    <div class="flex justify-between text-xs font-bold">
                        <span>Đổi trả</span>
                        <span>25%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-1.5">
                        <div class="bg-purple-500 h-1.5 rounded-full" style="width: 25%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="w-72 bg-primary/10 rounded-xl p-6 border border-primary/20">
            <div class="flex items-center gap-3 mb-4">
                <span class="material-symbols-outlined text-primary text-3xl">emoji_events</span>
                <h4 class="font-black text-[#181611]">Top Agent</h4>
            </div>
            <div class="flex items-center gap-3 mb-3">
                <div class="size-10 rounded-full border-2 border-primary bg-cover" data-alt="Ảnh nhân viên xuất sắc" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBYDtoz5XFQE7GX1FXXQ2jx08YzWHerby-9Iddeg4DgmvCO7IP_iilCdFX_2ycKDo2zu0Lcq_pETUXd4xZvfN0Yci15imWpDDBT8R61Txrq2fP-Vxx5jAYmD_E9nJDxWj0zX0VOQ-BRqRLQrQtnfE4GVBHlUhWMrK93gA80MPV1WJK7oc36fdQ6uPS8OQSVU1hGvQk8UuThaJZAlLzBIqq4AyUy_KizJoxeTCPtXGNJ1YNx2ilIfL967ahK2LmybABcGoq3BgYhYCs')"></div>
                <div>
                    <p class="text-sm font-bold">Hoàng Nam</p>
                    <p class="text-[10px] text-[#8a8060]">48 vé đã xử lý / tuần</p>
                </div>
            </div>
            <p class="text-[11px] leading-relaxed italic text-[#8a8060]">Hoàng Nam đang có tỉ lệ hài lòng khách hàng cao nhất (4.95/5).</p>
        </div>
    </div>

    <div class="fixed bottom-6 right-6">
        <button class="size-14 bg-[#181611] text-white rounded-full shadow-xl flex items-center justify-center hover:scale-105 transition-transform">
            <span class="material-symbols-outlined text-2xl">support</span>
        </button>
    </div>
</div>
@endsection