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
            <div class="flex flex-col gap-2">
                <div class="flex items-center gap-2 text-primary">
                    <span class="material-symbols-outlined">stars</span>
                    <span class="text-sm font-bold uppercase tracking-widest"
                        >Chương trình khách hàng thân thiết</span
                    >
                </div>
                <h1
                    class="text-[#181711] text-4xl md:text-5xl font-black leading-tight tracking-tight"
                >
                    Tích điểm và Đổi quà Bee Point
                </h1>
                <p class="text-[#8a8360] text-lg max-w-2xl">
                    Quản lý điểm thưởng và nhận những ưu đãi độc quyền dành
                    riêng cho thành viên Bee Phone.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div
                    class="lg:col-span-2 p-1 bg-gradient-to-br from-primary via-yellow-200 to-yellow-500 rounded-xl"
                >
                    <div
                        class="bg-white rounded-lg p-6 h-full flex flex-col md:flex-row gap-8 items-center"
                    >
                        <div class="relative flex-shrink-0">
                            <div
                                class="size-32 rounded-full bg-primary/20 flex items-center justify-center border-4 border-primary"
                            >
                                <span
                                    class="material-symbols-outlined text-primary text-6xl"
                                    >workspace_premium</span
                                >
                            </div>
                            <div
                                class="absolute -bottom-2 -right-2 bg-primary text-[#181711] text-xs font-black px-3 py-1 rounded-full shadow-lg"
                            >
                                HẠNG VÀNG
                            </div>
                        </div>
                        <div class="flex-1 space-y-4 w-full">
                            <div class="flex justify-between items-end">
                                <div>
                                    <p
                                        class="text-[#8a8360] text-sm font-medium uppercase tracking-wider"
                                    >
                                        Số dư hiện tại
                                    </p>
                                    <p
                                        class="text-4xl font-black text-[#181711] flex items-center gap-2"
                                    >
                                        1.250
                                        <span
                                            class="text-primary text-2xl font-bold italic"
                                            >Bee Points</span
                                        >
                                    </p>
                                </div>
                                <button
                                    class="bg-primary hover:bg-yellow-500 text-[#181711] px-4 py-2 rounded-lg font-bold text-sm transition-all transform hover:scale-105"
                                    type="button"
                                >
                                    Đặc quyền của bạn
                                </button>
                            </div>
                            <div class="space-y-2">
                                <div
                                    class="flex justify-between text-sm font-bold"
                                >
                                    <span class="text-[#181711]">
                                        Tiến trình thăng hạng Kim cương
                                    </span>
                                    <span class="text-primary">65%</span>
                                </div>
                                <div
                                    class="h-4 bg-[#e6e4db] rounded-full overflow-hidden"
                                >
                                    <div
                                        class="h-full bg-primary shadow-[0_0_10px_rgba(244,209,37,0.5)]"
                                        style="width: 65%"
                                    ></div>
                                </div>
                                <p class="text-[#8a8360] text-xs">
                                    Cần thêm 750 Bee Points để nhận ưu đãi Hạng
                                    Kim cương (Giảm thêm 5% cho phụ kiện)
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-[#181711] text-white rounded-xl p-6 flex flex-col justify-center items-center text-center space-y-4 border-2 border-primary/20"
                >
                    <div
                        class="size-16 bg-primary/10 rounded-full flex items-center justify-center"
                    >
                        <span
                            class="material-symbols-outlined text-primary text-4xl"
                            >trending_up</span
                        >
                    </div>
                    <div>
                        <h3 class="text-xl font-bold">Siêu Tích Điểm</h3>
                        <p class="text-zinc-400 text-sm mt-1">
                            Tích
                            <span class="text-primary font-bold">1% điểm</span>
                            cho mỗi đơn hàng bạn đã mua
                        </p>
                    </div>
                    <div class="w-full h-px bg-zinc-800"></div>
                    <p class="text-xs text-zinc-500 italic">
                        Áp dụng cho tất cả sản phẩm Điện thoại &amp; Phụ kiện
                    </p>
                </div>
            </div>

            <section class="space-y-4">
                <div class="flex items-center gap-3">
                    <h2 class="text-2xl font-black tracking-tight">
                        Làm nhiệm vụ - Nhận thêm điểm
                    </h2>
                    <div class="h-px flex-1 bg-[#e6e4db]"></div>
                </div>
                <div
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"
                >
                    <div
                        class="p-4 bg-white border border-[#e6e4db] rounded-xl flex items-center gap-4 hover:shadow-lg transition-shadow"
                    >
                        <div
                            class="size-12 bg-primary/20 rounded-lg flex items-center justify-center text-primary"
                        >
                            <span class="material-symbols-outlined"
                                >rate_review</span
                            >
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-sm">Đánh giá sản phẩm</h4>
                            <p class="text-xs text-[#8a8360]">Nhận ngay +50đ</p>
                        </div>
                        <button
                            class="bg-[#f5f4f0] text-xs font-bold px-3 py-2 rounded-lg hover:bg-primary transition-colors"
                            type="button"
                        >
                            Thực hiện
                        </button>
                    </div>
                    <div
                        class="p-4 bg-white border border-[#e6e4db] rounded-xl flex items-center gap-4 hover:shadow-lg transition-shadow"
                    >
                        <div
                            class="size-12 bg-primary/20 rounded-lg flex items-center justify-center text-primary"
                        >
                            <span class="material-symbols-outlined"
                                >group_add</span
                            >
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-sm">Giới thiệu bạn bè</h4>
                            <p class="text-xs text-[#8a8360]">
                                Nhận ngay +100đ
                            </p>
                        </div>
                        <button
                            class="bg-[#f5f4f0] text-xs font-bold px-3 py-2 rounded-lg hover:bg-primary transition-colors"
                            type="button"
                        >
                            Gửi link
                        </button>
                    </div>
                    <div
                        class="p-4 bg-white border border-[#e6e4db] rounded-xl flex items-center gap-4 hover:shadow-lg transition-shadow"
                    >
                        <div
                            class="size-12 bg-primary/20 rounded-lg flex items-center justify-center text-primary"
                        >
                            <span class="material-symbols-outlined"
                                >smartphone</span
                            >
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-sm">
                                Cài đặt App Bee Phone
                            </h4>
                            <p class="text-xs text-[#8a8360]">
                                Nhận ngay +200đ
                            </p>
                        </div>
                        <button
                            class="bg-[#f5f4f0] text-xs font-bold px-3 py-2 rounded-lg hover:bg-primary transition-colors"
                            type="button"
                        >
                            Cài ngay
                        </button>
                    </div>
                </div>
            </section>

            <section class="space-y-6">
                <div
                    class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4"
                >
                    <h2 class="text-2xl font-black tracking-tight">
                        Kho quà tặng Bee Point
                    </h2>
                    <div class="flex gap-2">
                        <span
                            class="px-4 py-1.5 bg-primary text-[#181711] text-xs font-bold rounded-full cursor-pointer"
                            >Tất cả</span
                        >
                        <span
                            class="px-4 py-1.5 bg-white border border-[#e6e4db] text-xs font-bold rounded-full cursor-pointer hover:bg-primary transition-colors"
                            >Mã giảm giá</span
                        >
                        <span
                            class="px-4 py-1.5 bg-white border border-[#e6e4db] text-xs font-bold rounded-full cursor-pointer hover:bg-primary transition-colors"
                            >Quà vật lý</span
                        >
                    </div>
                </div>
                <div
                    class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6"
                >
                    <div
                        class="group bg-white rounded-xl overflow-hidden border border-[#e6e4db] flex flex-col hover:border-primary transition-all"
                    >
                        <div
                            class="aspect-[4/3] bg-gradient-to-br from-yellow-100 to-primary/30 flex items-center justify-center relative overflow-hidden"
                        >
                            <span
                                class="material-symbols-outlined text-primary text-6xl group-hover:scale-110 transition-transform"
                                >confirmation_number</span
                            >
                            <div
                                class="absolute top-2 right-2 bg-white px-2 py-1 rounded-md text-[10px] font-bold"
                            >
                                VOUCHER
                            </div>
                        </div>
                        <div class="p-4 flex flex-col flex-1 gap-2">
                            <h4 class="font-bold text-sm line-clamp-2">
                                Voucher Giảm Giá 50.000đ
                            </h4>
                            <p class="text-xs text-[#8a8360]">
                                Áp dụng cho đơn từ 200k
                            </p>
                            <div
                                class="mt-auto pt-4 flex items-center justify-between"
                            >
                                <span class="text-primary font-black text-lg"
                                    >500đ</span
                                >
                                <button
                                    class="bg-primary hover:bg-yellow-500 text-[#181711] text-xs font-black px-4 py-2 rounded-lg transition-colors"
                                    type="button"
                                >
                                    Đổi ngay
                                </button>
                            </div>
                        </div>
                    </div>
                    <div
                        class="group bg-white rounded-xl overflow-hidden border border-[#e6e4db] flex flex-col hover:border-primary transition-all"
                    >
                        <div
                            class="aspect-[4/3] bg-gradient-to-br from-yellow-100 to-primary/30 flex items-center justify-center relative overflow-hidden"
                        >
                            <span
                                class="material-symbols-outlined text-primary text-6xl group-hover:scale-110 transition-transform"
                                >local_shipping</span
                            >
                            <div
                                class="absolute top-2 right-2 bg-white px-2 py-1 rounded-md text-[10px] font-bold"
                            >
                                VOUCHER
                            </div>
                        </div>
                        <div class="p-4 flex flex-col flex-1 gap-2">
                            <h4 class="font-bold text-sm line-clamp-2">
                                Voucher Miễn Phí Vận Chuyển
                            </h4>
                            <p class="text-xs text-[#8a8360]">
                                Tối đa 30.000đ cho mọi đơn
                            </p>
                            <div
                                class="mt-auto pt-4 flex items-center justify-between"
                            >
                                <span class="text-primary font-black text-lg"
                                    >200đ</span
                                >
                                <button
                                    class="bg-primary hover:bg-yellow-500 text-[#181711] text-xs font-black px-4 py-2 rounded-lg transition-colors"
                                    type="button"
                                >
                                    Đổi ngay
                                </button>
                            </div>
                        </div>
                    </div>
                    <div
                        class="group bg-white rounded-xl overflow-hidden border border-[#e6e4db] flex flex-col hover:border-primary transition-all"
                    >
                        <div
                            class="aspect-[4/3] bg-background-light flex items-center justify-center relative overflow-hidden"
                        >
                            <div
                                class="w-full h-full bg-cover bg-center group-hover:scale-105 transition-transform"
                                style="
                                    background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuD60HvllXzsK17ds4iyx4YiDrnFp2SP21MLp8EEtC-ivAkBXyLuCdP3JIOKfRTlfcNlXT6tb5M1-KF-KPdU-By1t6u5aZIreLafRgFXWH-YLd08X_tRpH54rLaneO74Sk0r6iVBbWn9J0-IYJTLjDDJq61Hl-66k4me0_TF2KK6t2gBswxMcEQqzJWHFlrheK3NLvBmsGLOTqI1mQHc0mv3K6a3gEv6TC7s6QtRgy6aY6e8JtIz_8rPllp_dYOYI_aR0GykJ1wlagk&quot;);
                                "
                            ></div>
                            <div
                                class="absolute top-2 right-2 bg-white px-2 py-1 rounded-md text-[10px] font-bold uppercase"
                            >
                                Phụ kiện
                            </div>
                        </div>
                        <div class="p-4 flex flex-col flex-1 gap-2">
                            <h4 class="font-bold text-sm line-clamp-2">
                                Ốp Lưng Bee Phone Limited
                            </h4>
                            <p class="text-xs text-[#8a8360]">
                                Chống sốc cao cấp
                            </p>
                            <div
                                class="mt-auto pt-4 flex items-center justify-between"
                            >
                                <span class="text-primary font-black text-lg"
                                    >800đ</span
                                >
                                <button
                                    class="bg-primary hover:bg-yellow-500 text-[#181711] text-xs font-black px-4 py-2 rounded-lg transition-colors"
                                    type="button"
                                >
                                    Đổi ngay
                                </button>
                            </div>
                        </div>
                    </div>
                    <div
                        class="group bg-white rounded-xl overflow-hidden border border-[#e6e4db] flex flex-col hover:border-primary transition-all"
                    >
                        <div
                            class="aspect-[4/3] bg-background-light flex items-center justify-center relative overflow-hidden"
                        >
                            <div
                                class="w-full h-full bg-cover bg-center group-hover:scale-105 transition-transform"
                                style="
                                    background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuDd8ujjtyYjNbB0gJzRcI5qWSdecv1MV6rNB1Ng92ojOu18YpQEiTH2rSuQu_JtPXyf4y9zz51fM5Z3ttpAvf-CezI9-5nGUrRmAvZkAXyuXPa_2l3B_I_Fi-JOg3TklqFTyd5i9z_5iybPkmfSqs_1xGRiFUrzeQvsRYmtoVZILxolzKJFriojoC-2_agn9OauuKoHffKdOH-rFCif91s8Om4Cu6yeYXZJcbhUTDvbq-uarhcLP1uKpN7kyFkIs5tdwv34x0jz69I&quot;);
                                "
                            ></div>
                            <div
                                class="absolute top-2 right-2 bg-white px-2 py-1 rounded-md text-[10px] font-bold uppercase"
                            >
                                Tai nghe
                            </div>
                        </div>
                        <div class="p-4 flex flex-col flex-1 gap-2">
                            <h4 class="font-bold text-sm line-clamp-2">
                                Tai Nghe Không Dây BeeBuds
                            </h4>
                            <p class="text-xs text-[#8a8360]">
                                Âm thanh chân thực
                            </p>
                            <div
                                class="mt-auto pt-4 flex items-center justify-between"
                            >
                                <span class="text-primary font-black text-lg"
                                    >2.500đ</span
                                >
                                <button
                                    class="bg-gray-200 text-gray-400 text-xs font-black px-4 py-2 rounded-lg cursor-not-allowed"
                                    type="button"
                                >
                                    Chưa đủ điểm
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-black tracking-tight">
                        Lịch sử điểm thưởng
                    </h2>
                    <button
                        class="text-primary text-sm font-bold flex items-center gap-1 hover:underline"
                        type="button"
                    >
                        Xem tất cả
                        <span class="material-symbols-outlined text-sm"
                            >arrow_forward</span
                        >
                    </button>
                </div>
                <div
                    class="bg-white border border-[#e6e4db] rounded-xl overflow-hidden"
                >
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#f5f4f0] text-[#8a8360] font-bold">
                            <tr>
                                <th class="px-6 py-4">Ngày</th>
                                <th class="px-6 py-4">Nội dung giao dịch</th>
                                <th class="px-6 py-4 text-right">Biến động</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#e6e4db]">
                            <tr class="hover:bg-[#f8f8f5] transition-colors">
                                <td class="px-6 py-4 font-medium">
                                    12/10/2023
                                </td>
                                <td class="px-6 py-4">
                                    Mua iPhone 15 Pro Max (Đơn hàng #BP2024)
                                </td>
                                <td
                                    class="px-6 py-4 text-right font-bold text-green-500"
                                >
                                    +350đ
                                </td>
                            </tr>
                            <tr class="hover:bg-[#f8f8f5] transition-colors">
                                <td class="px-6 py-4 font-medium">
                                    10/10/2023
                                </td>
                                <td class="px-6 py-4">
                                    Đánh giá Ốp lưng Magsafe
                                </td>
                                <td
                                    class="px-6 py-4 text-right font-bold text-green-500"
                                >
                                    +50đ
                                </td>
                            </tr>
                            <tr class="hover:bg-[#f8f8f5] transition-colors">
                                <td class="px-6 py-4 font-medium">
                                    05/10/2023
                                </td>
                                <td class="px-6 py-4">Đổi Voucher 100k</td>
                                <td
                                    class="px-6 py-4 text-right font-bold text-red-500"
                                >
                                    -1.000đ
                                </td>
                            </tr>
                            <tr class="hover:bg-[#f8f8f5] transition-colors">
                                <td class="px-6 py-4 font-medium">
                                    01/10/2023
                                </td>
                                <td class="px-6 py-4">
                                    Điểm thưởng đăng ký thành viên mới
                                </td>
                                <td
                                    class="px-6 py-4 text-right font-bold text-green-500"
                                >
                                    +100đ
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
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
