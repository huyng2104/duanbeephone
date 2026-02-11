<template>
    <main class="max-w-[900px] mx-auto py-12 px-6">
        <div class="text-center mb-10">
            <div class="relative inline-block mb-4">
                <div
                    class="w-24 h-24 bg-primary rounded-full flex items-center justify-center mx-auto shadow-xl shadow-primary/20"
                >
                    <div
                        class="w-16 h-16 bg-white rounded-full flex items-center justify-center"
                    >
                        <span
                            class="material-symbols-outlined text-accent-green text-5xl success-checkmark"
                            >check_circle</span
                        >
                    </div>
                </div>
            </div>
            <h2 class="text-3xl font-bold text-[#181611] mb-2">
                Đặt hàng thành công!
            </h2>
            <p class="text-[#8a8060] text-lg">
                Cảm ơn bạn đã tin tưởng Bee Phone. Đơn hàng của bạn
                <span class="text-[#181611] font-bold">#BP123</span> đang được
                xử lý.
            </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="md:col-span-2 space-y-6">
                <section
                    class="bg-white p-6 rounded-2xl border border-[#ecece8] shadow-sm"
                >
                    <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            >receipt_long</span
                        >
                        Tóm tắt đơn hàng
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-20 h-20 bg-[#f8f8f5] rounded-xl flex items-center justify-center p-2"
                            >
                                <img
                                    alt="iPhone 15 Pro"
                                    class="w-full h-full object-contain"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAX0s9DLwOAHUYkbQDM0tAVB5Mbsjy_UgwWB_aHXTzXZwj4-QszJvNxPfMnw_yeIHAUbzLkkUy5IXsOs5tSO9LoqJegogKDARtyaFgbH1hRWATYPB4DSr9WDgrf7AIVULghcl62lHNu-czlc-iXGyoAbCLUi_KG8KtEoh1t0V18KduDhVtbohdIPAUWrnh33WeajO6slDbbCIK1XgYpQmsMcaGr1FmAk-Q9X5ny_KXtTqwBNiwNB4krknzSugN3CDuEB7An53vd-oE"
                                />
                            </div>
                            <div class="flex-1">
                                <h4
                                    class="font-semibold text-sm text-[#181611]"
                                >
                                    iPhone 15 Pro - 256GB - Titan Tự Nhiên
                                </h4>
                                <p class="text-xs text-[#8a8060] mt-1">
                                    Số lượng: 01
                                </p>
                            </div>
                            <span class="font-bold text-[#181611]"
                                >28.490.000đ</span
                            >
                        </div>
                        <div
                            class="border-t border-dashed border-[#ecece8] pt-4 mt-4 space-y-2"
                        >
                            <div class="flex justify-between text-sm">
                                <span class="text-[#8a8060]">Tạm tính</span>
                                <span class="font-medium">28.490.000đ</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-[#8a8060]"
                                    >Phí vận chuyển</span
                                >
                                <span class="text-accent-green font-medium"
                                    >Miễn phí</span
                                >
                            </div>
                            <div
                                class="flex justify-between text-base font-bold pt-2"
                            >
                                <span class="text-[#181611]">Tổng cộng</span>
                                <span class="text-primary text-xl"
                                    >28.490.000đ</span
                                >
                            </div>
                        </div>
                        <div
                            class="bg-[#f8f8f5] p-4 rounded-xl flex items-center gap-3 mt-4"
                        >
                            <span
                                class="material-symbols-outlined text-[#8a8060]"
                                >account_balance_wallet</span
                            >
                            <div>
                                <p class="text-xs text-[#8a8060]">
                                    Phương thức thanh toán
                                </p>
                                <p class="text-sm font-bold">
                                    Thanh toán qua Ví Bee Pay
                                </p>
                            </div>
                        </div>
                    </div>
                </section>
                <div class="flex flex-col sm:flex-row gap-4">
                    <RouterLink
                        class="flex-1 bg-primary hover:bg-[#e2b120] text-[#181611] font-bold py-4 rounded-xl transition-all shadow-lg shadow-primary/20 flex items-center justify-center gap-2"
                        to="/order-tracking"
                    >
                        <span class="material-symbols-outlined"
                            >local_shipping</span
                        >
                        Theo dõi đơn hàng
                    </RouterLink>
                    <RouterLink
                        class="flex-1 bg-white hover:bg-[#f8f8f5] text-[#181611] font-bold py-4 rounded-xl border-2 border-[#181611] transition-all flex items-center justify-center gap-2"
                        to="/products"
                    >
                        Tiếp tục mua sắm
                        <span class="material-symbols-outlined"
                            >arrow_forward</span
                        >
                    </RouterLink>
                </div>
            </div>
            <div class="space-y-6">
                <section
                    class="bg-white p-6 rounded-2xl border border-[#ecece8] shadow-sm h-fit"
                >
                    <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            >location_on</span
                        >
                        Thông tin giao hàng
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <p
                                class="text-xs font-bold text-[#8a8060] uppercase tracking-wider"
                            >
                                Người nhận
                            </p>
                            <p class="text-sm font-semibold mt-1">
                                Nguyễn Hoài Nam
                            </p>
                        </div>
                        <div>
                            <p
                                class="text-xs font-bold text-[#8a8060] uppercase tracking-wider"
                            >
                                Số điện thoại
                            </p>
                            <p class="text-sm font-semibold mt-1">
                                090 123 4567
                            </p>
                        </div>
                        <div>
                            <p
                                class="text-xs font-bold text-[#8a8060] uppercase tracking-wider"
                            >
                                Địa chỉ
                            </p>
                            <p
                                class="text-sm mt-1 text-[#181611] leading-relaxed"
                            >
                                123 Đường Lê Lợi, Phường Bến Thành, Quận 1, TP.
                                Hồ Chí Minh
                            </p>
                        </div>
                    </div>
                </section>
                <div
                    class="bg-primary/5 border border-primary/20 p-5 rounded-2xl"
                >
                    <p class="text-xs font-medium text-[#181611] mb-2 italic">
                        Cần hỗ trợ?
                    </p>
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-primary"
                            >call</span
                        >
                        <span class="text-sm font-bold">1900 6789</span>
                    </div>
                    <p class="text-[10px] text-[#8a8060] mt-2">
                        Phục vụ 24/7 (Miễn phí cước gọi)
                    </p>
                </div>
            </div>
        </div>
        <section class="mt-16">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-[#181611]">
                    Sản phẩm bạn có thể quan tâm
                </h3>
                <RouterLink
                    class="text-sm font-bold text-primary hover:underline"
                    to="/products"
                    >Xem tất cả</RouterLink
                >
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div
                    class="bg-white border border-[#ecece8] rounded-2xl p-4 hover:shadow-lg transition-shadow group"
                >
                    <div
                        class="aspect-square bg-[#f8f8f5] rounded-xl mb-4 p-4 overflow-hidden"
                    >
                        <img
                            alt="Ốp lưng"
                            class="w-full h-full object-contain group-hover:scale-110 transition-transform"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAX0s9DLwOAHUYkbQDM0tAVB5Mbsjy_UgwWB_aHXTzXZwj4-QszJvNxPfMnw_yeIHAUbzLkkUy5IXsOs5tSO9LoqJegogKDARtyaFgbH1hRWATYPB4DSr9WDgrf7AIVULghcl62lHNu-czlc-iXGyoAbCLUi_KG8KtEoh1t0V18KduDhVtbohdIPAUWrnh33WeajO6slDbbCIK1XgYpQmsMcaGr1FmAk-Q9X5ny_KXtTqwBNiwNB4krknzSugN3CDuEB7An53vd-oE"
                        />
                    </div>
                    <h4 class="text-sm font-semibold mb-1 line-clamp-2 h-10">
                        Ốp lưng Silicone iPhone 15 Pro MagSafe
                    </h4>
                    <p class="text-primary font-bold">1.290.000đ</p>
                    <button
                        class="w-full mt-4 py-2 bg-[#f5f3f0] hover:bg-primary transition-colors rounded-lg text-xs font-bold"
                        type="button"
                    >
                        Thêm vào giỏ
                    </button>
                </div>
                <div
                    class="bg-white border border-[#ecece8] rounded-2xl p-4 hover:shadow-lg transition-shadow group"
                >
                    <div
                        class="aspect-square bg-[#f8f8f5] rounded-xl mb-4 p-4 overflow-hidden"
                    >
                        <img
                            alt="Sạc"
                            class="w-full h-full object-contain group-hover:scale-110 transition-transform"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCM4xlRKeky31YgJQjtfd1DFe1FO4w6CagUnzQslzzFQnbHDe0zziMbE3GHswGzlMsy0n-ZCnXTO4nMusQC3PE2Bcj2Xn7SPwOuvE9CgKBsZCtKLNnXBnQ0PnFpI5SfB5E4KHQIXhZvBD_cvmenjQJFJq_iyRM4OHz1vmKWjfYzWAiy4rIhPuVDeeIMBXY3ygw3aVsXL-xNwxmXtwe_uQpDgJ2r9UaAySwJNHmMb06c6n1h_zMMLy3etqSEUEaAhCMQN4dMjUkDsM4"
                        />
                    </div>
                    <h4 class="text-sm font-semibold mb-1 line-clamp-2 h-10">
                        Sạc 20W USB-C Apple Chính Hãng
                    </h4>
                    <p class="text-primary font-bold">590.000đ</p>
                    <button
                        class="w-full mt-4 py-2 bg-[#f5f3f0] hover:bg-primary transition-colors rounded-lg text-xs font-bold"
                        type="button"
                    >
                        Thêm vào giỏ
                    </button>
                </div>
                <div
                    class="bg-white border border-[#ecece8] rounded-2xl p-4 hover:shadow-lg transition-shadow group"
                >
                    <div
                        class="aspect-square bg-[#f8f8f5] rounded-xl mb-4 p-4 overflow-hidden"
                    >
                        <img
                            alt="AirPods"
                            class="w-full h-full object-contain group-hover:scale-110 transition-transform"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBf23xH6g4eNeawARZRcWe35W2yJR6sUxEoQ5QDVzOLwASAFAafErrk5gDHfPVENtMQiPfXNNT-i1vVrIRlk1P5ud1Es1GUG_DiiZ7XLzTS7ZpoGK4tOis7Y4jeytcGZEPCIBTaozUOfVgIqCYK_izOZUa4fbDTqsrWfNjW8T-ULpzf-xL9DLU41ssNqLdDB-zidla9k6T0oegPAiWOEmodvYgTkcNV3CJj-aImV06NPymUrNcJb0GoNBGmNa35qM4EiKDIWLMu1tE"
                        />
                    </div>
                    <h4 class="text-sm font-semibold mb-1 line-clamp-2 h-10">
                        Tai nghe AirPods Pro Gen 2 (MagSafe USB-C)
                    </h4>
                    <p class="text-primary font-bold">6.190.000đ</p>
                    <button
                        class="w-full mt-4 py-2 bg-[#f5f3f0] hover:bg-primary transition-colors rounded-lg text-xs font-bold"
                        type="button"
                    >
                        Thêm vào giỏ
                    </button>
                </div>
                <div
                    class="bg-white border border-[#ecece8] rounded-2xl p-4 hover:shadow-lg transition-shadow group"
                >
                    <div
                        class="aspect-square bg-[#f8f8f5] rounded-xl mb-4 p-4 overflow-hidden"
                    >
                        <img
                            alt="Kính cường lực"
                            class="w-full h-full object-contain group-hover:scale-110 transition-transform"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAX0s9DLwOAHUYkbQDM0tAVB5Mbsjy_UgwWB_aHXTzXZwj4-QszJvNxPfMnw_yeIHAUbzLkkUy5IXsOs5tSO9LoqJegogKDARtyaFgbH1hRWATYPB4DSr9WDgrf7AIVULghcl62lHNu-czlc-iXGyoAbCLUi_KG8KtEoh1t0V18KduDhVtbohdIPAUWrnh33WeajO6slDbbCIK1XgYpQmsMcaGr1FmAk-Q9X5ny_KXtTqwBNiwNB4krknzSugN3CDuEB7An53vd-oE"
                        />
                    </div>
                    <h4 class="text-sm font-semibold mb-1 line-clamp-2 h-10">
                        Kính cường lực Belkin UltraGlass iPhone 15 Pro
                    </h4>
                    <p class="text-primary font-bold">450.000đ</p>
                    <button
                        class="w-full mt-4 py-2 bg-[#f5f3f0] hover:bg-primary transition-colors rounded-lg text-xs font-bold"
                        type="button"
                    >
                        Thêm vào giỏ
                    </button>
                </div>
            </div>
        </section>
    </main>
    +
</template>
+ +
<script setup></script>
*** End Patch
