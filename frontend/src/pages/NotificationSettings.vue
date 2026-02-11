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
                        Cài đặt thông báo
                    </h2>
                    <p class="text-[#8a8060] text-base">
                        Tùy chỉnh cách bạn nhận thông tin cập nhật từ Bee Phone
                    </p>
                </div>
            </div>

            <div
                class="bg-white rounded-xl shadow-sm border border-[#e5e7eb] overflow-hidden"
            >
                <h3 class="text-[#181611] text-lg font-bold px-6 pt-6 pb-2">
                    Kênh nhận thông báo
                </h3>
                <div class="p-6 flex flex-col gap-4">
                    <div
                        class="flex flex-1 flex-col items-start justify-between gap-4 rounded-xl border border-[#e5e7eb] bg-white p-5 @[480px]:flex-row @[480px]:items-center hover:shadow-md transition-shadow"
                    >
                        <div class="flex items-center gap-4">
                            <div class="bg-primary/10 p-3 rounded-lg">
                                <span
                                    class="material-symbols-outlined text-primary"
                                    >mail</span
                                >
                            </div>
                            <div class="flex flex-col gap-1">
                                <p
                                    class="text-[#181611] text-base font-bold leading-tight"
                                >
                                    Thông báo qua Email
                                </p>
                                <p class="text-[#8a8060] text-sm">
                                    Nhận xác nhận đơn hàng, hóa đơn và thông tin
                                    thanh toán qua email.
                                </p>
                            </div>
                        </div>
                        <label
                            class="relative flex h-[31px] w-[51px] cursor-pointer items-center rounded-full border-none bg-[#e6e3db] p-0.5 transition-colors has-[:checked]:bg-primary"
                        >
                            <input
                                checked
                                class="invisible absolute"
                                type="checkbox"
                            />
                            <div
                                class="h-full w-[27px] rounded-full bg-white shadow-md transform transition-transform duration-200 translate-x-[20px]"
                            ></div>
                        </label>
                    </div>
                    <div
                        class="flex flex-1 flex-col items-start justify-between gap-4 rounded-xl border border-[#e5e7eb] bg-white p-5 @[480px]:flex-row @[480px]:items-center hover:shadow-md transition-shadow"
                    >
                        <div class="flex items-center gap-4">
                            <div class="bg-primary/10 p-3 rounded-lg">
                                <span
                                    class="material-symbols-outlined text-primary"
                                    >notifications_active</span
                                >
                            </div>
                            <div class="flex flex-col gap-1">
                                <p
                                    class="text-[#181611] text-base font-bold leading-tight"
                                >
                                    Thông báo trình duyệt (Push)
                                </p>
                                <p class="text-[#8a8060] text-sm">
                                    Cập nhật trạng thái đơn hàng thời gian thực
                                    ngay trên màn hình.
                                </p>
                            </div>
                        </div>
                        <label
                            class="relative flex h-[31px] w-[51px] cursor-pointer items-center rounded-full border-none bg-[#e6e3db] p-0.5 transition-colors has-[:checked]:bg-primary"
                        >
                            <input
                                checked
                                class="invisible absolute"
                                type="checkbox"
                            />
                            <div
                                class="h-full w-[27px] rounded-full bg-white shadow-md transform transition-transform duration-200 translate-x-[20px]"
                            ></div>
                        </label>
                    </div>
                    <div
                        class="flex flex-1 flex-col items-start justify-between gap-4 rounded-xl border border-[#e5e7eb] bg-white p-5 @[480px]:flex-row @[480px]:items-center hover:shadow-md transition-shadow"
                    >
                        <div class="flex items-center gap-4">
                            <div class="bg-primary/10 p-3 rounded-lg">
                                <span
                                    class="material-symbols-outlined text-primary"
                                    >campaign</span
                                >
                            </div>
                            <div class="flex flex-col gap-1">
                                <p
                                    class="text-[#181611] text-base font-bold leading-tight"
                                >
                                    Thông báo khuyến mãi
                                </p>
                                <p class="text-[#8a8060] text-sm">
                                    Nhận tin nhắn về các chương trình giảm giá
                                    HOT nhất tuần.
                                </p>
                            </div>
                        </div>
                        <label
                            class="relative flex h-[31px] w-[51px] cursor-pointer items-center rounded-full border-none bg-[#e6e3db] p-0.5 transition-colors has-[:checked]:bg-primary"
                        >
                            <input class="invisible absolute" type="checkbox" />
                            <div
                                class="h-full w-[27px] rounded-full bg-white shadow-md transform transition-transform duration-200 translate-x-0"
                            ></div>
                        </label>
                    </div>
                </div>
            </div>

            <div
                class="bg-white rounded-xl shadow-sm border border-[#e5e7eb] p-6"
            >
                <h3 class="text-[#181611] text-lg font-bold pb-4">
                    Liên kết ứng dụng nhắn tin
                </h3>
                <p class="text-[#8a8060] text-sm mb-6">
                    Kết nối tài khoản của bạn với Messenger hoặc Zalo để nhận
                    thông báo đơn hàng trực tiếp và hỗ trợ nhanh chóng từ đội
                    ngũ Bee Phone.
                </p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <button
                        class="flex items-center justify-center gap-3 px-6 py-4 rounded-xl bg-[#0084FF] text-white font-bold hover:opacity-90 transition-all shadow-sm"
                        type="button"
                    >
                        <div
                            class="size-6 bg-white rounded-full flex items-center justify-center"
                        >
                            <span
                                class="material-symbols-outlined text-[#0084FF] text-sm"
                                >chat_bubble</span
                            >
                        </div>
                        Kết nối Messenger
                    </button>
                    <button
                        class="flex items-center justify-center gap-3 px-6 py-4 rounded-xl bg-[#0068FF] text-white font-bold hover:opacity-90 transition-all shadow-sm"
                        type="button"
                    >
                        <div
                            class="size-6 bg-white rounded-full flex items-center justify-center"
                        >
                            <span
                                class="material-symbols-outlined text-[#0068FF] text-sm"
                                >send</span
                            >
                        </div>
                        Kết nối Zalo
                    </button>
                </div>
            </div>

            <div class="flex justify-end gap-4">
                <button
                    class="px-6 py-2.5 rounded-lg border border-[#e5e7eb] text-[#181611] font-medium hover:bg-[#f5f3f0] transition-all"
                    type="button"
                >
                    Hủy bỏ
                </button>
                <button
                    class="px-8 py-2.5 rounded-lg bg-primary text-black font-bold shadow-md hover:bg-opacity-90 transition-all"
                    type="button"
                >
                    Lưu thay đổi
                </button>
            </div>
        </section>
    </main>
</template>

<script setup></script>
