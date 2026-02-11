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
            <div class="flex flex-col gap-1">
                <h1
                    class="text-3xl font-black tracking-tight text-[#181611] uppercase"
                >
                    Quản lý tài khoản
                </h1>
                <p class="text-gray-500">
                    Quản lý thông tin cá nhân và cài đặt bảo mật của bạn.
                </p>
                <p v-if="errorMessage" class="text-sm text-red-600">
                    {{ errorMessage }}
                </p>
                <p v-if="successMessage" class="text-sm text-green-600">
                    {{ successMessage }}
                </p>
            </div>

            <div
                class="bg-white rounded-xl border border-[#e5e7eb] shadow-sm overflow-hidden"
            >
                <div
                    class="p-6 border-b border-[#e5e7eb] flex items-center justify-between"
                >
                    <h2 class="text-xl font-bold flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            >id_card</span
                        >
                        Thông tin cá nhân
                    </h2>
                </div>
                <div class="p-8">
                    <div
                        class="flex flex-col md:flex-row items-center gap-6 mb-10"
                    >
                        <div class="relative group">
                            <div
                                class="size-32 rounded-full bg-cover bg-center ring-4 ring-primary/20"
                                :style="{
                                    backgroundImage: `url(${profile.avatarUrl || fallbackAvatar})`,
                                }"
                            ></div>
                            <input
                                ref="avatarInput"
                                type="file"
                                accept="image/*"
                                class="hidden"
                                @change="handleAvatarChange"
                            />
                            <button
                                class="absolute bottom-1 right-1 bg-primary text-black p-2 rounded-full shadow-lg hover:scale-110 transition-transform"
                                type="button"
                                @click="triggerAvatarSelect"
                            >
                                <span class="material-symbols-outlined text-sm"
                                    >edit</span
                                >
                            </button>
                        </div>
                        <div class="text-center md:text-left">
                            <h4 class="text-2xl font-bold">
                                {{ profile.name || "Người dùng" }}
                            </h4>
                            <p class="text-gray-500 text-sm">
                                {{ profile.summary || "Thành viên" }}
                            </p>
                            <button
                                class="mt-3 px-4 py-1.5 border-2 border-primary text-xs font-bold rounded-lg hover:bg-primary transition-colors"
                                type="button"
                                @click="triggerAvatarSelect"
                            >
                                Đổi ảnh đại diện
                            </button>
                        </div>
                    </div>

                    <form
                        class="grid grid-cols-1 md:grid-cols-2 gap-6"
                        @submit.prevent="updateProfile"
                    >
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-bold text-gray-700"
                                >Họ và tên</label
                            >
                            <input
                                class="bg-gray-50 border-[#e5e7eb] rounded-lg focus:ring-primary focus:border-primary"
                                type="text"
                                v-model="profile.name"
                            />
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-bold text-gray-700"
                                >Địa chỉ Email</label
                            >
                            <input
                                class="bg-gray-50 border-[#e5e7eb] rounded-lg focus:ring-primary focus:border-primary"
                                type="email"
                                v-model="profile.email"
                            />
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-bold text-gray-700"
                                >Số điện thoại</label
                            >
                            <input
                                class="bg-gray-50 border-[#e5e7eb] rounded-lg focus:ring-primary focus:border-primary"
                                type="tel"
                                v-model="profile.phone"
                            />
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-bold text-gray-700"
                                >Địa chỉ</label
                            >
                            <input
                                class="bg-gray-50 border-[#e5e7eb] rounded-lg focus:ring-primary focus:border-primary"
                                type="text"
                                v-model="profile.address"
                            />
                        </div>
                        <div class="md:col-span-2 flex justify-end">
                            <button
                                class="bg-primary hover:bg-yellow-400 text-black font-bold py-3 px-8 rounded-lg shadow-md transition-all active:scale-95"
                                type="submit"
                                :disabled="isSaving"
                            >
                                {{ isSaving ? "Đang lưu..." : "Lưu thay đổi" }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div
                class="bg-white rounded-xl border border-[#e5e7eb] shadow-sm overflow-hidden"
            >
                <div
                    class="p-6 border-b border-[#e5e7eb] flex items-center justify-between"
                >
                    <h2 class="text-xl font-bold flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            >lock</span
                        >
                        Cài đặt bảo mật
                    </h2>
                </div>
                <div class="p-8">
                    <div
                        class="mb-6 p-4 bg-primary/10 border-l-4 border-primary rounded-r-lg"
                    >
                        <p class="text-sm font-medium">
                            Để bảo vệ tài khoản, hãy đảm bảo mật khẩu của bạn
                            dài ít nhất 12 ký tự với sự kết hợp của chữ cái, số
                            và ký hiệu.
                        </p>
                    </div>
                    <form class="space-y-6 max-w-xl">
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-bold text-gray-700"
                                >Mật khẩu hiện tại</label
                            >
                            <div class="relative">
                                <input
                                    class="w-full bg-gray-50 border-[#e5e7eb] rounded-lg focus:ring-primary focus:border-primary"
                                    placeholder="••••••••••••"
                                    :type="
                                        showCurrentPassword
                                            ? 'text'
                                            : 'password'
                                    "
                                />
                                <span
                                    class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 cursor-pointer hover:text-black"
                                    @click="
                                        showCurrentPassword =
                                            !showCurrentPassword
                                    "
                                    >{{
                                        showCurrentPassword
                                            ? "visibility_off"
                                            : "visibility"
                                    }}</span
                                >
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-bold text-gray-700"
                                    >Mật khẩu mới</label
                                >
                                <div class="relative">
                                    <input
                                        class="w-full bg-gray-50 border-[#e5e7eb] rounded-lg focus:ring-primary focus:border-primary"
                                        placeholder="Nhập mật khẩu mới"
                                        :type="
                                            showNewPassword
                                                ? 'text'
                                                : 'password'
                                        "
                                    />
                                    <span
                                        class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 cursor-pointer hover:text-black"
                                        @click="
                                            showNewPassword = !showNewPassword
                                        "
                                        >{{
                                            showNewPassword
                                                ? "visibility_off"
                                                : "visibility"
                                        }}</span
                                    >
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-bold text-gray-700"
                                    >Xác nhận mật khẩu mới</label
                                >
                                <div class="relative">
                                    <input
                                        class="w-full bg-gray-50 border-[#e5e7eb] rounded-lg focus:ring-primary focus:border-primary"
                                        placeholder="Nhập lại mật khẩu mới"
                                        :type="
                                            showConfirmPassword
                                                ? 'text'
                                                : 'password'
                                        "
                                    />
                                    <span
                                        class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 cursor-pointer hover:text-black"
                                        @click="
                                            showConfirmPassword =
                                                !showConfirmPassword
                                        "
                                        >{{
                                            showConfirmPassword
                                                ? "visibility_off"
                                                : "visibility"
                                        }}</span
                                    >
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-4">
                            <p class="text-xs text-gray-500">
                                Thay đổi lần cuối: 3 tháng trước
                            </p>
                            <button
                                class="bg-primary hover:bg-yellow-400 text-black font-bold py-3 px-8 rounded-lg shadow-md transition-all"
                                type="submit"
                                disabled
                            >
                                Cập nhật mật khẩu
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-red-50 rounded-xl border border-red-200 p-6">
                <div
                    class="flex flex-col md:flex-row items-center justify-between gap-4"
                >
                    <div>
                        <h4 class="text-red-600 font-bold text-lg">
                            Vô hiệu hóa tài khoản
                        </h4>
                        <p class="text-sm text-red-500/80">
                            Một khi bạn xóa tài khoản, sẽ không thể hoàn tác.
                            Hãy chắc chắn về quyết định này.
                        </p>
                    </div>
                    <button
                        class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-6 rounded-lg transition-colors"
                    >
                        Xóa tài khoản
                    </button>
                </div>
            </div>
        </section>
    </main>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from "vue";
import { useRoute, useRouter } from "vue-router";

const errorMessage = ref("");
const successMessage = ref("");
const isSaving = ref(false);
const avatarInput = ref(null);
const showCurrentPassword = ref(false);
const showNewPassword = ref(false);
const showConfirmPassword = ref(false);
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
    email: "",
    phone: "",
    address: "",
    summary: "",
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
        profile.email = user.email || "";
        profile.phone = user.phone || "";
        profile.address = user.address || "";
        profile.summary = user.address ? `${user.address}` : "Thành viên";
        profile.roleLabel = user.role ? `Vai trò: ${user.role}` : "Thành viên";
        profile.avatarUrl = user.avatarUrl || "";
    } catch (error) {
        errorMessage.value = "Không thể tải thông tin tài khoản.";
    }
};

const updateProfile = async () => {
    errorMessage.value = "";
    successMessage.value = "";
    isSaving.value = true;
    try {
        const payload = {
            name: profile.name,
            email: profile.email,
            phone: profile.phone,
            address: profile.address,
            avatarUrl: profile.avatarUrl,
            role: "customer",
        };
        localStorage.setItem("profile", JSON.stringify(payload));
        profile.summary = profile.address ? `${profile.address}` : "Thành viên";
        profile.roleLabel = "Thành viên";
        successMessage.value = "Đã cập nhật thông tin tài khoản.";
    } catch (error) {
        errorMessage.value = "Cập nhật thất bại. Vui lòng thử lại.";
    } finally {
        isSaving.value = false;
    }
};

const triggerAvatarSelect = () => {
    avatarInput.value?.click();
};

const handleAvatarChange = async (event) => {
    const file = event.target.files?.[0];
    if (!file) {
        return;
    }

    errorMessage.value = "";
    successMessage.value = "";

    try {
        profile.avatarUrl = URL.createObjectURL(file);
        const payload = {
            name: profile.name,
            email: profile.email,
            phone: profile.phone,
            address: profile.address,
            avatarUrl: profile.avatarUrl,
            role: "customer",
        };
        localStorage.setItem("profile", JSON.stringify(payload));
        successMessage.value = "Đã cập nhật ảnh đại diện.";
    } catch (error) {
        errorMessage.value = "Cập nhật ảnh đại diện thất bại.";
    } finally {
        if (avatarInput.value) {
            avatarInput.value.value = "";
        }
    }
};

const logout = async () => {
    errorMessage.value = "";
    successMessage.value = "";

    localStorage.removeItem("auth_token");
    window.dispatchEvent(new Event("auth-changed"));
    router.push("/login");
};

onMounted(loadProfile);
</script>
