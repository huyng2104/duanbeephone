<template>
    <main class="max-w-[1440px] mx-auto px-4 lg:px-12 py-10">
        <section class="flex flex-col gap-6">
            <div
                class="bg-white p-6 rounded-xl shadow-sm border border-[#e5e7eb]"
            >
                <div class="flex flex-col gap-2">
                    <h2
                        class="text-[#181611] text-3xl font-black leading-tight tracking-tight"
                    >
                        Trung tâm thông báo
                    </h2>
                    <p class="text-[#8a8060] text-base">
                        Theo dõi các cập nhật đơn hàng và chương trình ưu đãi
                        mới nhất từ Bee Phone.
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-[#e5e7eb] shadow-sm">
                <div
                    class="p-4 border-b border-[#e5e7eb] flex justify-between items-center"
                >
                    <h3 class="font-bold text-[#181611]">Thông báo</h3>
                    <button
                        class="text-xs text-primary font-semibold hover:underline"
                        type="button"
                    >
                        Đánh dấu đã đọc tất cả
                    </button>
                </div>
                <div class="flex border-b border-[#e5e7eb]">
                    <button
                        class="flex-1 py-3 text-xs font-bold border-b-2 border-primary text-[#181611]"
                        type="button"
                    >
                        Tất cả
                    </button>
                    <button
                        class="flex-1 py-3 text-xs font-bold text-[#8a8060] hover:bg-[#f8f8f5]"
                        type="button"
                    >
                        Đơn hàng
                    </button>
                    <button
                        class="flex-1 py-3 text-xs font-bold text-[#8a8060] hover:bg-[#f8f8f5]"
                        type="button"
                    >
                        Khuyến mãi
                    </button>
                    <button
                        class="flex-1 py-3 text-xs font-bold text-[#8a8060] hover:bg-[#f8f8f5]"
                        type="button"
                    >
                        Hệ thống
                    </button>
                </div>
                <div class="divide-y divide-[#e5e7eb]">
                    <div
                        class="flex items-start gap-4 p-4 bg-[#f4c025]/5 hover:bg-[#f4c025]/10 cursor-pointer"
                    >
                        <div class="bg-primary/20 text-primary p-2 rounded-lg">
                            <span class="material-symbols-outlined"
                                >local_shipping</span
                            >
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-[#181611]">
                                Đơn hàng #BP123 đang trên đường giao
                            </p>
                            <p class="text-xs text-[#8a8060] mt-1">
                                Kiện hàng đã rời kho và đang được vận chuyển đến
                                bạn.
                            </p>
                            <p
                                class="text-[10px] text-[#8a8060] mt-2 font-medium"
                            >
                                2 phút trước
                            </p>
                        </div>
                        <div class="w-2 h-2 bg-primary rounded-full"></div>
                    </div>
                    <div class="flex items-start gap-4 p-4 hover:bg-[#f8f8f5]">
                        <div class="bg-green-100 text-green-600 p-2 rounded-lg">
                            <span class="material-symbols-outlined"
                                >account_balance_wallet</span
                            >
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-[#181611]">
                                Ví Bee Pay vừa được hoàn 500.000đ
                            </p>
                            <p class="text-xs text-[#8a8060] mt-1">
                                Hoàn tiền cho đơn hàng #BP100 thành công vào ví
                                của bạn.
                            </p>
                            <p
                                class="text-[10px] text-[#8a8060] mt-2 font-medium"
                            >
                                1 giờ trước
                            </p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 p-4 hover:bg-[#f8f8f5]">
                        <div class="bg-blue-100 text-blue-600 p-2 rounded-lg">
                            <span class="material-symbols-outlined">sell</span>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-[#181611]">
                                Ưu đãi iPhone 15 series giảm 2 triệu
                            </p>
                            <p class="text-xs text-[#8a8060] mt-1">
                                Chương trình khuyến mãi đặc biệt chỉ áp dụng
                                trong hôm nay.
                            </p>
                            <p
                                class="text-[10px] text-[#8a8060] mt-2 font-medium"
                            >
                                5 giờ trước
                            </p>
                        </div>
                    </div>
                </div>
                <div class="p-3 text-center border-t border-[#e5e7eb]">
                    <button
                        class="text-sm font-bold text-[#181611] hover:text-primary"
                        type="button"
                    >
                        Xem tất cả thông báo
                    </button>
                </div>
            </div>

            <div
                class="bg-white rounded-xl border border-[#e5e7eb] shadow-sm p-6"
            >
                <h3 class="text-[#181611] text-lg font-bold mb-4">
                    Thông báo đơn hàng tự động
                </h3>
                <ul class="space-y-3 text-sm text-[#8a8060]">
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary"
                            >mail</span
                        >
                        <span
                            >Gửi email/messenger khi đặt hàng thành công.</span
                        >
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary"
                            >sync</span
                        >
                        <span
                            >Thông báo realtime khi đơn hàng thay đổi trạng thái
                            (đang xử lý, đang giao, giao thành công,...).</span
                        >
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary"
                            >bolt</span
                        >
                        <span
                            >Thông báo realtime tới người dùng khi có khách hàng
                            khác đặt hàng.</span
                        >
                    </li>
                </ul>
            </div>
        </section>
    </main>
</template>

<script setup></script>
