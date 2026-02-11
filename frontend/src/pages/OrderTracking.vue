<template>
    <div
        class="bg-background-light dark:bg-background-dark text-[#181611] dark:text-white"
    >
        <main class="max-w-[1200px] mx-auto px-4 lg:px-10 py-8">
            <nav
                class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 mb-6"
            >
                <RouterLink class="hover:text-primary transition-colors" to="/">
                    Trang chủ
                </RouterLink>
                <span class="material-symbols-outlined text-xs"
                    >chevron_right</span
                >
                <RouterLink
                    class="hover:text-primary transition-colors"
                    to="/account"
                >
                    Đơn hàng của tôi
                </RouterLink>
                <span class="material-symbols-outlined text-xs"
                    >chevron_right</span
                >
                <span class="text-[#181611] dark:text-white font-medium"
                    >Theo dõi đơn hàng</span
                >
            </nav>

            <div
                class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8"
            >
                <div>
                    <h2
                        class="text-3xl md:text-4xl font-black tracking-tight mb-2"
                    >
                        Theo dõi đơn hàng #BP123
                    </h2>
                    <div
                        class="flex flex-wrap items-center gap-x-4 gap-y-2 text-gray-600 dark:text-gray-400"
                    >
                        <p class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm"
                                >calendar_today</span
                            >
                            20/10/2023
                        </p>
                        <span class="hidden sm:inline">•</span>
                        <div class="flex items-center gap-2">
                            <span
                                class="px-3 py-1 bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 rounded-full text-xs font-bold uppercase tracking-wider"
                            >
                                Đang giao hàng
                            </span>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-primary/10 dark:bg-primary/5 border border-primary/20 p-4 rounded-xl flex items-center gap-4"
                >
                    <div
                        class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center text-white"
                    >
                        <span class="material-symbols-outlined">schedule</span>
                    </div>
                    <div>
                        <p
                            class="text-xs text-gray-500 dark:text-gray-400 font-medium"
                        >
                            Dự kiến nhận hàng
                        </p>
                        <p class="text-lg font-bold">22/10/2023</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-8">
                    <div
                        class="bg-white dark:bg-[#1c1a12] p-6 rounded-xl border border-[#e6e3db] dark:border-[#3d3a2e] shadow-sm"
                    >
                        <div class="relative flex items-center justify-between">
                            <div
                                class="absolute top-5 left-0 w-full h-1 bg-gray-100 dark:bg-[#2d2a1e] -z-0"
                            ></div>
                            <div
                                class="absolute top-5 left-0 w-3/4 h-1 bg-primary -z-0"
                            ></div>
                            <div
                                class="flex flex-col items-center gap-3 relative z-10"
                            >
                                <div
                                    class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center shadow-lg"
                                >
                                    <span class="material-symbols-outlined"
                                        >check</span
                                    >
                                </div>
                                <p
                                    class="text-[10px] md:text-xs font-bold text-center uppercase tracking-tighter"
                                >
                                    Đặt hàng
                                </p>
                            </div>
                            <div
                                class="flex flex-col items-center gap-3 relative z-10"
                            >
                                <div
                                    class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center shadow-lg"
                                >
                                    <span class="material-symbols-outlined"
                                        >fact_check</span
                                    >
                                </div>
                                <p
                                    class="text-[10px] md:text-xs font-bold text-center uppercase tracking-tighter"
                                >
                                    Xác nhận
                                </p>
                            </div>
                            <div
                                class="flex flex-col items-center gap-3 relative z-10"
                            >
                                <div
                                    class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center shadow-lg"
                                >
                                    <span class="material-symbols-outlined"
                                        >package_2</span
                                    >
                                </div>
                                <p
                                    class="text-[10px] md:text-xs font-bold text-center uppercase tracking-tighter"
                                >
                                    Chuẩn bị
                                </p>
                            </div>
                            <div
                                class="flex flex-col items-center gap-3 relative z-10"
                            >
                                <div
                                    class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center shadow-lg animate-pulse"
                                >
                                    <span class="material-symbols-outlined"
                                        >local_shipping</span
                                    >
                                </div>
                                <p
                                    class="text-[10px] md:text-xs font-bold text-center uppercase tracking-tighter"
                                >
                                    Đang giao
                                </p>
                            </div>
                            <div
                                class="flex flex-col items-center gap-3 relative z-10 opacity-40"
                            >
                                <div
                                    class="w-10 h-10 rounded-full bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-400 flex items-center justify-center"
                                >
                                    <span class="material-symbols-outlined"
                                        >home</span
                                    >
                                </div>
                                <p
                                    class="text-[10px] md:text-xs font-bold text-center uppercase tracking-tighter"
                                >
                                    Hoàn thành
                                </p>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white dark:bg-[#1c1a12] rounded-xl border border-[#e6e3db] dark:border-[#3d3a2e] shadow-sm overflow-hidden"
                    >
                        <div
                            class="p-6 border-b border-[#e6e3db] dark:border-[#3d3a2e]"
                        >
                            <h3
                                class="text-xl font-bold flex items-center gap-2"
                            >
                                <span
                                    class="material-symbols-outlined text-primary"
                                    >history</span
                                >
                                Chi tiết hành trình
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-0">
                                <div class="flex gap-4">
                                    <div class="flex flex-col items-center">
                                        <div
                                            class="w-4 h-4 rounded-full bg-primary border-4 border-primary/30 mt-1"
                                        ></div>
                                        <div
                                            class="w-0.5 h-16 bg-primary/30"
                                        ></div>
                                    </div>
                                    <div class="pb-8">
                                        <p class="text-sm font-bold">
                                            10:30 - Kiện hàng đã rời kho trung
                                            chuyển tại Hà Nội
                                        </p>
                                        <p
                                            class="text-xs text-gray-500 dark:text-gray-400 mt-1"
                                        >
                                            21/10/2023 - Đang vận chuyển tới bưu
                                            cục đích
                                        </p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div class="flex flex-col items-center">
                                        <div
                                            class="w-3 h-3 rounded-full bg-gray-300 dark:bg-gray-600 mt-1"
                                        ></div>
                                        <div
                                            class="w-0.5 h-16 bg-gray-200 dark:bg-gray-800"
                                        ></div>
                                    </div>
                                    <div class="pb-8">
                                        <p
                                            class="text-sm font-medium text-gray-600 dark:text-gray-300"
                                        >
                                            08:15 - Đã nhập kho trung chuyển Hà
                                            Nội
                                        </p>
                                        <p
                                            class="text-xs text-gray-500 dark:text-gray-400 mt-1"
                                        >
                                            21/10/2023 - Phân loại hàng hóa tự
                                            động
                                        </p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div class="flex flex-col items-center">
                                        <div
                                            class="w-3 h-3 rounded-full bg-gray-300 dark:bg-gray-600 mt-1"
                                        ></div>
                                        <div
                                            class="w-0.5 h-16 bg-gray-200 dark:bg-gray-800"
                                        ></div>
                                    </div>
                                    <div class="pb-8">
                                        <p
                                            class="text-sm font-medium text-gray-600 dark:text-gray-300"
                                        >
                                            14:00 - Đã lấy hàng thành công
                                        </p>
                                        <p
                                            class="text-xs text-gray-500 dark:text-gray-400 mt-1"
                                        >
                                            20/10/2023 - Nhân viên GHN đã nhận
                                            kiện hàng từ kho Bee Phone
                                        </p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div class="flex flex-col items-center">
                                        <div
                                            class="w-3 h-3 rounded-full bg-gray-300 dark:bg-gray-600 mt-1"
                                        ></div>
                                    </div>
                                    <div>
                                        <p
                                            class="text-sm font-medium text-gray-600 dark:text-gray-300"
                                        >
                                            09:30 - Đã xác nhận đơn hàng
                                        </p>
                                        <p
                                            class="text-xs text-gray-500 dark:text-gray-400 mt-1"
                                        >
                                            20/10/2023 - Đơn hàng đang được đóng
                                            gói chuẩn bị giao
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div
                        class="bg-white dark:bg-[#1c1a12] p-6 rounded-xl border border-[#e6e3db] dark:border-[#3d3a2e] shadow-sm"
                    >
                        <h4
                            class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4"
                        >
                            Đơn vị vận chuyển
                        </h4>
                        <div class="flex items-center gap-4 mb-6">
                            <div
                                class="w-16 h-16 rounded-lg bg-gray-100 p-2 flex items-center justify-center overflow-hidden"
                            >
                                <img
                                    alt="GHN Logo"
                                    class="object-contain"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuA5QXNi8jz626PCgZo_SwV1VCH8zhK0lGUCP3M7MdI4I6vKK9eHDgUi9qjrx19s2aVE2t0LPTn__bDWcdbBnUH6vMifM3hGIlhrAzabhtIghLt4_tU0ytopymnjlLSvmyOo5Uz-fMZSyyiSba8E7V_-W9BH-hzvOUcj75P3FA9GJ1FzLvmBKFMLQTeqX8IPmPxh32Sz8NgCYpff4yTADswY32JSA8BF-bg2RRCBf-JdnSFQQSeyZlBLPXZSeue1lwA2_u430P7L77E"
                                />
                            </div>
                            <div>
                                <p class="font-bold text-lg">
                                    Giao Hàng Nhanh (GHN)
                                </p>
                                <p class="text-sm text-gray-500">
                                    Mã: GHN123456789
                                </p>
                            </div>
                        </div>
                        <a
                            class="flex items-center justify-center gap-2 w-full py-3 bg-gray-100 dark:bg-[#2d2a1e] hover:bg-gray-200 dark:hover:bg-[#3d3a2e] rounded-lg transition-colors font-bold text-sm"
                            href="#"
                        >
                            <span class="material-symbols-outlined text-base"
                                >open_in_new</span
                            >
                            Tra cứu trên GHN
                        </a>
                    </div>

                    <div
                        class="bg-white dark:bg-[#1c1a12] p-6 rounded-xl border border-[#e6e3db] dark:border-[#3d3a2e] shadow-sm"
                    >
                        <h4
                            class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4"
                        >
                            Thông tin nhận hàng
                        </h4>
                        <div class="space-y-3">
                            <div class="flex items-start gap-3">
                                <span
                                    class="material-symbols-outlined text-gray-400"
                                    >person</span
                                >
                                <p class="font-medium">Nguyễn Văn A</p>
                            </div>
                            <div class="flex items-start gap-3">
                                <span
                                    class="material-symbols-outlined text-gray-400"
                                    >call</span
                                >
                                <p class="font-medium">0987 *** 654</p>
                            </div>
                            <div class="flex items-start gap-3">
                                <span
                                    class="material-symbols-outlined text-gray-400"
                                    >location_on</span
                                >
                                <p
                                    class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed"
                                >
                                    Số 123, Đường Láng, Phường Láng Thượng, Quận
                                    Đống Đa, Hà Nội
                                </p>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-primary/5 dark:bg-primary/5 p-6 rounded-xl border border-primary/20"
                    >
                        <h4 class="font-bold text-lg mb-4">
                            Đơn hàng có sự cố?
                        </h4>
                        <div class="space-y-3">
                            <button
                                class="w-full py-3 bg-primary text-[#181611] font-bold rounded-lg flex items-center justify-center gap-2 hover:opacity-90 transition-opacity"
                            >
                                <span class="material-symbols-outlined"
                                    >support_agent</span
                                >
                                Liên hệ tổng đài
                            </button>
                            <button
                                class="w-full py-3 bg-white dark:bg-[#1c1a12] border border-[#e6e3db] dark:border-[#3d3a2e] font-bold rounded-lg flex items-center justify-center gap-2 hover:bg-gray-50 dark:hover:bg-[#2d2a1e] transition-colors"
                            >
                                <span class="material-symbols-outlined"
                                    >help</span
                                >
                                Yêu cầu hỗ trợ
                            </button>
                        </div>
                        <p class="text-[10px] text-gray-500 text-center mt-4">
                            Hotline hỗ trợ 24/7: 1800 1234 (Miễn phí)
                        </p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

<style scoped>
:global(.step-active) :global(.material-symbols-outlined) {
    font-variation-settings: "FILL" 1;
}
</style>
