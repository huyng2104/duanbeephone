<template>
    <main
        class="max-w-[1440px] mx-auto flex flex-col lg:flex-row gap-8 px-4 lg:px-12 py-10"
    >
        <aside class="w-full lg:w-64 flex flex-col gap-2">
            <div
                class="bg-white p-6 rounded-xl border border-[#e5e7eb] shadow-sm"
            >
                <div class="flex items-center gap-3 mb-8">
                    <div
                        class="size-12 rounded-full bg-cover bg-center border border-primary/30"
                        :style="{
                            backgroundImage: `url(${profile.avatarUrl || fallbackAvatar})`,
                        }"
                    ></div>
                    <div>
                        <h3 class="font-bold text-base">
                            {{ profile.name || "Người dùng" }}
                        </h3>
                        <p class="text-xs text-gray-500">
                            {{ profile.roleLabel }}
                        </p>
                    </div>
                </div>
                <nav class="flex flex-col gap-1">
                    <RouterLink
                        :class="
                            isAccountActive
                                ? 'flex items-center gap-3 px-4 py-3 rounded-lg bg-primary text-black font-semibold'
                                : 'flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-50 transition-colors'
                        "
                        to="/account"
                    >
                        <span class="material-symbols-outlined">person</span>
                        <span class="text-sm">Cài đặt hồ sơ</span>
                    </RouterLink>
                    <RouterLink
                        :class="
                            isOrderHistoryActive
                                ? 'flex items-center gap-3 px-4 py-3 rounded-lg bg-primary text-black font-semibold'
                                : 'flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-50 transition-colors'
                        "
                        to="/order-history"
                    >
                        <span class="material-symbols-outlined">package_2</span>
                        <span class="text-sm">Lịch sử đơn hàng</span>
                    </RouterLink>
                    <RouterLink
                        :class="
                            isWalletActive
                                ? 'flex items-center gap-3 px-4 py-3 rounded-lg bg-primary text-black font-semibold'
                                : 'flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-50 transition-colors'
                        "
                        to="/bee-pay"
                    >
                        <span class="material-symbols-outlined"
                            >account_balance_wallet</span
                        >
                        <span class="text-sm">Ví Bee Pay</span>
                    </RouterLink>
                    <RouterLink
                        :class="
                            isBeePointsActive
                                ? 'flex items-center gap-3 px-4 py-3 rounded-lg bg-primary text-black font-semibold'
                                : 'flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-50 transition-colors'
                        "
                        to="/bee-points"
                    >
                        <span class="material-symbols-outlined">stars</span>
                        <span class="text-sm">Bee Points</span>
                    </RouterLink>
                    <div class="my-4 border-t border-[#e5e7eb]"></div>
                    <button
                        class="flex items-center gap-3 px-4 py-3 rounded-lg text-red-500 hover:bg-red-50 transition-colors"
                        type="button"
                        @click="logout"
                    >
                        <span class="material-symbols-outlined">logout</span>
                        <span class="text-sm">Đăng xuất</span>
                    </button>
                </nav>
            </div>
            <div
                class="bg-primary/10 p-4 rounded-xl border border-primary/20 flex items-center justify-between"
            >
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary"
                        >support_agent</span
                    >
                    <span class="text-xs font-medium">Cần hỗ trợ?</span>
                </div>
                <a class="text-xs font-bold underline" href="#">Liên hệ ngay</a>
            </div>
        </aside>

        <section class="flex-1 flex flex-col gap-8">
            <div class="mb-8">
                <h2 class="text-3xl font-black tracking-tight text-[#181611]">
                    Lịch sử đơn hàng
                </h2>
                <p class="text-slate-600 mt-1">
                    Theo dõi và quản lý các đơn đặt hàng của bạn
                </p>
            </div>

            <div class="mb-8 border-b border-slate-200 overflow-x-auto">
                <div class="flex gap-8 min-w-max">
                    <a
                        class="pb-4 border-b-2 border-primary text-[#181611] font-bold text-sm"
                        href="#"
                        >Tất cả</a
                    >
                    <a
                        class="pb-4 border-b-2 border-transparent text-slate-500 hover:text-[#181611] transition-colors font-medium text-sm"
                        href="#"
                        >Chờ thanh toán</a
                    >
                    <a
                        class="pb-4 border-b-2 border-transparent text-slate-500 hover:text-[#181611] transition-colors font-medium text-sm"
                        href="#"
                        >Đang xử lý</a
                    >
                    <a
                        class="pb-4 border-b-2 border-transparent text-slate-500 hover:text-[#181611] transition-colors font-medium text-sm"
                        href="#"
                        >Đang giao</a
                    >
                    <a
                        class="pb-4 border-b-2 border-transparent text-slate-500 hover:text-[#181611] transition-colors font-medium text-sm"
                        href="#"
                        >Hoàn thành</a
                    >
                    <a
                        class="pb-4 border-b-2 border-transparent text-slate-500 hover:text-[#181611] transition-colors font-medium text-sm"
                        href="#"
                        >Đã hủy</a
                    >
                </div>
            </div>

            <div class="space-y-6">
                <div
                    class="bg-white rounded-xl overflow-hidden shadow-sm border border-slate-100"
                >
                    <div
                        class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/30"
                    >
                        <div class="flex gap-4 items-center">
                            <span class="text-sm font-bold text-primary"
                                >#BEE-98210</span
                            >
                            <span class="text-xs text-slate-300">|</span>
                            <span class="text-sm text-slate-500"
                                >Ngày đặt: 24/05/2024</span
                            >
                        </div>
                        <span
                            class="px-3 py-1 bg-blue-50 text-blue-600 text-xs font-bold rounded-full uppercase tracking-wider"
                            >Đang xử lý</span
                        >
                    </div>
                    <div class="p-6 flex flex-col @container">
                        <div class="flex items-center gap-4 mb-6">
                            <div
                                class="size-20 rounded-lg bg-slate-100 bg-cover bg-center border border-slate-50"
                                style="
                                    background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuA1HzIFYNKSQzZNcdq8NFFLY_Lf88ziIpvnpjvgGsIjzZxvKHGdbuy4daJVZwJP_QZ9sRzpKc3_4wQAsqvhhnYratS6-d2vbnDWD0e84Z-81H6kefFN9GuB0Am3DdPp9Ugu5ds2XJeJNqd5KzimORXdYw8BUnxo_qu6VlojFJKGCFXdxP3FH4IQm-XCp2Wzb1-QG_QyEK927FGwf0LjmPN9iKJCQOCoNZ8D9mKWtWOdyDoaGWIXftpm2sYgFUfkXJpPx8mvrz32n0Q&quot;);
                                "
                            ></div>
                            <div class="flex-1">
                                <h4 class="font-bold text-[#181611]">
                                    iPhone 15 Pro Max 256GB - Titan Tự Nhiên
                                </h4>
                                <p class="text-sm text-slate-500">
                                    Số lượng: 1
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-lg text-[#181611]">
                                    32.990.000đ
                                </p>
                            </div>
                        </div>
                        <div
                            class="flex flex-col sm:flex-row justify-between items-start sm:items-center pt-4 border-t border-slate-50 gap-4"
                        >
                            <div>
                                <p class="text-sm text-slate-500">
                                    Tổng thanh toán:
                                </p>
                                <p class="text-xl font-black text-primary">
                                    32.990.000đ
                                </p>
                            </div>
                            <div class="flex gap-3 w-full sm:w-auto">
                                <button
                                    class="flex-1 sm:flex-none px-6 py-2.5 bg-rose-50 text-rose-600 text-sm font-bold rounded-lg border border-rose-100 hover:bg-rose-100 transition-colors"
                                >
                                    Hủy đơn hàng
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-white rounded-xl overflow-hidden shadow-sm border border-slate-100"
                >
                    <div
                        class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/30"
                    >
                        <div class="flex gap-4 items-center">
                            <span class="text-sm font-bold text-primary"
                                >#BEE-87123</span
                            >
                            <span class="text-xs text-slate-300">|</span>
                            <span class="text-sm text-slate-500"
                                >Ngày đặt: 20/05/2024</span
                            >
                        </div>
                        <span
                            class="px-3 py-1 bg-amber-50 text-amber-600 text-xs font-bold rounded-full uppercase tracking-wider"
                            >Đang giao</span
                        >
                    </div>
                    <div class="p-6 flex flex-col">
                        <div class="flex items-center gap-4 mb-6">
                            <div
                                class="size-20 rounded-lg bg-slate-100 bg-cover bg-center border border-slate-50"
                                style="
                                    background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuD5a5D0ssuTbV5WyoX2z_bERe99ipuxO81wHa78T9mFrJnogdW_6gdpAmnSnBMyFHFG9n-3ZEWBy3leFTzXbpWS5uQo2g6M9EtpR0IBeVzdKw4eHTjVZL-8QbgvNd6LH8xYYu4OujfcvUlETE7tFLRGK-mmU9yvQd2g2Zge4nGq82SOYaDjyZd6bBAY0IE8Fq2mPZRgnDMZxheOcd1pGPnadkW2qx2RURM85hcAspcQPgGsicmZqe9MgEDLX0jOHvW-b2TpCeb177s&quot;);
                                "
                            ></div>
                            <div class="flex-1">
                                <h4 class="font-bold text-[#181611]">
                                    AirPods Pro (Gen 2) MagSafe USB-C
                                </h4>
                                <p class="text-sm text-slate-500">
                                    Số lượng: 1
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-lg text-[#181611]">
                                    5.490.000đ
                                </p>
                            </div>
                        </div>
                        <div
                            class="flex flex-col sm:flex-row justify-between items-start sm:items-center pt-4 border-t border-slate-50 gap-4"
                        >
                            <div>
                                <p class="text-sm text-slate-500">
                                    Tổng thanh toán:
                                </p>
                                <p class="text-xl font-black text-primary">
                                    5.490.000đ
                                </p>
                            </div>
                            <div class="flex gap-3 w-full sm:w-auto">
                                <button
                                    class="flex-1 sm:flex-none px-6 py-2.5 bg-primary text-[#181611] text-sm font-bold rounded-lg hover:brightness-95 transition-all shadow-md shadow-primary/10"
                                >
                                    Đã nhận được hàng
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-white rounded-xl overflow-hidden shadow-sm border border-slate-100"
                >
                    <div
                        class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/30"
                    >
                        <div class="flex gap-4 items-center">
                            <span class="text-sm font-bold text-primary"
                                >#BEE-76543</span
                            >
                            <span class="text-xs text-slate-300">|</span>
                            <span class="text-sm text-slate-500"
                                >Ngày đặt: 10/05/2024</span
                            >
                        </div>
                        <span
                            class="px-3 py-1 bg-emerald-50 text-emerald-600 text-xs font-bold rounded-full uppercase tracking-wider"
                            >Hoàn thành</span
                        >
                    </div>
                    <div class="p-6 flex flex-col">
                        <div class="flex items-center gap-4 mb-6">
                            <div
                                class="size-20 rounded-lg bg-slate-100 bg-cover bg-center border border-slate-50"
                                style="
                                    background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuDX15E9zf64l1PEsd1v2FHOvoEC1-dSTqcyHcSiBMbiXU-kkMhoHNK4hb7KlegdCLMhWutJqeF1srhYX9SRogesZBW5sY204jXFPqz9kmB-_cCPYN70A49w3IkBZuU8MZRCHjqdUw-BY_kI4iWvsWKeJ2dsYciNyaY24yO3JudYn0JDgTgdm3z5qgoBkfNzKjxieOdSqSAXoZ1XZvEPAZFWcu-5YMsl5kWDorXnqwp50y9G1RvTR6WffEBVQ9XCi3OdufRJ-r94DHA&quot;);
                                "
                            ></div>
                            <div class="flex-1">
                                <h4 class="font-bold text-[#181611]">
                                    Samsung Galaxy S24 Ultra 512GB
                                </h4>
                                <p class="text-sm text-slate-500">
                                    Số lượng: 1
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-lg text-[#181611]">
                                    28.490.000đ
                                </p>
                            </div>
                        </div>
                        <div
                            class="flex flex-col sm:flex-row justify-between items-start sm:items-center pt-4 border-t border-slate-50 gap-4"
                        >
                            <div>
                                <p class="text-sm text-slate-500">
                                    Tổng thanh toán:
                                </p>
                                <p class="text-xl font-black text-primary">
                                    28.490.000đ
                                </p>
                            </div>
                            <div class="flex gap-3 w-full sm:w-auto">
                                <button
                                    class="flex-1 sm:flex-none px-6 py-2.5 border-2 border-[#181611] bg-primary text-[#181611] text-sm font-bold rounded-lg hover:bg-primary/90 transition-colors"
                                >
                                    Mua lại
                                </button>
                                <button
                                    class="flex-1 sm:flex-none px-6 py-2.5 border-2 border-[#181611] bg-primary text-[#181611] text-sm font-bold rounded-lg hover:bg-primary/90 transition-colors"
                                >
                                    Đánh giá
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="hidden flex-col items-center justify-center py-20 bg-white rounded-xl border border-dashed border-slate-200"
                >
                    <span
                        class="material-symbols-outlined text-6xl text-slate-200 mb-4"
                        >shopping_bag</span
                    >
                    <p class="text-lg font-medium text-slate-400">
                        Chưa có đơn hàng nào
                    </p>
                    <button
                        class="mt-6 px-8 py-3 bg-primary text-[#181611] font-bold rounded-lg shadow-sm"
                    >
                        Khám phá sản phẩm
                    </button>
                </div>
            </div>
        </section>
    </main>
</template>

<script setup>
import { computed, onMounted, reactive } from "vue";
import { useRoute, useRouter } from "vue-router";

const router = useRouter();
const route = useRoute();
const isAccountActive = computed(() => route.path === "/account");
const isOrderHistoryActive = computed(() => route.path === "/order-history");
const isWalletActive = computed(() => route.path === "/bee-pay");
const isBeePointsActive = computed(() => route.path === "/bee-points");
const isNotificationCenterActive = computed(
    () => route.path === "/notification-center",
);
const isWishlistActive = computed(() => route.path === "/wishlist");
const fallbackAvatar =
    "https://lh3.googleusercontent.com/aida-public/AB6AXuBYnPXLN2eTDLLen3xPtGroayxBzNJQvPa2rTdIsN0y0w9_5GyX8cRFUqmtFd_EbAc4e4yMeXnsFyoRyd4O9DqEMtMrSIzhXtoCi6NHnEJ3jeQ0Cw_5ptgxvEQsgHAn2p4ZNlYB6N4CMZOV3pxhTOUa3ATe7bZJ_AJqRUQkqJjAiF71b10BlkRRfdaqRFp4K4rSMlJBqKvR6wKeBYQrjUdrFErrE07Do2AuJPQo__yMGXO_sfRxjv9RzUpAmZ7kgqwNOLWApAt7ArM";
const profile = reactive({
    name: "",
    roleLabel: "Thành viên",
    avatarUrl: "",
});

const loadProfile = () => {
    const stored = localStorage.getItem("profile");
    if (!stored) {
        return;
    }
    try {
        const user = JSON.parse(stored);
        profile.name = user.name || "";
        profile.roleLabel = user.role ? `Vai trò: ${user.role}` : "Thành viên";
        profile.avatarUrl = user.avatarUrl || "";
    } catch (error) {
        profile.roleLabel = "Thành viên";
    }
};

const logout = () => {
    localStorage.removeItem("auth_token");
    window.dispatchEvent(new Event("auth-changed"));
    router.push("/login");
};

onMounted(loadProfile);
</script>
