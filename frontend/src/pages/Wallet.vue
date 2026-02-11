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
            <div class="flex flex-wrap justify-between items-end gap-3">
                <div class="flex flex-col gap-2">
                    <h1
                        class="text-[#181611] text-3xl md:text-4xl font-black leading-tight tracking-[-0.033em]"
                    >
                        Ví điện tử Bee Pay
                    </h1>
                    <p class="text-[#8a8060] text-base font-normal">
                        Quản lý số dư, nạp tiền và theo dõi lịch sử chi tiêu của
                        bạn
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-1 space-y-6">
                    <div
                        class="rounded-xl bg-primary p-6 shadow-lg relative overflow-hidden"
                    >
                        <div
                            class="absolute top-0 right-0 w-32 h-32 opacity-10 -mr-8 -mt-8"
                        >
                            <span class="material-symbols-outlined text-[120px]"
                                >toll</span
                            >
                        </div>
                        <div class="relative z-10">
                            <p
                                class="text-[#181611]/70 text-sm font-semibold uppercase tracking-wider mb-1"
                            >
                                Số dư khả dụng
                            </p>
                            <p class="text-[#181611] text-4xl font-black mb-6">
                                5.250.000đ
                            </p>
                            <div class="flex flex-col gap-3">
                                <button
                                    class="w-full flex items-center justify-center gap-2 bg-[#181611] text-white rounded-lg h-12 font-bold hover:bg-black transition-all"
                                    type="button"
                                >
                                    <span class="material-symbols-outlined"
                                        >add_circle</span
                                    >
                                    Nạp tiền ngay
                                </button>
                                <button
                                    class="w-full flex items-center justify-center gap-2 border-2 border-[#181611]/20 text-[#181611] rounded-lg h-12 font-bold hover:bg-[#181611]/5 transition-all"
                                    type="button"
                                >
                                    <span class="material-symbols-outlined"
                                        >lock</span
                                    >
                                    Thiết lập mật khẩu ví
                                </button>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white rounded-xl p-6 shadow-sm border border-gray-100"
                    >
                        <h3 class="text-[#181611] text-lg font-bold mb-4">
                            Nạp tiền nhanh
                        </h3>
                        <div class="grid grid-cols-2 gap-3 mb-6">
                            <button
                                class="p-3 border border-gray-200 rounded-lg text-sm font-semibold hover:border-primary hover:bg-primary/5 transition-all"
                                type="button"
                            >
                                100.000đ
                            </button>
                            <button
                                class="p-3 border border-gray-200 rounded-lg text-sm font-semibold hover:border-primary hover:bg-primary/5 transition-all"
                                type="button"
                            >
                                200.000đ
                            </button>
                            <button
                                class="p-3 border border-primary bg-primary/10 rounded-lg text-sm font-bold text-[#181611]"
                                type="button"
                            >
                                500.000đ
                            </button>
                            <button
                                class="p-3 border border-gray-200 rounded-lg text-sm font-semibold hover:border-primary hover:bg-primary/5 transition-all"
                                type="button"
                            >
                                1.000.000đ
                            </button>
                            <button
                                class="p-3 border border-gray-200 rounded-lg text-sm font-semibold hover:border-primary hover:bg-primary/5 transition-all"
                                type="button"
                            >
                                2.000.000đ
                            </button>
                            <button
                                class="p-3 border border-gray-200 rounded-lg text-sm font-semibold hover:border-primary hover:bg-primary/5 transition-all"
                                type="button"
                            >
                                Khác
                            </button>
                        </div>
                        <h3 class="text-[#181611] text-lg font-bold mb-4">
                            Phương thức nạp
                        </h3>
                        <div class="space-y-3">
                            <label
                                class="flex items-center gap-4 p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-all"
                            >
                                <input
                                    checked
                                    class="text-primary focus:ring-primary h-4 w-4"
                                    name="payment"
                                    type="radio"
                                />
                                <div class="flex-1 flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 bg-blue-100 rounded flex items-center justify-center"
                                    >
                                        <span
                                            class="material-symbols-outlined text-blue-600"
                                            >account_balance</span
                                        >
                                    </div>
                                    <span class="font-medium text-[#181611]"
                                        >VNPay</span
                                    >
                                </div>
                            </label>
                            <label
                                class="flex items-center gap-4 p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-all"
                            >
                                <input
                                    class="text-primary focus:ring-primary h-4 w-4"
                                    name="payment"
                                    type="radio"
                                />
                                <div class="flex-1 flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 bg-pink-100 rounded flex items-center justify-center"
                                    >
                                        <span
                                            class="material-symbols-outlined text-pink-600"
                                            >account_balance_wallet</span
                                        >
                                    </div>
                                    <span class="font-medium text-[#181611]"
                                        >Ví MoMo</span
                                    >
                                </div>
                            </label>
                            <label
                                class="flex items-center gap-4 p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-all"
                            >
                                <input
                                    class="text-primary focus:ring-primary h-4 w-4"
                                    name="payment"
                                    type="radio"
                                />
                                <div class="flex-1 flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 bg-gray-100 rounded flex items-center justify-center"
                                    >
                                        <span
                                            class="material-symbols-outlined text-gray-600"
                                            >credit_card</span
                                        >
                                    </div>
                                    <span class="font-medium text-[#181611]"
                                        >Chuyển khoản NH</span
                                    >
                                </div>
                            </label>
                        </div>
                    </div>

                    <div
                        class="bg-white rounded-xl p-6 shadow-sm border border-gray-100"
                    >
                        <div class="flex items-center gap-3 mb-4">
                            <span class="material-symbols-outlined text-primary"
                                >security</span
                            >
                            <h3 class="text-[#181611] text-lg font-bold">
                                Bảo mật thanh toán
                            </h3>
                        </div>
                        <p class="text-sm text-gray-500 mb-4">
                            Yêu cầu mã PIN 6 số cho mỗi giao dịch thanh toán để
                            đảm bảo an toàn.
                        </p>
                        <div
                            class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"
                        >
                            <span class="text-sm font-medium">
                                Mật khẩu PIN (6 số)
                            </span>
                            <button
                                class="text-primary font-bold text-sm hover:underline"
                                type="button"
                            >
                                Thay đổi
                            </button>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-6">
                    <div
                        class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden"
                    >
                        <div
                            class="p-6 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4"
                        >
                            <h2 class="text-[#181611] text-xl font-bold">
                                Lịch sử giao dịch
                            </h2>
                            <div class="flex gap-2">
                                <button
                                    class="px-4 py-2 bg-primary text-[#181611] text-sm font-bold rounded-lg"
                                    type="button"
                                >
                                    Tất cả
                                </button>
                                <button
                                    class="px-4 py-2 bg-gray-50 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-100 transition-all"
                                    type="button"
                                >
                                    Nạp tiền
                                </button>
                                <button
                                    class="px-4 py-2 bg-gray-50 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-100 transition-all"
                                    type="button"
                                >
                                    Thanh toán
                                </button>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th
                                            class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider"
                                        >
                                            Mã GD
                                        </th>
                                        <th
                                            class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider"
                                        >
                                            Loại giao dịch / Nội dung
                                        </th>
                                        <th
                                            class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider"
                                        >
                                            Thời gian
                                        </th>
                                        <th
                                            class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider"
                                        >
                                            Số tiền
                                        </th>
                                        <th
                                            class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right"
                                        >
                                            Trạng thái
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr
                                        class="hover:bg-gray-50 transition-colors"
                                    >
                                        <td
                                            class="px-6 py-4 font-mono text-xs text-gray-500"
                                        >
                                            #BP123
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col">
                                                <span
                                                    class="text-sm font-bold text-green-600"
                                                    >Hoàn tiền đơn hàng
                                                    #BP123</span
                                                >
                                                <span
                                                    class="text-xs text-gray-400"
                                                    >Sản phẩm lỗi - Trả
                                                    hàng</span
                                                >
                                            </div>
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm text-gray-600"
                                        >
                                            14:20 25/10/2023
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm font-black text-green-600"
                                        >
                                            +1.250.000đ
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800"
                                            >
                                                Thành công
                                            </span>
                                        </td>
                                    </tr>
                                    <tr
                                        class="hover:bg-gray-50 transition-colors"
                                    >
                                        <td
                                            class="px-6 py-4 font-mono text-xs text-gray-500"
                                        >
                                            #NT987
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col">
                                                <span
                                                    class="text-sm font-bold text-[#181611]"
                                                    >Nạp tiền ví Bee Pay</span
                                                >
                                                <span
                                                    class="text-xs text-gray-400"
                                                    >Qua VNPay</span
                                                >
                                            </div>
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm text-gray-600"
                                        >
                                            09:15 24/10/2023
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm font-black text-blue-600"
                                        >
                                            +500.000đ
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800"
                                            >
                                                Thành công
                                            </span>
                                        </td>
                                    </tr>
                                    <tr
                                        class="hover:bg-gray-50 transition-colors"
                                    >
                                        <td
                                            class="px-6 py-4 font-mono text-xs text-gray-500"
                                        >
                                            #TT054
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col">
                                                <span
                                                    class="text-sm font-bold text-[#181611]"
                                                    >Thanh toán đơn hàng</span
                                                >
                                                <span
                                                    class="text-xs text-gray-400"
                                                    >iPhone 15 Pro Max
                                                    256GB</span
                                                >
                                            </div>
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm text-gray-600"
                                        >
                                            18:45 22/10/2023
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm font-black text-[#181611]"
                                        >
                                            -32.000.000đ
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800"
                                            >
                                                Thành công
                                            </span>
                                        </td>
                                    </tr>
                                    <tr
                                        class="hover:bg-gray-50 transition-colors"
                                    >
                                        <td
                                            class="px-6 py-4 font-mono text-xs text-gray-500"
                                        >
                                            #NT001
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col">
                                                <span
                                                    class="text-sm font-bold text-[#181611]"
                                                    >Nạp tiền ví Bee Pay</span
                                                >
                                                <span
                                                    class="text-xs text-gray-400"
                                                    >Qua MoMo</span
                                                >
                                            </div>
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm text-gray-600"
                                        >
                                            Vừa xong
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm font-black text-blue-600"
                                        >
                                            +100.000đ
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-orange-100 text-orange-800"
                                            >
                                                Đang xử lý
                                            </span>
                                        </td>
                                    </tr>
                                    <tr
                                        class="hover:bg-gray-50 transition-colors"
                                    >
                                        <td
                                            class="px-6 py-4 font-mono text-xs text-gray-500"
                                        >
                                            #BP111
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col">
                                                <span
                                                    class="text-sm font-bold text-green-600"
                                                    >Hoàn tiền đơn hàng
                                                    #BP111</span
                                                >
                                                <span
                                                    class="text-xs text-gray-400"
                                                    >Đơn hàng bị hủy</span
                                                >
                                            </div>
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm text-gray-600"
                                        >
                                            20/10/2023
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm font-black text-green-600"
                                        >
                                            +450.000đ
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800"
                                            >
                                                Thành công
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div
                            class="p-6 border-t border-gray-100 flex justify-center"
                        >
                            <button
                                class="text-primary font-bold text-sm hover:underline flex items-center gap-2"
                                type="button"
                            >
                                Xem thêm giao dịch
                                <span class="material-symbols-outlined text-sm"
                                    >expand_more</span
                                >
                            </button>
                        </div>
                    </div>

                    <div
                        class="bg-gray-900 rounded-xl p-6 text-white flex items-center justify-between"
                    >
                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center"
                            >
                                <span
                                    class="material-symbols-outlined text-primary"
                                    >contact_support</span
                                >
                            </div>
                            <div>
                                <p class="font-bold">
                                    Cần hỗ trợ về giao dịch?
                                </p>
                                <p class="text-sm text-gray-400">
                                    Liên hệ ngay hotline 1900 8888 hoặc chat với
                                    hỗ trợ viên
                                </p>
                            </div>
                        </div>
                        <button
                            class="bg-primary text-[#181611] px-6 py-2 rounded-lg font-bold text-sm hover:brightness-110"
                            type="button"
                        >
                            Hỗ trợ
                        </button>
                    </div>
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
