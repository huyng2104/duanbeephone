@extends('admin.layout')

@section('title', 'Cài đặt hệ thống')
@section('subtitle', 'Quản lý cài đặt chung của hệ thống')

@section('content')
<div class="max-w-[1100px] w-full flex flex-col gap-6 mx-auto">
    <div class="flex flex-wrap justify-between gap-3 items-end">
        <div class="flex flex-col gap-2">
            <p class="text-[#181611] text-4xl font-black leading-tight tracking-[-0.033em]">Cài đặt hệ thống</p>
            <p class="text-[#8a8060] text-base font-normal">Quản lý cấu hình thương hiệu, vận chuyển, AI và các thông báo hệ thống.</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-slate-100">
        <div class="flex border-b border-slate-100 px-6 gap-8">
            <a class="flex items-center gap-2 border-b-[3px] border-primary text-[#181611] pb-4 pt-5" href="#">
                <span class="material-symbols-outlined text-lg">storefront</span>
                <p class="text-sm font-bold tracking-wide">Thương hiệu</p>
            </a>
            <a class="flex items-center gap-2 border-b-[3px] border-transparent text-[#8a8060] pb-4 pt-5 hover:text-primary transition-colors" href="#">
                <span class="material-symbols-outlined text-lg">local_shipping</span>
                <p class="text-sm font-bold tracking-wide">Vận chuyển</p>
            </a>
            <a class="flex items-center gap-2 border-b-[3px] border-transparent text-[#8a8060] pb-4 pt-5 hover:text-primary transition-colors" href="#">
                <span class="material-symbols-outlined text-lg">psychology</span>
                <p class="text-sm font-bold tracking-wide">Cấu hình AI</p>
            </a>
            <a class="flex items-center gap-2 border-b-[3px] border-transparent text-[#8a8060] pb-4 pt-5 hover:text-primary transition-colors" href="#">
                <span class="material-symbols-outlined text-lg">mail</span>
                <p class="text-sm font-bold tracking-wide">Email</p>
            </a>
        </div>

        <div class="p-8 flex flex-col gap-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="flex flex-col gap-6">
                    <div class="flex flex-col gap-1">
                        <h3 class="text-lg font-bold text-[#181611]">Thông tin cơ bản</h3>
                        <p class="text-sm text-[#8a8060]">Cập nhật tên và các thông tin liên hệ chính thức của hệ thống Bee Phone.</p>
                    </div>
                    <div class="grid gap-4">
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-semibold text-[#181611]">Tên thương hiệu</label>
                            <input class="rounded-lg border-slate-200 focus:border-primary focus:ring-primary bg-slate-50" type="text" value="Bee Phone - Hệ thống bán lẻ điện thoại" />
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-semibold text-[#181611]">Email hệ thống</label>
                            <input class="rounded-lg border-slate-200 focus:border-primary focus:ring-primary bg-slate-50" type="email" value="contact@beephone.vn" />
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-semibold text-[#181611]">Hotline</label>
                                <input class="rounded-lg border-slate-200 focus:border-primary focus:ring-primary bg-slate-50" type="text" value="1900 1234" />
                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-semibold text-[#181611]">Mã số thuế</label>
                                <input class="rounded-lg border-slate-200 focus:border-primary focus:ring-primary bg-slate-50" type="text" value="0102345678" />
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-semibold text-[#181611]">Địa chỉ văn phòng</label>
                            <textarea class="rounded-lg border-slate-200 focus:border-primary focus:ring-primary bg-slate-50" rows="2">123 Đường Láng, Đống Đa, Hà Nội</textarea>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-6">
                    <div class="flex flex-col gap-1">
                        <h3 class="text-lg font-bold text-[#181611]">Tài nguyên hình ảnh</h3>
                        <p class="text-sm text-[#8a8060]">Quản lý logo và biểu tượng nhận diện trên các nền tảng.</p>
                    </div>
                    <div class="space-y-6">
                        <div class="flex gap-4 p-4 border border-dashed border-slate-300 rounded-xl items-center bg-slate-50/50">
                            <div class="size-20 rounded-lg bg-white border border-slate-200 flex items-center justify-center overflow-hidden" data-alt="Brand logo light mode" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCGAeO82-QgNhhF8Dd_sQHZDADc5oK8P-cqeC7x6n6d3jGUyKQDuYSDJwT2bVbi1lHj3cKKvvph9wOFoddORnI1D0nWdTRSCw0saLs5--Qs8I2RIPYm2M0QkqUhPMhqTCS-cVFbLNQQtjGy5AifliWPiCtUUDpKquemnGxv2RQnYmivFhZR9Hzb31xi_no3XQKa29CoQKwFRpLAmA3PSUHNYYtzquFrBPoUmvrRjYHXvJ4DdBpxp1N-tUxInBP0x5JDWGh7e_giObc'); background-size: cover;"></div>
                            <div class="flex-1">
                                <p class="text-sm font-bold">Logo (Light Mode)</p>
                                <p class="text-xs text-[#8a8060] mt-1">PNG, SVG tối đa 2MB. Khuyên dùng 200x60px.</p>
                                <button class="mt-2 text-xs font-bold text-primary flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">upload</span> Thay đổi logo
                                </button>
                            </div>
                        </div>
                        <div class="flex gap-4 p-4 border border-dashed border-slate-300 rounded-xl items-center bg-slate-900">
                            <div class="size-20 rounded-lg bg-slate-800 border border-slate-700 flex items-center justify-center overflow-hidden" data-alt="Brand logo dark mode" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuB4YL_pAzgBTxULqT1azTqtqjNOQnvqhol7f4xK-1vPct8uoT0x8pYK2fhhotm5Nt42-7v2bNxEEAyWjOUxBDhmaMVSXaB2NGKTI2TgGggggWN3xDhCHDHhIXb883LkuxAdU8CPghSRynzKM12MPGZwBG9mcugVXTj88WQ9akE_xzvibtc-GlxRqTF8ZEjKn_aS-AGdHXdPDXf3W5_AnDb2j_uSiiSBuXO7eIeWMZHQpiBhrAa0LxHLEbPhk0F3z6JJ_DWaxiWU2xc'); background-size: cover;"></div>
                            <div class="flex-1">
                                <p class="text-sm font-bold text-white">Logo (Dark Mode)</p>
                                <p class="text-xs text-slate-400 mt-1">Sử dụng cho giao diện nền tối.</p>
                                <button class="mt-2 text-xs font-bold text-primary flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">upload</span> Thay đổi logo
                                </button>
                            </div>
                        </div>
                        <div class="flex gap-4 p-4 border border-dashed border-slate-300 rounded-xl items-center bg-slate-50/50">
                            <div class="size-12 rounded-lg bg-white border border-slate-200 flex items-center justify-center" data-alt="Website favicon" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuA4Z2xvOnvuutuqjSMux26uU7OUSIna6BF70JD2eJqAZtEbfVC2ECv0uGMcw2IZdral56FvUUNmIK_MqxtAVa8_laxFxWD1S4-mPTf37sGXGjyRnhwoenSfT_RSLhjRgCYchGUPKLk0b4tQ7p3_bek0VwWsblaHrc_6fCTFChAGCdYdYCcghywVOpK6EBS46TC_tXzGMpawV0NDYB9dZV5EDd8ohV1pLuq72TaCL-cWzM6-XUuVSIpQpNS7qZzrPxHfTxZmLWnowYc'); background-size: cover;"></div>
                            <div class="flex-1">
                                <p class="text-sm font-bold">Favicon</p>
                                <p class="text-xs text-[#8a8060]">Biểu tượng hiển thị trên trình duyệt (32x32px).</p>
                            </div>
                            <button class="text-xs font-bold text-primary">Tải lên</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="h-px bg-slate-100 w-full"></div>

            <div class="flex flex-col gap-4">
                <h3 class="text-lg font-bold text-[#181611]">Mạng xã hội</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg border border-slate-200">
                        <div class="size-8 bg-blue-600 rounded-md flex items-center justify-center text-white">
                            <span class="material-symbols-outlined text-lg">social_leaderboard</span>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs font-bold">Facebook</p>
                            <input class="w-full bg-transparent border-none p-0 text-sm text-blue-600 focus:ring-0" type="text" value="fb.com/beephone" />
                        </div>
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg border border-slate-200">
                        <div class="size-8 bg-pink-600 rounded-md flex items-center justify-center text-white">
                            <span class="material-symbols-outlined text-lg">photo_camera</span>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs font-bold">Instagram</p>
                            <input class="w-full bg-transparent border-none p-0 text-sm text-pink-600 focus:ring-0" type="text" value="@beephone_vn" />
                        </div>
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg border border-slate-200">
                        <div class="size-8 bg-red-600 rounded-md flex items-center justify-center text-white">
                            <span class="material-symbols-outlined text-lg">play_circle</span>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs font-bold">YouTube</p>
                            <input class="w-full bg-transparent border-none p-0 text-sm text-red-600 focus:ring-0" type="text" value="youtube.com/beephone" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-col gap-4 mt-4">
        <h2 class="text-[#181611] text-[22px] font-bold leading-tight tracking-[-0.015em] px-4">Tình trạng kết nối hệ thống</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 px-4">
            <div class="p-5 flex flex-col gap-4 rounded-xl shadow-[0_0_4px_rgba(0,0,0,0.1)] bg-white border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-green-500">local_shipping</span>
                        <p class="text-[#181611] text-lg font-bold leading-tight">Vận chuyển</p>
                    </div>
                    <span class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">Đã kết nối</span>
                </div>
                <p class="text-[#8a8060] text-sm font-normal">Đã tích hợp API Giao Hàng Nhanh và Viettel Post thành công.</p>
                <a class="text-primary text-xs font-bold hover:underline" href="#">Quản lý API Keys →</a>
            </div>
            <div class="p-5 flex flex-col gap-4 rounded-xl shadow-[0_0_4px_rgba(0,0,0,0.1)] bg-white border-l-4 border-primary">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-primary">bolt</span>
                        <p class="text-[#181611] text-lg font-bold leading-tight">AI Gợi ý</p>
                    </div>
                    <span class="bg-primary/20 text-primary text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">Đang bật</span>
                </div>
                <p class="text-[#8a8060] text-sm font-normal">Thuật toán: Dựa trên lịch sử xem và sản phẩm bán chạy.</p>
                <a class="text-primary text-xs font-bold hover:underline" href="#">Chỉnh sửa logic →</a>
            </div>
            <div class="p-5 flex flex-col gap-4 rounded-xl shadow-[0_0_4px_rgba(0,0,0,0.1)] bg-white border-l-4 border-slate-300">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-slate-400">mark_email_unread</span>
                        <p class="text-[#181611] text-lg font-bold leading-tight">Email Auto</p>
                    </div>
                    <span class="bg-slate-100 text-slate-500 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">Hoạt động</span>
                </div>
                <p class="text-[#8a8060] text-sm font-normal">3/3 mẫu email đã được thiết lập (Xác nhận đơn, Quên MK...).</p>
                <a class="text-primary text-xs font-bold hover:underline" href="#">Chỉnh sửa mẫu →</a>
            </div>
        </div>
    </div>

    <div class="mt-8 flex justify-end gap-3 px-4 pb-12">
        <button class="px-6 py-2.5 rounded-lg border border-slate-200 bg-white text-sm font-bold text-slate-600 hover:bg-slate-50">Hủy bỏ</button>
        <button class="px-8 py-2.5 rounded-lg bg-primary text-black text-sm font-bold shadow-md hover:shadow-lg transition-all active:scale-95">Lưu tất cả thay đổi</button>
    </div>
</div>

<div class="fixed top-0 right-0 -z-10 w-1/3 h-1/2 opacity-20 pointer-events-none bg-gradient-to-bl from-primary/30 to-transparent"></div>
@endsection