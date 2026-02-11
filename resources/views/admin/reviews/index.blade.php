@extends('admin.layout')

@section('title', 'Quản lý đánh giá')
@section('subtitle', 'Danh sách đánh giá sản phẩm từ khách hàng')

@section('content')
<div class="flex flex-wrap justify-between items-end gap-4 mb-8">
    <div class="flex flex-col gap-2">
        <h1 class="text-[#181611] text-3xl font-black tracking-tight">Quản lý đánh giá khách hàng</h1>
        <p class="text-[#8a8060] text-sm">Theo dõi, kiểm duyệt và phản hồi đánh giá sản phẩm từ người dùng hệ thống Bee Phone</p>
    </div>
    <button class="flex items-center gap-2 px-5 py-2.5 bg-white border border-[#e6e3db] rounded-lg text-sm font-bold hover:bg-gray-50 transition-colors">
        <span class="material-symbols-outlined text-lg">download</span>
        Xuất báo cáo (CSV)
    </button>
</div>

<div class="mb-8">
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 rounded-xl border-l-4 border-red-500 bg-white p-6 shadow-sm">
        <div class="flex gap-4">
            <div class="bg-red-50 p-3 rounded-full flex items-center justify-center">
                <span class="material-symbols-outlined text-red-500">warning</span>
            </div>
            <div class="flex flex-col gap-1">
                <p class="text-red-700 text-lg font-bold leading-tight flex items-center gap-2">
                    Báo cáo AI: Cảnh báo chất lượng kho hàng
                    <span class="inline-block px-2 py-0.5 bg-red-100 text-red-600 text-[10px] rounded uppercase font-bold tracking-wider">Ưu tiên cao</span>
                </p>
                <p class="text-[#8a8060] text-sm leading-normal max-w-2xl">
                    Phát hiện <strong>5 sản phẩm</strong> có tỉ lệ đánh giá thấp liên tục (dưới 3 sao) trong 30 ngày qua. Hệ thống khuyến nghị kiểm tra lại chất lượng lô hàng hiện tại.
                </p>
            </div>
        </div>
        <button class="whitespace-nowrap px-6 py-2.5 bg-primary text-[#181611] rounded-lg text-sm font-bold hover:opacity-90 transition-opacity flex items-center gap-2 shadow-sm">
            Xem danh sách chi tiết
            <span class="material-symbols-outlined text-sm">arrow_forward</span>
        </button>
    </div>
</div>

<div class="bg-white rounded-xl border border-[#e6e3db] p-5 mb-8 shadow-sm">
    <div class="flex flex-col lg:flex-row gap-4">
        <div class="flex-1 relative">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#8a8060]">search</span>
            <input class="w-full pl-10 pr-4 py-2.5 bg-[#f5f3f0] border-none rounded-lg focus:ring-2 focus:ring-primary text-sm" placeholder="Tìm kiếm theo sản phẩm, mã đơn hàng, hoặc tên khách hàng..." type="text" />
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <span class="text-xs font-bold text-[#8a8060] uppercase tracking-wider mr-2">Xếp hạng:</span>
            <button class="h-9 px-4 rounded-full bg-primary text-[#181611] text-xs font-bold shadow-sm">Tất cả</button>
            <button class="h-9 px-4 rounded-full bg-[#f5f3f0] hover:bg-gray-200 text-[#181611] text-xs font-bold flex items-center gap-1">5 <span class="material-symbols-outlined text-[14px] fill-icon text-primary">star</span></button>
            <button class="h-9 px-4 rounded-full bg-[#f5f3f0] hover:bg-gray-200 text-[#181611] text-xs font-bold flex items-center gap-1">4 <span class="material-symbols-outlined text-[14px] fill-icon text-primary">star</span></button>
            <button class="h-9 px-4 rounded-full bg-[#f5f3f0] hover:bg-gray-200 text-[#181611] text-xs font-bold flex items-center gap-1">3 <span class="material-symbols-outlined text-[14px] fill-icon text-primary">star</span></button>
            <button class="h-9 px-4 rounded-full bg-[#f5f3f0] hover:bg-gray-200 text-[#181611] text-xs font-bold flex items-center gap-1">1-2 <span class="material-symbols-outlined text-[14px] fill-icon text-primary">star</span></button>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs font-bold text-[#8a8060] uppercase tracking-wider mr-2">Trạng thái:</span>
            <select class="h-9 py-0 pl-3 pr-8 rounded-lg bg-[#f5f3f0] border-none text-xs font-bold focus:ring-2 focus:ring-primary">
                <option>Mọi trạng thái</option>
                <option>Chờ duyệt</option>
                <option>Đã duyệt</option>
                <option>Đã ẩn</option>
            </select>
        </div>
    </div>
</div>

<div class="flex flex-col gap-6">
    <div class="bg-white rounded-xl border border-red-200 overflow-hidden shadow-sm relative">
        <div class="absolute top-0 right-0 bg-red-500 text-white text-[10px] font-black px-3 py-1 rounded-bl-lg uppercase tracking-widest">Cần xử lý gấp</div>
        <div class="p-6">
            <div class="flex flex-col md:flex-row gap-6">
                <div class="w-full md:w-64 flex-shrink-0">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-full bg-gray-200 bg-cover bg-center" data-alt="Customer avatar" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuD2PUC-R2KQTcmf9SeqyNtjD73c9hcOm4x21TZL0qJ1DUPxCJCYFSRH0BMvaYaMi3_IhDNeNHzD9p0B7mLKQHKcHmgeN6xE9KnBjy1v0Kw2-v7vtFGc9VF5Xy8Y97wJX81qmp6iE28eYpLu0Z-M0o60UZNCbZZTgZYmiqhm4rmbBDqNlqJEZzQq6oHJkSAb7vLCwlZZuv73b0TSKr6p_3y70Y3ZR-HUVcfF9oWOFSSnTtkeq3NhPQSBmOCM-mIMYylHXG-rqxgiqOA");'></div>
                        <div>
                            <h4 class="text-sm font-bold text-[#181611]">Trần Hoàng Nam</h4>
                            <p class="text-xs text-[#8a8060]">Mua ngày: 12/10/2023</p>
                        </div>
                    </div>
                    <div class="bg-[#f5f3f0] p-3 rounded-lg">
                        <p class="text-[10px] font-bold text-[#8a8060] uppercase mb-1">Sản phẩm</p>
                        <p class="text-sm font-bold text-[#181611] line-clamp-1">iPhone 15 Pro Max</p>
                        <p class="text-xs text-[#8a8060]">Titan Tự Nhiên, 256GB</p>
                    </div>
                </div>
                <div class="flex-1 flex flex-col gap-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-0.5">
                            <span class="material-symbols-outlined text-primary fill-icon">star</span>
                            <span class="material-symbols-outlined text-primary fill-icon">star</span>
                            <span class="material-symbols-outlined text-gray-300">star</span>
                            <span class="material-symbols-outlined text-gray-300">star</span>
                            <span class="material-symbols-outlined text-gray-300">star</span>
                            <span class="ml-2 text-sm font-bold text-red-500">2.0 / 5.0</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 bg-yellow-100 text-yellow-700 text-[10px] font-bold rounded-full uppercase">Chờ duyệt</span>
                            <span class="text-xs text-[#8a8060]">#ORD-99821</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-[#181611] leading-relaxed">
                            "Máy dùng khá nóng khi sạc, đặc biệt là phần khung titan. Pin tụt nhanh hơn mong đợi đối với một chiếc máy mới. Thất vọng về trải nghiệm lần này dù đã ủng hộ Bee Phone nhiều lần."
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <div class="w-20 h-20 rounded-lg bg-cover bg-center border border-gray-200 cursor-zoom-in" data-alt="Review photo 1" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAg_SA0VBfoBhe-NIjOKLT68JhDdCrV5K2FHggQdyHzilDdQDiw0yOEn0BUS73mflaQi1xq471iQ8_ncbfXiSYGhzL-OlxCyY38DT3SwHmqhD1UAhTIyZEi6q4eaPrVkBDdO02Jc0DRMyIff1IPjaulqlKuweeyiaw3mPgkxOxubvfMtWKjJU9tI27WQfB1-l3XZ2jNvex8K2QG3DMSNOkLNRLu7tCVOz_56_OiaprS_YNNk4WPePK5PzFGeSpojp4WjrGSOfLFx5w");'></div>
                        <div class="w-20 h-20 rounded-lg bg-cover bg-center border border-gray-200 cursor-zoom-in" data-alt="Review photo 2" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAEH5Gz8sVkXnbhfWniPKS3N2_Y3sZENJLiFdroc0m4FFW5GEbbJxmYbnXg1FPEx-fY9J0q8ct_utyXVD4i2oPYYKVponSPbJcHNviEK4TGnCjfLXjt2IAdTri-obciz-xVt94XmrIO77fQM2FnfTA1ePKPqwv_HVWPtdSCTPQkGL5JkuRJAn5CAS-8i1mnOto3xKPoVBtJSqQrBUuxq9-4eqtZL86z8x62ZDzpGNIGoUv7C8L4RW0T_co11EHCW-1hDcR0sDLVA1M");'></div>
                    </div>
                    <div class="mt-2 bg-[#f8f8f5] p-4 rounded-xl border border-dashed border-[#e6e3db]">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="px-2 py-0.5 bg-primary text-[#181611] text-[10px] font-black rounded uppercase">Phản hồi từ Bee Phone</span>
                        </div>
                        <textarea class="w-full p-3 bg-white border border-[#e6e3db] rounded-lg text-sm focus:ring-primary focus:border-primary min-h-[80px]" placeholder="Chào anh Nam, Bee Phone rất tiếc về trải nghiệm của anh..."></textarea>
                        <div class="flex justify-end mt-3 gap-2">
                            <button class="px-4 py-2 text-xs font-bold text-[#8a8060] hover:text-[#181611]">Lưu nháp</button>
                            <button class="px-5 py-2 bg-primary text-[#181611] text-xs font-bold rounded-lg shadow-sm hover:opacity-90">Gửi phản hồi &amp; Duyệt</button>
                        </div>
                    </div>
                </div>
                <div class="w-full md:w-32 flex flex-col gap-2 border-t md:border-t-0 md:border-l border-[#e6e3db] pt-4 md:pt-0 md:pl-6">
                    <button class="flex items-center justify-between w-full px-3 py-2 bg-green-50 hover:bg-green-100 text-green-700 rounded-lg transition-colors group">
                        <span class="text-xs font-bold uppercase">Duyệt</span>
                        <span class="material-symbols-outlined text-lg">check_circle</span>
                    </button>
                    <button class="flex items-center justify-between w-full px-3 py-2 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-lg transition-colors">
                        <span class="text-xs font-bold uppercase">Ẩn</span>
                        <span class="material-symbols-outlined text-lg">visibility_off</span>
                    </button>
                    <button class="flex items-center justify-between w-full px-3 py-2 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition-colors">
                        <span class="text-xs font-bold uppercase">Xóa</span>
                        <span class="material-symbols-outlined text-lg">delete</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-[#e6e3db] overflow-hidden shadow-sm">
        <div class="p-6">
            <div class="flex flex-col md:flex-row gap-6">
                <div class="w-full md:w-64 flex-shrink-0">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-full bg-gray-200 bg-cover bg-center" data-alt="Customer avatar woman" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBrt9lSxwIJmpTrjuoFLGdRGKtShAgZTB-F8ySe9Fd-WZiVVEXloztfw5LBJ_lh5x3GFSNgnEBYa85vUmQKkmBo9bDYJMATz7u7JbRjCeB5riy30aSsL2AFmlURNKWvUWOgnArHl5xjnfMAjZGCM8HkedhjUuVQDnsRgwbWomBz_dK0h0h5wHpY9FjrlfjZsvGbqpWLFg2IjffHZN4GIkHXfJA3zXHXUeQrzdWADmenbs6dcEZT8ecURREHw_Hy-lUCGfEUPugDzG8");'></div>
                        <div>
                            <h4 class="text-sm font-bold text-[#181611]">Lê Mỹ Linh</h4>
                            <p class="text-xs text-[#8a8060]">Mua ngày: 15/10/2023</p>
                        </div>
                    </div>
                    <div class="bg-[#f5f3f0] p-3 rounded-lg">
                        <p class="text-[10px] font-bold text-[#8a8060] uppercase mb-1">Sản phẩm</p>
                        <p class="text-sm font-bold text-[#181611] line-clamp-1">AirPods Pro Gen 2</p>
                        <p class="text-xs text-[#8a8060]">Type-C, MagSafe</p>
                    </div>
                </div>
                <div class="flex-1 flex flex-col gap-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-0.5">
                            <span class="material-symbols-outlined text-primary fill-icon">star</span>
                            <span class="material-symbols-outlined text-primary fill-icon">star</span>
                            <span class="material-symbols-outlined text-primary fill-icon">star</span>
                            <span class="material-symbols-outlined text-primary fill-icon">star</span>
                            <span class="material-symbols-outlined text-primary fill-icon">star</span>
                            <span class="ml-2 text-sm font-bold text-green-600">5.0 / 5.0</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded-full uppercase">Đã duyệt</span>
                            <span class="text-xs text-[#8a8060]">#ORD-10052</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-[#181611] leading-relaxed">
                            "Chống ồn siêu đỉnh, giao hàng của shop cực kỳ nhanh. Vừa đặt sáng chiều đã nhận được rồi. Sẽ còn ủng hộ Bee Phone dài dài!"
                        </p>
                    </div>
                    <div class="mt-2 bg-[#f8f8f5] p-4 rounded-xl border border-[#e6e3db]">
                        <div class="flex items-center justify-between mb-2">
                            <span class="px-2 py-0.5 bg-primary text-[#181611] text-[10px] font-black rounded uppercase">Phản hồi từ Bee Phone</span>
                            <span class="text-[10px] text-[#8a8060]">1 giờ trước</span>
                        </div>
                        <p class="text-sm text-[#181611] font-medium italic">
                            "Chào chị Linh, cảm ơn chị đã tin tưởng lựa chọn Bee Phone. Chúc chị có những giây phút trải nghiệm âm nhạc tuyệt vời với AirPods Pro Gen 2 nhé!"
                        </p>
                        <div class="flex justify-end mt-2">
                            <button class="text-[10px] font-bold text-primary hover:underline uppercase">Chỉnh sửa phản hồi</button>
                        </div>
                    </div>
                </div>
                <div class="w-full md:w-32 flex flex-col gap-2 border-t md:border-t-0 md:border-l border-[#e6e3db] pt-4 md:pt-0 md:pl-6">
                    <button class="flex items-center justify-between w-full px-3 py-2 bg-gray-50 hover:bg-gray-100 text-gray-500 rounded-lg transition-colors cursor-not-allowed opacity-60">
                        <span class="text-xs font-bold uppercase">Đã duyệt</span>
                        <span class="material-symbols-outlined text-lg fill-icon">check_circle</span>
                    </button>
                    <button class="flex items-center justify-between w-full px-3 py-2 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-lg transition-colors">
                        <span class="text-xs font-bold uppercase">Ẩn</span>
                        <span class="material-symbols-outlined text-lg">visibility_off</span>
                    </button>
                    <button class="flex items-center justify-between w-full px-3 py-2 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition-colors">
                        <span class="text-xs font-bold uppercase">Xóa</span>
                        <span class="material-symbols-outlined text-lg">delete</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-10 flex items-center justify-between bg-white px-6 py-4 rounded-xl border border-[#e6e3db] shadow-sm">
    <p class="text-sm text-[#8a8060]">Hiển thị <strong>1-10</strong> trong số <strong>256</strong> đánh giá</p>
    <div class="flex gap-2">
        <button class="w-9 h-9 flex items-center justify-center rounded-lg border border-[#e6e3db] hover:bg-gray-50">
            <span class="material-symbols-outlined text-lg">chevron_left</span>
        </button>
        <button class="w-9 h-9 flex items-center justify-center rounded-lg bg-primary text-[#181611] text-sm font-bold">1</button>
        <button class="w-9 h-9 flex items-center justify-center rounded-lg border border-[#e6e3db] hover:bg-gray-50 text-sm font-bold">2</button>
        <button class="w-9 h-9 flex items-center justify-center rounded-lg border border-[#e6e3db] hover:bg-gray-50 text-sm font-bold">3</button>
        <button class="w-9 h-9 flex items-center justify-center rounded-lg border border-[#e6e3db] hover:bg-gray-50">
            <span class="material-symbols-outlined text-lg">chevron_right</span>
        </button>
    </div>
</div>
@endsection