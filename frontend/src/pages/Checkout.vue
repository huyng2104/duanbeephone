<template>
    <div class="relative flex min-h-screen w-full flex-col">
        <main class="max-w-[1200px] mx-auto w-full px-4 py-8">
            <div class="flex items-center gap-2 mb-6 text-sm">
                <RouterLink class="text-gray-500 hover:text-primary" to="/"
                    >Trang chủ</RouterLink
                >
                <span class="text-gray-400">/</span>
                <RouterLink class="text-gray-500 hover:text-primary" to="/cart"
                    >Giỏ hàng</RouterLink
                >
                <span class="text-gray-400">/</span>
                <span class="font-medium">Thanh toán</span>
            </div>
            <h1 class="text-3xl font-black mb-8 tracking-tight">
                Thanh toán đơn hàng
            </h1>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-7 space-y-8">
                    <section
                        class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 overflow-hidden"
                    >
                        <div
                            class="p-6 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center"
                        >
                            <h2
                                class="text-lg font-bold flex items-center gap-2"
                            >
                                <span
                                    class="material-symbols-outlined text-primary"
                                    >location_on</span
                                >
                                Địa chỉ nhận hàng
                            </h2>
                            <button
                                class="text-sm font-semibold text-primary flex items-center gap-1 hover:underline"
                                type="button"
                            >
                                <span class="material-symbols-outlined text-sm"
                                    >add_circle</span
                                >
                                Thêm địa chỉ mới
                            </button>
                        </div>
                        <div class="p-6 space-y-4">
                            <label class="relative flex cursor-pointer group">
                                <input
                                    checked
                                    class="peer sr-only"
                                    name="address"
                                    type="radio"
                                />
                                <div
                                    class="w-full p-4 rounded-lg border-2 border-gray-100 dark:border-gray-800 peer-checked:border-primary transition-all"
                                >
                                    <div class="flex justify-between mb-2">
                                        <p
                                            class="font-bold flex items-center gap-2"
                                        >
                                            Nguyễn Văn A
                                            <span
                                                class="bg-primary/10 text-primary text-[10px] uppercase font-black px-2 py-0.5 rounded tracking-wider"
                                                >Mặc định</span
                                            >
                                        </p>
                                        <span
                                            class="text-sm font-medium text-gray-500"
                                            >0901234567</span
                                        >
                                    </div>
                                    <p
                                        class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed"
                                    >
                                        123 Đường ABC, Phường 1, Quận 1, TP. Hồ
                                        Chí Minh
                                    </p>
                                </div>
                                <span
                                    class="material-symbols-outlined absolute top-4 right-4 text-primary opacity-0 peer-checked:opacity-100"
                                    >check_circle</span
                                >
                            </label>
                            <label class="relative flex cursor-pointer group">
                                <input
                                    class="peer sr-only"
                                    name="address"
                                    type="radio"
                                />
                                <div
                                    class="w-full p-4 rounded-lg border-2 border-gray-100 dark:border-gray-800 peer-checked:border-primary transition-all"
                                >
                                    <div class="flex justify-between mb-2">
                                        <p class="font-bold">Trần Thị B</p>
                                        <span
                                            class="text-sm font-medium text-gray-500"
                                            >0987654321</span
                                        >
                                    </div>
                                    <p
                                        class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed"
                                    >
                                        456 Đường XYZ, Phường 5, Quận 3, TP. Hồ
                                        Chí Minh
                                    </p>
                                </div>
                                <span
                                    class="material-symbols-outlined absolute top-4 right-4 text-primary opacity-0 peer-checked:opacity-100"
                                    >check_circle</span
                                >
                            </label>
                        </div>
                    </section>

                    <section
                        class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 overflow-hidden"
                    >
                        <div
                            class="p-6 border-b border-gray-100 dark:border-gray-800"
                        >
                            <h2
                                class="text-lg font-bold flex items-center gap-2"
                            >
                                <span
                                    class="material-symbols-outlined text-primary"
                                    >payments</span
                                >
                                Phương thức thanh toán
                            </h2>
                        </div>
                        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <label class="cursor-pointer">
                                <input
                                    checked
                                    class="peer sr-only"
                                    name="payment"
                                    type="radio"
                                    value="cod"
                                />
                                <div
                                    class="flex items-center gap-3 p-4 rounded-lg border-2 border-gray-100 dark:border-gray-800 peer-checked:border-primary peer-checked:bg-primary/5 transition-all"
                                >
                                    <div
                                        class="size-10 bg-gray-100 rounded flex items-center justify-center"
                                    >
                                        <span
                                            class="material-symbols-outlined text-gray-600"
                                            >local_shipping</span
                                        >
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold"
                                            >COD</span
                                        >
                                        <span
                                            class="text-[11px] text-gray-500 uppercase"
                                            >Thanh toán khi nhận hàng</span
                                        >
                                    </div>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input
                                    class="peer sr-only"
                                    name="payment"
                                    type="radio"
                                    value="vnpay"
                                />
                                <div
                                    class="flex items-center gap-3 p-4 rounded-lg border-2 border-gray-100 dark:border-gray-800 peer-checked:border-primary peer-checked:bg-primary/5 transition-all"
                                >
                                    <div
                                        class="size-10 bg-blue-50 rounded flex items-center justify-center text-blue-600 font-black text-xs"
                                    >
                                        VNP
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold"
                                            >VNPay</span
                                        >
                                        <span
                                            class="text-[11px] text-gray-500 uppercase"
                                            >Cổng thanh toán điện tử</span
                                        >
                                    </div>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input
                                    class="peer sr-only"
                                    name="payment"
                                    type="radio"
                                    value="momo"
                                />
                                <div
                                    class="flex items-center gap-3 p-4 rounded-lg border-2 border-gray-100 dark:border-gray-800 peer-checked:border-primary peer-checked:bg-primary/5 transition-all"
                                >
                                    <div
                                        class="size-10 bg-pink-50 rounded flex items-center justify-center text-pink-600 font-black text-xs"
                                    >
                                        MoMo
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold"
                                            >MoMo</span
                                        >
                                        <span
                                            class="text-[11px] text-gray-500 uppercase"
                                            >Ví điện tử MoMo</span
                                        >
                                    </div>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input
                                    class="peer sr-only"
                                    name="payment"
                                    type="radio"
                                    value="zalopay"
                                />
                                <div
                                    class="flex items-center gap-3 p-4 rounded-lg border-2 border-gray-100 dark:border-gray-800 peer-checked:border-primary peer-checked:bg-primary/5 transition-all"
                                >
                                    <div
                                        class="size-10 bg-cyan-50 rounded flex items-center justify-center text-cyan-600 font-black text-xs"
                                    >
                                        Zalo
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold"
                                            >ZaloPay</span
                                        >
                                        <span
                                            class="text-[11px] text-gray-500 uppercase"
                                            >Ví điện tử ZaloPay</span
                                        >
                                    </div>
                                </div>
                            </label>
                        </div>
                    </section>

                    <section
                        class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6"
                    >
                        <h2
                            class="text-lg font-bold mb-4 flex items-center gap-2"
                        >
                            <span class="material-symbols-outlined text-primary"
                                >notes</span
                            >
                            Ghi chú đơn hàng
                        </h2>
                        <textarea
                            class="w-full rounded-lg border-gray-200 dark:border-gray-800 dark:bg-gray-800 focus:ring-primary focus:border-primary h-24 p-3 text-sm"
                            placeholder="Ví dụ: Giao sau 5h chiều, hoặc để hàng ở bảo vệ..."
                        ></textarea>
                    </section>
                </div>

                <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-24">
                    <div
                        class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 overflow-hidden shadow-sm"
                    >
                        <div
                            class="p-6 border-b border-gray-100 dark:border-gray-800"
                        >
                            <h2
                                class="text-lg font-bold flex items-center gap-2"
                            >
                                <span
                                    class="material-symbols-outlined text-primary"
                                    >shopping_basket</span
                                >
                                Tóm tắt đơn hàng
                            </h2>
                        </div>
                        <div
                            class="p-6 divide-y divide-gray-100 dark:divide-gray-800"
                        >
                            <div class="py-4 first:pt-0 flex gap-4">
                                <div
                                    class="size-20 rounded-lg bg-gray-50 border border-gray-100 flex-shrink-0 flex items-center justify-center"
                                >
                                    <div
                                        class="size-16 bg-gray-200 rounded-md"
                                        style="
                                            background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuAZEY51wO8c7t0G6decccgC56QVywXMH0C-wImqaUbxc7PPlBXSHlxSalP1I9O_Rg_yYxT_cwAWds5oUv-coycMdreMnpXmjJSCv0m-SfdJXMxZcKtMJl9AXka8pPK1EIAEv35OMfDN2UmWTZ2OIoZjuIUvb43vteYja6D2s_QpBiXEQtpp0J_03zZZuKXOWCVigVI_XCrQqg2s9T90U1pVYQp_NuXzyNM_jEpPM2SRiyN9P1DVBcp1mGXSL-7TzesGNU-dCTIesYU&quot;);
                                            background-size: cover;
                                        "
                                    ></div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-bold text-sm truncate">
                                        iPhone 15 Pro Max - 256GB - Titan Tự
                                        Nhiên
                                    </h3>
                                    <p class="text-xs text-gray-500 mb-2">
                                        Số lượng: 1
                                    </p>
                                    <div
                                        class="flex items-center justify-between"
                                    >
                                        <span
                                            class="font-bold text-black dark:text-white"
                                            >32.990.000₫</span
                                        >
                                        <span
                                            class="flex items-center gap-1 text-[10px] font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded"
                                        >
                                            <span
                                                class="material-symbols-outlined text-xs"
                                                >check_circle</span
                                            >
                                            Còn hàng
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="py-4 flex gap-4">
                                <div
                                    class="size-20 rounded-lg bg-gray-50 border border-gray-100 flex-shrink-0 flex items-center justify-center"
                                >
                                    <div
                                        class="size-16 bg-gray-200 rounded-md"
                                        style="
                                            background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuAerbMh2MRvcfGIxIJmxEt0y587KukqiM2bSDPxpRpaNUvwG6rLVh4bSRlBd1_WzH46HmpZh8zvmlUyqWnanfCR5xblmJ9BKm-58FtqEXYQ4LxkHKNcBKTwFxge4G33wwljCH_gVPeJdI1HxnqpraTF44M0R656XTWMMfJWM6o9Ssa8SLliS0RyZy0hY5wIGEIDkqgOMQ0lpUERTJibCZxye51-QhX9Yb9EnrELvfNNWtQhz6FYwfhyaT_Ieltg3XpPRxpcbixK69k&quot;);
                                            background-size: cover;
                                        "
                                    ></div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-bold text-sm truncate">
                                        Ốp lưng MagSafe Silicone - Xanh Dương
                                    </h3>
                                    <p class="text-xs text-gray-500 mb-2">
                                        Số lượng: 1
                                    </p>
                                    <div
                                        class="flex items-center justify-between"
                                    >
                                        <span
                                            class="font-bold text-black dark:text-white"
                                            >1.450.000₫</span
                                        >
                                        <span
                                            class="flex items-center gap-1 text-[10px] font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded"
                                        >
                                            <span
                                                class="material-symbols-outlined text-xs"
                                                >warning</span
                                            >
                                            Chỉ còn 2 sản phẩm
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/50">
                            <label
                                class="block text-xs font-bold text-gray-500 uppercase mb-2"
                                >Mã giảm giá</label
                            >
                            <div class="flex gap-2">
                                <input
                                    class="flex-1 rounded-lg border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm focus:ring-primary focus:border-primary"
                                    placeholder="Nhập mã ưu đãi..."
                                    type="text"
                                />
                                <button
                                    class="px-4 py-2 bg-black text-white rounded-lg text-sm font-bold hover:bg-gray-800 transition-colors"
                                    type="button"
                                >
                                    Áp dụng
                                </button>
                            </div>
                        </div>
                        <div class="p-6 space-y-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400"
                                    >Tạm tính:</span
                                >
                                <span class="font-medium">34.440.000₫</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400"
                                    >Phí vận chuyển:</span
                                >
                                <span class="font-medium text-green-600"
                                    >Miễn phí</span
                                >
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400"
                                    >Giảm giá:</span
                                >
                                <span class="font-medium text-red-500"
                                    >- 0₫</span
                                >
                            </div>
                            <div
                                class="pt-4 mt-2 border-t border-gray-100 dark:border-gray-800 flex justify-between items-end"
                            >
                                <span class="text-base font-bold"
                                    >Tổng cộng:</span
                                >
                                <div class="text-right">
                                    <p
                                        class="text-2xl font-black text-primary tracking-tight"
                                    >
                                        34.440.000₫
                                    </p>
                                    <p class="text-[10px] text-gray-400">
                                        (Đã bao gồm VAT)
                                    </p>
                                </div>
                            </div>
                            <button
                                class="w-full mt-6 bg-primary hover:bg-[#e0ae1f] text-black font-black py-4 rounded-xl shadow-lg shadow-primary/20 transition-all flex items-center justify-center gap-2 group"
                                type="button"
                                @click="placeOrder"
                            >
                                ĐẶT HÀNG NGAY
                                <span
                                    class="material-symbols-outlined group-hover:translate-x-1 transition-transform"
                                    >arrow_forward</span
                                >
                            </button>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div
                            class="flex items-center gap-2 p-3 rounded-lg border border-dashed border-gray-200 dark:border-gray-800"
                        >
                            <span
                                class="material-symbols-outlined text-gray-400"
                                >verified_user</span
                            >
                            <span
                                class="text-[10px] font-medium leading-tight text-gray-500 uppercase tracking-wider"
                                >Bảo mật thanh toán 100%</span
                            >
                        </div>
                        <div
                            class="flex items-center gap-2 p-3 rounded-lg border border-dashed border-gray-200 dark:border-gray-800"
                        >
                            <span
                                class="material-symbols-outlined text-gray-400"
                                >published_with_changes</span
                            >
                            <span
                                class="text-[10px] font-medium leading-tight text-gray-500 uppercase tracking-wider"
                                >Hoàn trả trong 30 ngày</span
                            >
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <div
            class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[100] animate-bounce pointer-events-none"
        >
            <div
                class="bg-black/90 text-white px-6 py-3 rounded-full flex items-center gap-3 shadow-2xl backdrop-blur-sm"
            >
                <div
                    class="size-4 border-2 border-primary border-t-transparent rounded-full animate-spin"
                ></div>
                <span class="text-sm font-medium"
                    >Đang kiểm tra tồn kho thời gian thực...</span
                >
            </div>
        </div>
    </div>
</template>

<script setup>
import { useRouter } from "vue-router";

const router = useRouter();

const placeOrder = () => {
    router.push("/order-success");
};
</script>
