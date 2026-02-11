<template>
    <header
        class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-solid border-[#f5f3f0] px-4 md:px-10 lg:px-20 py-3"
    >
        <div
            class="max-w-[1440px] mx-auto flex items-center justify-between gap-4"
        >
            <RouterLink class="flex items-center gap-2" to="/">
                <div
                    class="size-8 bg-primary rounded-lg flex items-center justify-center text-black"
                >
                    <span class="material-symbols-outlined">rocket_launch</span>
                </div>
                <h2
                    class="text-xl font-bold leading-tight tracking-tight hidden md:block"
                >
                    Bee Phone
                </h2>
            </RouterLink>
            <nav class="hidden lg:flex items-center gap-8">
                <div class="relative group">
                    <RouterLink
                        class="text-sm font-medium hover:text-primary transition-colors inline-flex items-center gap-1"
                        to="/products"
                    >
                        Sản phẩm
                        <span class="material-symbols-outlined text-base"
                            >keyboard_arrow_down</span
                        >
                    </RouterLink>
                    <div
                        class="absolute left-0 top-full mt-3 w-56 rounded-xl border border-[#f0ede6] bg-white shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all"
                    >
                        <div class="py-2">
                            <RouterLink
                                class="block px-4 py-2 text-sm text-[#181611] hover:bg-[#f8f8f5]"
                                :to="{
                                    path: '/products',
                                    query: { category: 'phones' },
                                }"
                            >
                                Điện thoại
                            </RouterLink>
                            <RouterLink
                                class="block px-4 py-2 text-sm text-[#181611] hover:bg-[#f8f8f5]"
                                :to="{
                                    path: '/products',
                                    query: { category: 'audio' },
                                }"
                            >
                                Âm thanh
                            </RouterLink>
                            <RouterLink
                                class="block px-4 py-2 text-sm text-[#181611] hover:bg-[#f8f8f5]"
                                :to="{
                                    path: '/products',
                                    query: { category: 'wearables' },
                                }"
                            >
                                Phụ kiện đeo
                            </RouterLink>
                            <RouterLink
                                class="block px-4 py-2 text-sm text-[#181611] hover:bg-[#f8f8f5]"
                                :to="{
                                    path: '/products',
                                    query: { category: 'promotions' },
                                }"
                            >
                                Khuyến mãi
                            </RouterLink>
                        </div>
                    </div>
                </div>
                <RouterLink
                    class="text-sm font-medium hover:text-primary transition-colors"
                    to="/about"
                    >Giới thiệu</RouterLink
                >
                <RouterLink
                    class="text-sm font-medium hover:text-primary transition-colors"
                    to="/blog"
                    >Tin tức</RouterLink
                >
                <RouterLink
                    class="text-sm font-medium hover:text-primary transition-colors"
                    to="/contact"
                    >Liên hệ</RouterLink
                >
            </nav>
            <div class="flex flex-1 justify-end items-center gap-4 max-w-xl">
                <div class="relative w-full max-w-md hidden sm:block">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"
                        >search</span
                    >
                    <input
                        class="w-full h-10 pl-10 pr-4 rounded-lg border-none bg-[#f5f3f0] focus:ring-2 focus:ring-primary text-sm"
                        placeholder="Tìm kiếm sản phẩm..."
                        type="text"
                    />
                </div>
                <div class="flex gap-2">
                    <RouterLink
                        class="flex items-center justify-center rounded-lg h-10 w-10 bg-[#f5f3f0] hover:bg-primary transition-colors group"
                        to="/notification-center"
                        aria-label="Thông báo"
                    >
                        <span
                            class="material-symbols-outlined text-[#181611] group-hover:text-black"
                            >notifications</span
                        >
                    </RouterLink>
                    <RouterLink
                        class="flex items-center justify-center rounded-lg h-10 w-10 bg-[#f5f3f0] hover:bg-primary transition-colors group"
                        to="/wishlist"
                        aria-label="Yêu thích"
                    >
                        <span
                            class="material-symbols-outlined text-[#181611] group-hover:text-black"
                            >favorite</span
                        >
                    </RouterLink>
                    <RouterLink
                        class="flex items-center justify-center rounded-lg h-10 w-10 bg-[#f5f3f0] hover:bg-primary transition-colors group relative"
                        to="/cart"
                        aria-label="Giỏ hàng"
                    >
                        <span
                            class="material-symbols-outlined text-[#181611] group-hover:text-black"
                            >shopping_cart</span
                        >
                        <span
                            class="absolute -top-1 -right-1 bg-primary text-[10px] font-bold px-1 rounded-full text-black"
                            >{{ cartCount }}</span
                        >
                    </RouterLink>
                    <RouterLink
                        v-if="!isAuthenticated"
                        class="flex items-center justify-center rounded-lg h-10 w-10 bg-[#f5f3f0] hover:bg-primary transition-colors group"
                        to="/login"
                        aria-label="Đăng nhập"
                    >
                        <span
                            class="material-symbols-outlined text-[#181611] group-hover:text-black"
                            >person</span
                        >
                    </RouterLink>
                    <RouterLink
                        v-else
                        class="flex items-center justify-center rounded-lg h-10 w-10 bg-[#f5f3f0] hover:bg-primary transition-colors group"
                        to="/account"
                        aria-label="Tài khoản"
                    >
                        <span
                            class="material-symbols-outlined text-[#181611] group-hover:text-black"
                            >person</span
                        >
                    </RouterLink>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from "vue";
import { cartState } from "../../stores/cartStore";

const isAuthenticated = ref(false);
const cartCount = computed(() =>
    cartState.items.reduce((sum, item) => sum + (item.quantity || 1), 0),
);

const updateAuthState = () => {
    isAuthenticated.value = Boolean(localStorage.getItem("auth_token"));
};

const onAuthChanged = () => {
    updateAuthState();
};

onMounted(() => {
    updateAuthState();
    window.addEventListener("storage", onAuthChanged);
    window.addEventListener("auth-changed", onAuthChanged);
});

onBeforeUnmount(() => {
    window.removeEventListener("storage", onAuthChanged);
    window.removeEventListener("auth-changed", onAuthChanged);
});
</script>
