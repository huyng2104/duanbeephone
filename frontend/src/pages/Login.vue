<template>
    <div class="flex min-h-screen w-full">
        <div
            class="hidden lg:flex w-1/2 relative bg-primary items-center justify-center overflow-hidden"
        >
            <div
                class="absolute inset-0 bg-cover bg-center mix-blend-multiply opacity-80"
                style="
                    background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuABOJe5BhSrKCtRuc4KVlD3-ESOAPgZRYrq5HmUV6MR27I_fwXQWWe7ut6GULSQBvZyiXqFJDnm0de2nqWs9sYChQzEeDtxaSux5lGQ2fl0QiRcGbcel-CJiyq0GWnbLzHzz3UozqXRC-lqCxK-8LXqLV4yt1RbA_BMkcC7kTs5zp7CMEwSFKCaTfMag63NSL3eqHHymkI77s55-J7aZrxKgYxO6Uyj50U8z9VpilCBeYzb0pkPXzCn_NdJCWsGWSImaiqm3X5DN6o&quot;);
                "
            ></div>
            <div class="relative z-10 p-12 text-black max-w-lg">
                <div class="flex items-center gap-3 mb-8">
                    <div
                        class="size-10 bg-black text-primary flex items-center justify-center rounded-lg"
                    >
                        <span class="material-symbols-outlined"
                            >rocket_launch</span
                        >
                    </div>
                    <h1 class="text-3xl font-bold tracking-tighter">
                        Bee Phone
                    </h1>
                </div>
                <h2 class="text-5xl font-black leading-tight mb-6">
                    Kết nối với Tương lai Công nghệ
                </h2>
                <p class="text-lg font-medium opacity-90">
                    Gia nhập "tổ ong" và nhận quyền truy cập độc quyền vào các
                    cải tiến di động mới nhất, phụ kiện và phần thưởng dành
                    riêng cho thành viên.
                </p>
                <div class="mt-12 flex gap-4">
                    <div class="flex -space-x-3">
                        <img
                            alt="User avatar 1"
                            class="h-10 w-10 rounded-full border-2 border-primary"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCHi4eJeZK4YH75F1I7FxezAoLkPviAIYsf42DoMiN8q2wsNFQdix1epk2klC2rccfhk0EdegVbNYUR6swsSvvTkboVAyxXOc0cXEXCr-hPXG_EuGROCjgN7xYfZNssoEqd1NwYAx3wsn_TzmyStnR6f08NUj5D563vrI_LAAuLvpOA8TVGUmezUW4eoa6qnJHU104gMtp3h1hDbkg1sidK4Op0fptK83om44n03MZDUewVACbqH1vpvnZm3TjwqsqR2DdU_WQPC84"
                        />
                        <img
                            alt="User avatar 2"
                            class="h-10 w-10 rounded-full border-2 border-primary"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuB6i4jBVFOgS1woguA6b5lt0ApFmR2Ax-Tjhb4nYpwmqHhMLec-DK59BVT1-h8X0hb9fYUQKN05ULaQ_0Io8y0yZdys7eU_1LZNUOHHyoWc6crlDJwZV-hdJCHJieKCVYfmaXgcsV5GmJQ3t7eemM4xqL03umNfqHvNgTtN0hdMEdl8EsnzgcLJ0VXKrkEJS-Od1xMWjv5VUU-6s1PsbmsmvNHkYwpf20m2-KtSIpQhDzR0M3KRmHpRSnZU3m9QVMe43hgPrzvu79U"
                        />
                        <img
                            alt="User avatar 3"
                            class="h-10 w-10 rounded-full border-2 border-primary"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCJ2XQ9cPzeWEoXWUUncDide9zroOw1gCqaP7S35EN2T4RW3XtaC9ZPOQ1ELlKt6x6ZYDrUq68ONnVcxasG0lhyQxRHogjZJPGVii33440itoIS6TvHuSE3mom0zuSfGYw9KrJuXlrCdk2UMzsexNutuKiK_fpOz4AOaBy9wq6_4pkQFi2sI9jRnO9YSF6wP-lunLcx2G4bopkKTQtlcId2RULsO0DlXQEvp79oU458AXUKTrW9LnC3M1ZffLw1ouIMeqFKT3NdJJA"
                        />
                    </div>
                    <p class="text-sm font-bold flex items-center">
                        +10k người đã tham gia tuần này
                    </p>
                </div>
            </div>
            <div
                class="absolute -bottom-24 -left-24 w-64 h-64 rounded-full bg-black opacity-10"
            ></div>
        </div>

        <div
            class="w-full lg:w-1/2 flex flex-col bg-white overflow-y-auto form-container"
        >
            <header
                class="lg:hidden flex items-center justify-between px-6 py-6"
            >
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary"
                        >rocket_launch</span
                    >
                    <span class="font-bold text-xl">Bee Phone</span>
                </div>
                <a class="text-sm font-bold text-primary" href="#">Hỗ trợ</a>
            </header>

            <div
                class="flex-1 flex flex-col justify-center px-8 sm:px-12 lg:px-24 py-12"
            >
                <div class="max-w-md w-full mx-auto">
                    <div class="mb-10">
                        <div class="flex border-b border-[#e6e3db] gap-8">
                            <a
                                class="flex flex-col items-center justify-center border-b-[3px] pb-[13px] pt-4"
                                :class="
                                    isRegister
                                        ? 'border-b-transparent text-[#8a8060]'
                                        : 'border-b-[#181611] text-[#181611]'
                                "
                                href="#"
                                @click.prevent="showLogin"
                            >
                                <p
                                    class="text-sm font-bold leading-normal tracking-[0.015em]"
                                >
                                    Đăng nhập
                                </p>
                            </a>
                            <a
                                class="flex flex-col items-center justify-center border-b-[3px] pb-[13px] pt-4"
                                :class="
                                    isRegister
                                        ? 'border-b-[#181611] text-[#181611]'
                                        : 'border-b-transparent text-[#8a8060]'
                                "
                                href="#"
                                @click.prevent="showRegister"
                            >
                                <p
                                    class="text-sm font-bold leading-normal tracking-[0.015em]"
                                >
                                    Đăng ký
                                </p>
                            </a>
                        </div>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-3xl font-bold text-[#181611]">
                            {{ title }}
                        </h2>
                        <p class="text-[#8a8060] mt-2">{{ subtitle }}</p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 mb-8">
                        <button
                            class="flex-1 flex items-center justify-center gap-3 px-4 py-3 border border-[#e6e3db] rounded-lg hover:bg-gray-50 transition-colors"
                        >
                            <img
                                alt="Google"
                                class="w-5 h-5"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAv3bk3SZ0JHlap1FoblbAR-6NAvRzvJhvKGGFo_2nKHP0k4Hh_2jhFhJYtqJuAnnCWEBXfwDfxKZK3EpIYBLgGm_P1B24Cc7zBp12ByDd1tALX5xQR6iMcjKraiXcAnl2voMW0I7V6eetPe9haAQrIe4qzoJmIX6mRNIWsigINw3yp7a1ogO-tpe-tH2dOet1b6nDjfw4kJMfeepw9yv9U49RlMjaxld5hz-NqzAvBgZfXdLuCw5Po7yHyR1BUBfGtmNrwv6Gvh1E"
                            />
                            <span class="text-sm font-bold">Google</span>
                        </button>
                        <button
                            class="flex-1 flex items-center justify-center gap-3 px-4 py-3 border border-[#e6e3db] rounded-lg hover:bg-gray-50 transition-colors"
                        >
                            <svg
                                class="w-5 h-5 text-[#1877F2]"
                                fill="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"
                                ></path>
                            </svg>
                            <span class="text-sm font-bold">Facebook</span>
                        </button>
                    </div>

                    <div class="relative mb-8">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-[#e6e3db]"></div>
                        </div>
                        <div
                            class="relative flex justify-center text-sm uppercase"
                        >
                            <span
                                class="bg-white px-4 text-[#8a8060] font-medium tracking-wider"
                            >
                                HOẶC TIẾP TỤC VỚI EMAIL
                            </span>
                        </div>
                    </div>

                    <form class="space-y-4" @submit.prevent="handleSubmit">
                        <div v-show="isRegister" class="space-y-4">
                            <div class="flex flex-col gap-2">
                                <label class="text-[#181611] text-sm font-bold"
                                    >Họ và Tên</label
                                >
                                <div class="relative">
                                    <span
                                        class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[#8a8060] text-xl"
                                        >person</span
                                    >
                                    <input
                                        class="w-full pl-12 pr-4 py-3.5 rounded-lg border border-[#e6e3db] focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all placeholder:text-[#8a8060]"
                                        placeholder="Nguyễn Văn A"
                                        type="text"
                                        v-model="form.name"
                                    />
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col gap-2">
                            <label class="text-[#181611] text-sm font-bold"
                                >Địa chỉ Email</label
                            >
                            <div class="relative">
                                <span
                                    class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[#8a8060] text-xl"
                                    >mail</span
                                >
                                <input
                                    class="w-full pl-12 pr-4 py-3.5 rounded-lg border border-[#e6e3db] focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all placeholder:text-[#8a8060]"
                                    placeholder="ten@vi-du.com"
                                    type="email"
                                    v-model="form.email"
                                />
                            </div>
                        </div>

                        <div class="flex flex-col gap-2">
                            <div class="flex justify-between items-center">
                                <label class="text-[#181611] text-sm font-bold"
                                    >Mật khẩu</label
                                >
                                <a
                                    class="text-xs font-bold text-primary hover:underline"
                                    href="#"
                                    :class="{ invisible: isRegister }"
                                >
                                    Quên mật khẩu?
                                </a>
                            </div>
                            <div class="relative">
                                <span
                                    class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[#8a8060] text-xl"
                                    >lock</span
                                >
                                <input
                                    class="w-full pl-12 pr-12 py-3.5 rounded-lg border border-[#e6e3db] focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all placeholder:text-[#8a8060]"
                                    placeholder="••••••••"
                                    :type="showPassword ? 'text' : 'password'"
                                    v-model="form.password"
                                />
                                <span
                                    class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-[#8a8060] text-xl cursor-pointer"
                                    @click="showPassword = !showPassword"
                                    >{{
                                        showPassword
                                            ? "visibility_off"
                                            : "visibility"
                                    }}</span
                                >
                            </div>
                        </div>

                        <div v-show="isRegister" class="flex flex-col gap-2">
                            <label class="text-[#181611] text-sm font-bold"
                                >Xác nhận mật khẩu</label
                            >
                            <div class="relative">
                                <span
                                    class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[#8a8060] text-xl"
                                    >lock_reset</span
                                >
                                <input
                                    class="w-full pl-12 pr-12 py-3.5 rounded-lg border border-[#e6e3db] focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all placeholder:text-[#8a8060]"
                                    placeholder="••••••••"
                                    :type="
                                        showPasswordConfirmation
                                            ? 'text'
                                            : 'password'
                                    "
                                    v-model="form.passwordConfirmation"
                                />
                                <span
                                    class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-[#8a8060] text-xl cursor-pointer"
                                    @click="
                                        showPasswordConfirmation =
                                            !showPasswordConfirmation
                                    "
                                    >{{
                                        showPasswordConfirmation
                                            ? "visibility_off"
                                            : "visibility"
                                    }}</span
                                >
                            </div>
                        </div>

                        <p v-if="errorMessage" class="text-sm text-red-600">
                            {{ errorMessage }}
                        </p>

                        <button
                            class="w-full bg-primary hover:bg-primary/90 text-black font-bold py-4 rounded-lg shadow-lg shadow-primary/20 transition-all flex items-center justify-center gap-2 mt-6"
                            type="submit"
                            :disabled="isSubmitting"
                        >
                            <span>{{
                                isSubmitting ? "Đang xử lý..." : submitText
                            }}</span>
                            <span class="material-symbols-outlined"
                                >arrow_forward</span
                            >
                        </button>
                    </form>

                    <div class="mt-8 text-center">
                        <p class="text-[#8a8060] text-sm">
                            {{ toggleText }}
                            <a
                                class="text-primary font-bold ml-1 hover:underline"
                                href="#"
                                @click.prevent="toggleMode"
                            >
                                {{ toggleButtonText }}
                            </a>
                        </p>
                    </div>

                    <footer
                        class="mt-12 pt-8 border-t border-[#e6e3db] flex flex-wrap justify-center gap-6"
                    >
                        <a
                            class="text-xs text-[#8a8060] font-medium hover:text-primary"
                            href="#"
                        >
                            Chính sách bảo mật
                        </a>
                        <a
                            class="text-xs text-[#8a8060] font-medium hover:text-primary"
                            href="#"
                        >
                            Điều khoản dịch vụ
                        </a>
                        <a
                            class="text-xs text-[#8a8060] font-medium hover:text-primary"
                            href="#"
                        >
                            Hỗ trợ
                        </a>
                    </footer>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from "vue";
import { useRouter } from "vue-router";

const isRegister = ref(false);
const isSubmitting = ref(false);
const errorMessage = ref("");
const showPassword = ref(false);
const showPasswordConfirmation = ref(false);
const router = useRouter();

const form = ref({
    name: "",
    email: "",
    password: "",
    passwordConfirmation: "",
});

const title = computed(() =>
    isRegister.value ? "Gia nhập Tổ Ong" : "Chào mừng quay trở lại",
);
const subtitle = computed(() =>
    isRegister.value
        ? "Tạo tài khoản Bee Phone của bạn ngay hôm nay."
        : "Nhập thông tin để truy cập tài khoản của bạn",
);
const submitText = computed(() => (isRegister.value ? "Đăng ký" : "Đăng nhập"));
const toggleText = computed(() =>
    isRegister.value ? "Đã có tài khoản?" : "Chưa có tài khoản?",
);
const toggleButtonText = computed(() =>
    isRegister.value ? "Đăng nhập" : "Đăng ký ngay",
);

const showRegister = () => {
    isRegister.value = true;
};

const showLogin = () => {
    isRegister.value = false;
};

const toggleMode = () => {
    isRegister.value = !isRegister.value;
};

const handleSubmit = async () => {
    errorMessage.value = "";
    isSubmitting.value = true;

    try {
        if (isRegister.value) {
            if (form.value.password !== form.value.passwordConfirmation) {
                errorMessage.value = "Mật khẩu xác nhận không khớp.";
                isSubmitting.value = false;
                return;
            }
            localStorage.setItem("auth_token", "demo-token");
            localStorage.setItem(
                "profile",
                JSON.stringify({
                    name: form.value.name || "Khách hàng",
                    email: form.value.email || "",
                    phone: "",
                    address: "",
                    avatarUrl: "",
                    role: "customer",
                }),
            );
            window.dispatchEvent(new Event("auth-changed"));
        } else {
            localStorage.setItem("auth_token", "demo-token");
            const existingProfile = localStorage.getItem("profile");
            if (!existingProfile) {
                localStorage.setItem(
                    "profile",
                    JSON.stringify({
                        name: "Khách hàng",
                        email: form.value.email || "",
                        phone: "",
                        address: "",
                        avatarUrl: "",
                        role: "customer",
                    }),
                );
            }
            window.dispatchEvent(new Event("auth-changed"));
        }

        await router.push("/");
    } catch (error) {
        errorMessage.value = "Đăng nhập thất bại. Vui lòng thử lại.";
    } finally {
        isSubmitting.value = false;
    }
};
</script>

<style scoped>
.form-container {
    scrollbar-width: none;
}
.form-container::-webkit-scrollbar {
    display: none;
}
</style>
