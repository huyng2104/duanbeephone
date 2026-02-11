@extends('admin.layout')

@section('title', 'Quản lý Tìm kiếm & Hành vi AI Bee Phone')
@section('subtitle', 'Theo dõi xu hướng tìm kiếm và tối ưu hóa trải nghiệm cá nhân hóa bằng trí tuệ nhân tạo.')

@section('content')
<div class="flex flex-col gap-8">
    <div class="flex flex-wrap justify-between items-end gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="text-3xl font-black text-[#181611] tracking-tight">Quản lý Tìm kiếm &amp; Hành vi AI</h1>
            <p class="text-[#8a8060] text-base">Theo dõi xu hướng tìm kiếm và tối ưu hóa trải nghiệm cá nhân hóa bằng trí tuệ nhân tạo.</p>
        </div>
        <div class="flex gap-3">
            <button class="flex items-center gap-2 px-4 py-2 bg-white border border-[#e6e3db] rounded-lg text-sm font-bold text-[#181611] hover:bg-gray-50 transition-all">
                <span class="material-symbols-outlined text-xl">calendar_today</span>
                <span>7 ngày qua</span>
            </button>
            <button class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg text-sm font-bold shadow-lg shadow-primary/20 hover:scale-[1.02] transition-all">
                <span class="material-symbols-outlined text-xl">download</span>
                <span>Xuất báo cáo</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-xl border border-[#e6e3db] shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <p class="text-[#8a8060] text-sm font-medium">Tổng lượt tìm kiếm</p>
                <span class="p-2 bg-blue-50 text-blue-600 rounded-lg material-symbols-outlined text-xl">search</span>
            </div>
            <h3 class="text-2xl font-bold text-[#181611]">124.500</h3>
            <p class="text-[#078812] text-sm font-bold flex items-center gap-1 mt-2">
                <span class="material-symbols-outlined text-sm">trending_up</span> +15.2%
            </p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-[#e6e3db] shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <p class="text-[#8a8060] text-sm font-medium">Tỷ lệ chuyển đổi</p>
                <span class="p-2 bg-green-50 text-green-600 rounded-lg material-symbols-outlined text-xl">shopping_cart</span>
            </div>
            <h3 class="text-2xl font-bold text-[#181611]">12.5%</h3>
            <p class="text-[#e71408] text-sm font-bold flex items-center gap-1 mt-2">
                <span class="material-symbols-outlined text-sm">trending_down</span> -2.1%
            </p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-[#e6e3db] shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <p class="text-[#8a8060] text-sm font-medium">CTR Gợi ý AI</p>
                <span class="p-2 bg-primary/20 text-primary rounded-lg material-symbols-outlined text-xl">ads_click</span>
            </div>
            <h3 class="text-2xl font-bold text-[#181611]">8.2%</h3>
            <p class="text-[#078812] text-sm font-bold flex items-center gap-1 mt-2">
                <span class="material-symbols-outlined text-sm">trending_up</span> +4.5%
            </p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-[#e6e3db] shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <p class="text-[#8a8060] text-sm font-medium">Search Không kết quả</p>
                <span class="p-2 bg-red-50 text-red-600 rounded-lg material-symbols-outlined text-xl">search_off</span>
            </div>
            <h3 class="text-2xl font-bold text-[#181611]">450</h3>
            <p class="text-[#078812] text-sm font-bold flex items-center gap-1 mt-2">
                <span class="material-symbols-outlined text-sm">trending_down</span> -10.8%
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <div class="xl:col-span-2 space-y-8">
            <div class="bg-white rounded-xl border border-[#e6e3db] shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-[#e6e3db] flex justify-between items-center">
                    <h2 class="text-lg font-bold text-[#181611] flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">cloud</span> Đám mây từ khóa
                    </h2>
                    <button class="text-primary text-sm font-bold hover:underline">Chi tiết</button>
                </div>
                <div class="p-10 flex flex-wrap items-center justify-center gap-x-8 gap-y-4 min-h-[250px] bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary/5 to-transparent">
                    <span class="text-[2.5rem] text-primary font-extrabold">iPhone 15 Pro Max</span>
                    <span class="text-[1.8rem] text-[#181611] font-bold opacity-90">Samsung S24 Ultra</span>
                    <span class="text-[1.5rem] text-[#181611] font-semibold opacity-80">Xiaomi 14</span>
                    <span class="text-[1.2rem] text-[#8a8060] font-medium">Sạc dự phòng 20W</span>
                    <span class="text-base text-[#8a8060] font-normal opacity-70">Tai nghe Bluetooth</span>
                    <span class="text-base text-[#8a8060] font-normal opacity-70">Ốp lưng iPhone</span>
                    <span class="text-base text-[#8a8060] font-normal opacity-70">Macbook Air M3</span>
                    <span class="text-base text-[#8a8060] font-normal opacity-70">Google Pixel 8</span>
                    <span class="text-base text-[#8a8060] font-normal opacity-70">iPad Pro M2</span>
                    <span class="text-base text-[#8a8060] font-normal opacity-70">Apple Watch Ultra</span>
                    <span class="text-base text-[#8a8060] font-normal opacity-70">Cáp Lightning</span>
                    <span class="text-base text-[#8a8060] font-normal opacity-70">Trả góp 0%</span>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-[#e6e3db] shadow-sm">
                <div class="px-6 py-4 border-b border-[#e6e3db]">
                    <h2 class="text-lg font-bold text-[#181611]">Top 10 Từ khóa &amp; Tỷ lệ chuyển đổi</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-[#f5f3f0] text-[#8a8060] text-xs uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3 font-bold">Từ khóa</th>
                                <th class="px-6 py-3 font-bold text-center">Lượt tìm</th>
                                <th class="px-6 py-3 font-bold">Tỷ lệ CVR</th>
                                <th class="px-6 py-3 font-bold">Xu hướng</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#e6e3db]">
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm font-bold text-[#181611]">iPhone 15 Pro Max</td>
                                <td class="px-6 py-4 text-sm text-center">45,210</td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex items-center gap-2">
                                        <div class="w-24 bg-gray-200 rounded-full h-1.5">
                                            <div class="bg-primary h-1.5 rounded-full" style="width: 75%"></div>
                                        </div>
                                        <span class="font-bold">18.5%</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-green-600">
                                    <span class="material-symbols-outlined">trending_up</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm font-bold text-[#181611]">Samsung S24 Ultra</td>
                                <td class="px-6 py-4 text-sm text-center">32,150</td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex items-center gap-2">
                                        <div class="w-24 bg-gray-200 rounded-full h-1.5">
                                            <div class="bg-primary h-1.5 rounded-full" style="width: 62%"></div>
                                        </div>
                                        <span class="font-bold">15.2%</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-green-600">
                                    <span class="material-symbols-outlined">trending_up</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm font-bold text-[#181611]">Macbook M3</td>
                                <td class="px-6 py-4 text-sm text-center">18,400</td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex items-center gap-2">
                                        <div class="w-24 bg-gray-200 rounded-full h-1.5">
                                            <div class="bg-primary h-1.5 rounded-full" style="width: 45%"></div>
                                        </div>
                                        <span class="font-bold">9.8%</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-red-500">
                                    <span class="material-symbols-outlined">trending_down</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-[#e6e3db] shadow-sm p-6">
                <h2 class="text-lg font-bold text-[#181611] mb-6">Luồng hành vi người dùng (User Flow)</h2>
                <div class="relative h-64 w-full bg-[#f8f8f5] rounded-xl flex items-center justify-around border border-dashed border-[#e6e3db]">
                    <div class="flex flex-col items-center gap-2">
                        <div class="w-32 h-16 bg-blue-100 border border-blue-200 rounded-lg flex items-center justify-center text-xs font-bold text-blue-800">Trang chủ</div>
                        <span class="text-[10px] text-[#8a8060]">100% Traffic</span>
                    </div>
                    <div class="flex flex-col items-center gap-2 relative">
                        <span class="material-symbols-outlined absolute -left-16 top-6 text-gray-300">arrow_forward</span>
                        <div class="w-32 h-16 bg-primary/20 border border-primary/40 rounded-lg flex items-center justify-center text-xs font-bold text-primary">Tìm kiếm AI</div>
                        <span class="text-[10px] text-[#8a8060]">65% Users</span>
                    </div>
                    <div class="flex flex-col items-center gap-2 relative">
                        <span class="material-symbols-outlined absolute -left-16 top-6 text-gray-300">arrow_forward</span>
                        <div class="w-32 h-16 bg-green-100 border border-green-200 rounded-lg flex items-center justify-center text-xs font-bold text-green-800">Chi tiết sản phẩm</div>
                        <span class="text-[10px] text-[#8a8060]">25% Users</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-8">
            <div class="bg-white rounded-xl border border-[#e6e3db] shadow-sm p-6">
                <div class="flex items-center gap-2 mb-6">
                    <span class="material-symbols-outlined text-primary">tune</span>
                    <h2 class="text-lg font-bold text-[#181611]">Cấu hình Gợi ý AI</h2>
                </div>
                <div class="space-y-6">
                    <div>
                        <div class="flex justify-between text-sm font-bold text-[#181611] mb-2">
                            <span>Ưu tiên Hàng tồn</span>
                            <span class="text-primary">45%</span>
                        </div>
                        <input class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-primary" type="range" value="45" />
                    </div>
                    <div>
                        <div class="flex justify-between text-sm font-bold text-[#181611] mb-2">
                            <span>Ưu tiên Hàng mới</span>
                            <span class="text-primary">30%</span>
                        </div>
                        <input class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-primary" type="range" value="30" />
                    </div>
                    <div>
                        <div class="flex justify-between text-sm font-bold text-[#181611] mb-2">
                            <span>Ưu tiên Bán chạy</span>
                            <span class="text-primary">25%</span>
                        </div>
                        <input class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-primary" type="range" value="25" />
                    </div>
                    <div class="pt-4 border-t border-[#e6e3db]">
                        <button class="w-full py-3 bg-primary text-white font-bold rounded-lg shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined">restart_alt</span>
                            Re-train AI Model
                        </button>
                        <p class="text-center text-[11px] text-[#8a8060] mt-3 italic">Quá trình train mất khoảng 10-15 phút.</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-[#e6e3db] shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-[#e6e3db]">
                    <h2 class="text-lg font-bold text-[#181611]">Gợi ý Hiệu quả nhất</h2>
                </div>
                <div class="p-4 space-y-4">
                    <div class="flex items-center gap-4">
                        <div class="size-12 rounded bg-cover bg-center bg-gray-100" data-alt="iPhone 15 Pro" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAfmSzLBLB7T3XIVeBAM3Nqa9DpSCXGuboZuU7Do0r9EeldBcCK46ynJOXzUL-h4Eq_CemsAWOj_9Tz4121jrmPou-VsuQZCHiYJ-GFA9s5R_s48_EzT3Tc6FXL36ywwnih80ZNK0wqjVvfZiVY80p4oRay1tXzJGL3FB7hxVqJQFSFzXYIe0ZJopDYtN_-mgvP_K1dz8ZUmC86XEgtzc97k6E6y6H_JQhEQdyqqjDzu6MANVqXDJ2UpQwwe11aZ2jcjAMw0nAx-sU")'></div>
                        <div class="flex-1">
                            <p class="text-sm font-bold text-[#181611]">iPhone 15 Pro Max</p>
                            <p class="text-xs text-[#8a8060]">CTR: 12.4%</p>
                        </div>
                        <span class="text-green-600 material-symbols-outlined">arrow_upward</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="size-12 rounded bg-cover bg-center bg-gray-100" data-alt="Samsung S24" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBzAloyj8ze57mH6qx-n9eaB4pZIIVfCqFKge910ODTLzwTzVgfmDVlsKuliWQxR9p4c38uz3PtvPT5Bgh4vn0xjGMBScXIljd8WO96rARKmagMGkgs3D_QKYFHZGzrWRDZ7G64helmiDAGlcyU5Z4uAMAlJuskcLakN6-81Lj4GTD1HsGp0ClDmd7wfp5W9fGPjSIm6l2HCK91d71NZJCj8XKJ-uom9VOz6C-_VidwUT7DbhhaV5v3AKK5HSa1U-aDDnFKIr1rlFY")'></div>
                        <div class="flex-1">
                            <p class="text-sm font-bold text-[#181611]">Samsung S24 Ultra</p>
                            <p class="text-xs text-[#8a8060]">CTR: 10.1%</p>
                        </div>
                        <span class="text-green-600 material-symbols-outlined">arrow_upward</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="size-12 rounded bg-cover bg-center bg-gray-100" data-alt="iPad Pro" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuA7_p57hyqg_zL60tQlgPO9EsaMczkWFjHD2Ms1gmWgp8DqpORHq5RvpleM8ZFi8JdWl0kh8t7RXHi3BuZvMcWiC-txDvfWiVK1idxl0AZaCDtHeeuBSkmvdN6EeZwtE7MB6l1G_njX9i3b_RvY5aJeRYZnEvae5mslnAfYmYIceWjTZ3nH1JxHvqKkWEzaEi-XwcLMf5ApTkUxR3kTktbUh3H-MXkRIUSn0kJYX1-ltK6Q-0eaxVyAv45mdL10AXxJJwiWEA9DZSE")'></div>
                        <div class="flex-1">
                            <p class="text-sm font-bold text-[#181611]">iPad Pro M2</p>
                            <p class="text-xs text-[#8a8060]">CTR: 8.7%</p>
                        </div>
                        <span class="text-red-600 material-symbols-outlined">arrow_downward</span>
                    </div>
                </div>
            </div>

            <div class="bg-[#181611] rounded-xl border border-gray-800 shadow-xl p-6 text-white">
                <h2 class="text-lg font-bold flex items-center gap-2 mb-4">
                    <span class="material-symbols-outlined text-red-500">warning</span> Từ khóa không kết quả
                </h2>
                <div class="space-y-3">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-400">"iPhone 16 leak"</span>
                        <span class="font-bold text-primary">1,240 lượt</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-400">"Pin dự phòng 100W"</span>
                        <span class="font-bold text-primary">850 lượt</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-400">"Kính thực tế ảo"</span>
                        <span class="font-bold text-primary">420 lượt</span>
                    </div>
                    <button class="mt-4 w-full py-2 border border-gray-600 rounded-lg text-xs font-bold hover:bg-gray-800 transition-colors">Bổ sung SEO / Sản phẩm</button>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-[#e6e3db] shadow-sm p-6">
        <h2 class="text-lg font-bold text-[#181611] mb-6">Báo cáo Tương tác: Gợi ý cho bạn</h2>
        <div class="flex items-end gap-2 h-48 w-full">
            <div class="flex-1 bg-primary/20 hover:bg-primary transition-all rounded-t-lg h-[40%]" title="Thứ 2: 1,200 clicks"></div>
            <div class="flex-1 bg-primary/20 hover:bg-primary transition-all rounded-t-lg h-[55%]" title="Thứ 3: 1,800 clicks"></div>
            <div class="flex-1 bg-primary/20 hover:bg-primary transition-all rounded-t-lg h-[80%]" title="Thứ 4: 2,400 clicks"></div>
            <div class="flex-1 bg-primary/20 hover:bg-primary transition-all rounded-t-lg h-[65%]" title="Thứ 5: 2,100 clicks"></div>
            <div class="flex-1 bg-primary/20 hover:bg-primary transition-all rounded-t-lg h-[90%]" title="Thứ 6: 2,900 clicks"></div>
            <div class="flex-1 bg-primary/40 hover:bg-primary transition-all rounded-t-lg h-[100%]" title="Thứ 7: 3,200 clicks"></div>
            <div class="flex-1 bg-primary/40 hover:bg-primary transition-all rounded-t-lg h-[85%]" title="Chủ nhật: 2,600 clicks"></div>
        </div>
        <div class="flex justify-between mt-2 text-[10px] font-bold text-[#8a8060] px-1 uppercase tracking-tighter">
            <span>T2</span><span>T3</span><span>T4</span><span>T5</span><span>T6</span><span>T7</span><span>CN</span>
        </div>
    </div>
</div>
@endsection