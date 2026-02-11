<template>
    <main class="max-w-[1280px] mx-auto px-4 sm:px-10 py-8 flex-grow">
        <div class="mb-6" v-if="!isAuthenticated">
            <div
                class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-soft"
            >
                <div class="flex items-center gap-4">
                    <div class="bg-primary/10 p-2 rounded-lg text-primary">
                        <span class="material-symbols-outlined">sync</span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <p
                            class="text-text-dark text-base font-bold leading-tight font-display"
                        >
                            Đồng bộ giỏ hàng thông minh
                        </p>
                        <p class="text-slate-500 text-sm font-normal">
                            Giỏ hàng đã được lưu tự động. Đăng nhập để tiếp tục
                            trên thiết bị khác.
                        </p>
                    </div>
                </div>
                <RouterLink
                    class="text-sm font-bold flex items-center gap-2 text-primary hover:underline"
                    to="/login"
                >
                    Đăng nhập ngay
                    <span class="material-symbols-outlined text-sm"
                        >arrow_forward</span
                    >
                </RouterLink>
            </div>
        </div>

        <h1 class="text-text-dark text-3xl font-bold font-display mb-8">
            Giỏ hàng của bạn
            <span class="text-slate-400 font-normal text-xl ml-2">
                ({{ itemCount }} sản phẩm)
            </span>
        </h1>

        <div class="flex flex-col lg:flex-row gap-8">
            <div class="flex-1 space-y-8">
                <div
                    v-if="items.length"
                    class="rounded-xl border border-slate-200 bg-white overflow-hidden shadow-soft"
                >
                    <table class="w-full text-left">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4 w-12">
                                    <input
                                        class="h-5 w-5 rounded border-slate-300 bg-white text-primary focus:ring-primary"
                                        type="checkbox"
                                    />
                                </th>
                                <th
                                    class="px-4 py-4 text-slate-600 text-sm font-bold font-display"
                                >
                                    SẢN PHẨM
                                </th>
                                <th
                                    class="px-4 py-4 text-slate-600 text-sm font-bold font-display text-center"
                                >
                                    ĐƠN GIÁ
                                </th>
                                <th
                                    class="px-4 py-4 text-slate-600 text-sm font-bold font-display text-center"
                                >
                                    SỐ LƯỢNG
                                </th>
                                <th
                                    class="px-4 py-4 text-slate-600 text-sm font-bold font-display text-right"
                                >
                                    TỔNG
                                </th>
                                <th class="px-4 py-4 w-16"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr
                                v-for="item in items"
                                :key="item.id"
                                class="hover:bg-slate-50/50 transition-colors"
                            >
                                <td class="px-6 py-6">
                                    <input
                                        class="h-5 w-5 rounded border-slate-300 bg-white text-primary focus:ring-primary"
                                        type="checkbox"
                                    />
                                </td>
                                <td class="px-4 py-6">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="h-20 w-20 rounded-lg bg-slate-50 overflow-hidden flex-shrink-0 border border-slate-100"
                                        >
                                            <img
                                                :alt="item.name"
                                                class="w-full h-full object-cover"
                                                :src="
                                                    item.image || fallbackImage
                                                "
                                            />
                                        </div>
                                        <div class="flex flex-col">
                                            <p
                                                class="text-text-dark font-bold font-display line-clamp-1"
                                            >
                                                {{ item.name }}
                                            </p>
                                            <p class="text-slate-500 text-xs">
                                                {{ item.variant || "Mặc định" }}
                                            </p>
                                            <div
                                                v-if="item.stock"
                                                class="mt-2 flex items-center gap-1.5 text-primary text-[11px] font-bold uppercase tracking-wide"
                                            >
                                                <span
                                                    class="material-symbols-outlined text-xs"
                                                    >info</span
                                                >
                                                Chỉ còn {{ item.stock }} sản
                                                phẩm trong kho
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td
                                    class="px-4 py-6 text-center text-text-dark font-medium"
                                >
                                    {{ formatPrice(itemPrice(item)) }}
                                </td>
                                <td class="px-4 py-6">
                                    <div
                                        class="flex items-center justify-center"
                                    >
                                        <div
                                            class="flex items-center border border-slate-200 rounded-lg overflow-hidden bg-white"
                                        >
                                            <button
                                                class="px-2 py-1 text-slate-400 hover:text-primary transition-colors"
                                                @click="decrement(item)"
                                                type="button"
                                            >
                                                <span
                                                    class="material-symbols-outlined text-sm"
                                                    >remove</span
                                                >
                                            </button>
                                            <input
                                                class="w-10 text-center bg-transparent border-none text-text-dark text-sm focus:ring-0"
                                                type="text"
                                                :value="item.quantity || 1"
                                                readonly
                                            />
                                            <button
                                                class="px-2 py-1 text-slate-400 hover:text-primary transition-colors"
                                                @click="increment(item)"
                                                type="button"
                                            >
                                                <span
                                                    class="material-symbols-outlined text-sm"
                                                    >add</span
                                                >
                                            </button>
                                        </div>
                                    </div>
                                </td>
                                <td
                                    class="px-4 py-6 text-right text-text-dark font-bold"
                                >
                                    {{
                                        formatPrice(
                                            itemPrice(item) *
                                                (item.quantity || 1),
                                        )
                                    }}
                                </td>
                                <td class="px-4 py-6 text-center">
                                    <button
                                        class="text-slate-400 hover:text-red-500 transition-colors"
                                        @click="removeItem(item.id)"
                                        type="button"
                                    >
                                        <span class="material-symbols-outlined"
                                            >delete</span
                                        >
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div
                    v-else
                    class="rounded-xl border border-slate-200 bg-white p-8 text-center text-slate-500"
                >
                    Giỏ hàng đang trống.
                </div>

                <div
                    class="rounded-xl border border-slate-200 bg-white p-6 shadow-soft"
                >
                    <div class="flex items-center gap-3 mb-6">
                        <span class="material-symbols-outlined text-primary"
                            >local_shipping</span
                        >
                        <h3
                            class="text-lg font-bold font-display text-text-dark"
                        >
                            Ước tính phí vận chuyển
                        </h3>
                        <div class="ml-auto flex items-center gap-1">
                            <span
                                class="text-[10px] text-slate-400 uppercase tracking-widest font-bold"
                                >Powered by</span
                            >
                            <span class="text-primary font-bold italic"
                                >GHN</span
                            >
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="space-y-2">
                            <label
                                class="text-xs font-bold text-slate-500 uppercase tracking-wider"
                                >Tỉnh / Thành phố</label
                            >
                            <select
                                class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm text-text-dark focus:ring-primary focus:border-primary"
                            >
                                <option>Chọn Tỉnh/Thành</option>
                                <option selected>TP. Hồ Chí Minh</option>
                                <option>Hà Nội</option>
                                <option>Đà Nẵng</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label
                                class="text-xs font-bold text-slate-500 uppercase tracking-wider"
                                >Quận / Huyện</label
                            >
                            <select
                                class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm text-text-dark focus:ring-primary focus:border-primary"
                            >
                                <option>Chọn Quận/Huyện</option>
                                <option selected>Quận 1</option>
                                <option>Quận 7</option>
                                <option>TP. Thủ Đức</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label
                                class="text-xs font-bold text-slate-500 uppercase tracking-wider"
                                >Phường / Xã</label
                            >
                            <select
                                class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm text-text-dark focus:ring-primary focus:border-primary"
                            >
                                <option>Chọn Phường/Xã</option>
                                <option selected>Phường Bến Nghé</option>
                                <option>Phường Bến Thành</option>
                            </select>
                        </div>
                    </div>
                    <div
                        class="mt-6 p-4 rounded-lg bg-primary/5 border border-primary/10 flex items-center justify-between"
                    >
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary"
                                >check_circle</span
                            >
                            <p class="text-sm text-slate-600">
                                Dự kiến giao hàng trong 1-2 ngày làm việc
                            </p>
                        </div>
                        <p class="text-text-dark font-bold">
                            + {{ formatPrice(shippingFee) }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-[380px]">
                <div class="sticky top-24 space-y-4">
                    <div
                        class="rounded-xl border border-slate-200 bg-white p-6 shadow-soft"
                    >
                        <h3
                            class="text-xl font-bold font-display text-text-dark mb-6 border-b border-slate-100 pb-4"
                        >
                            Tóm tắt đơn hàng
                        </h3>
                        <div class="space-y-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500"
                                    >Tạm tính ({{ itemCount }} sản phẩm)</span
                                >
                                <span class="text-text-dark font-medium">
                                    {{ formatPrice(subtotal) }}
                                </span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500"
                                    >Phí vận chuyển (GHN)</span
                                >
                                <span class="text-text-dark font-medium">
                                    {{ formatPrice(shippingFee) }}
                                </span>
                            </div>
                            <div
                                class="flex justify-between text-sm text-green-600 font-medium"
                            >
                                <span>Giảm giá</span>
                                <span>- {{ formatPrice(discount) }}</span>
                            </div>
                            <div
                                class="border-t border-slate-100 pt-4 mt-4 flex flex-col gap-4"
                            >
                                <div class="flex justify-between items-end">
                                    <span
                                        class="text-lg font-bold text-text-dark font-display"
                                        >Tổng cộng</span
                                    >
                                    <div class="text-right">
                                        <p
                                            class="text-2xl font-bold text-primary font-display leading-none"
                                        >
                                            {{ formatPrice(total) }}
                                        </p>
                                        <p
                                            class="text-[10px] text-slate-400 mt-1 uppercase tracking-tight"
                                        >
                                            (Đã bao gồm thuế VAT)
                                        </p>
                                    </div>
                                </div>
                                <button
                                    class="w-full bg-primary hover:bg-primary/90 text-black py-4 rounded-xl font-bold text-lg transition-all transform active:scale-[0.98] shadow-lg shadow-primary/20 flex items-center justify-center gap-2 uppercase"
                                    type="button"
                                    @click="goToCheckout"
                                >
                                    Thanh toán ngay
                                    <span
                                        class="material-symbols-outlined font-bold"
                                        >shopping_bag</span
                                    >
                                </button>
                                <div
                                    class="flex items-center gap-2 text-[11px] text-slate-400 justify-center"
                                >
                                    <span
                                        class="material-symbols-outlined text-sm"
                                        >shield_with_heart</span
                                    >
                                    Giao dịch được bảo mật và an toàn 100%
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="rounded-xl border border-slate-200 bg-white p-4 shadow-soft"
                    >
                        <p
                            class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3"
                        >
                            Mã giảm giá
                        </p>
                        <div class="flex gap-2">
                            <input
                                class="flex-1 rounded-lg border-slate-200 bg-slate-50 text-sm text-text-dark focus:ring-primary focus:border-primary px-3"
                                placeholder="Nhập mã ưu đãi..."
                                type="text"
                            />
                            <button
                                class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg text-sm font-bold hover:bg-slate-200 transition-colors"
                                type="button"
                            >
                                Áp dụng
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from "vue";
import { useRouter } from "vue-router";
import { cartState, removeFromCart } from "../stores/cartStore";

const items = cartState.items;
const router = useRouter();
const isAuthenticated = ref(false);
const fallbackImage =
    "https://lh3.googleusercontent.com/aida-public/AB6AXuCqalsY19UzuJRjOiMVY_SDZFCiC34bpZ7gFK9IYYMOtT8IHPD3ibpbWF--aSYz8QT067AWvAkqu4ZYX24_n3Y4UCKWK2PKMUnDmiTSymxd_reqXb30QnrFsqYXzuxMuEXbJOLBhyihzRe6qJTcGq_OEUHLSGGEqow_jKgMlXf0n4aE4YC-o44uwS1pdVzh_YHQRX98OdJfJ0wvxDVWZw52Ey8w3479QJMX6G6GpcADpITIdcmPdroRkjqDsUc5No7qu6xDw8aAbms";

const itemCount = computed(() => items.length);
const shippingFee = 35000;
const discount = 0;

const itemPrice = (item) => item.sale_price ?? item.price ?? 0;

const subtotal = computed(() =>
    items.reduce(
        (sum, item) => sum + itemPrice(item) * (item.quantity || 1),
        0,
    ),
);

const total = computed(() => subtotal.value + shippingFee - discount);

const increment = (item) => {
    item.quantity = (item.quantity || 1) + 1;
};

const decrement = (item) => {
    const next = (item.quantity || 1) - 1;
    item.quantity = next < 1 ? 1 : next;
};

const removeItem = (id) => {
    removeFromCart(id);
};

const goToCheckout = () => {
    router.push("/checkout");
};

const formatPrice = (value) =>
    new Intl.NumberFormat("vi-VN", {
        style: "currency",
        currency: "VND",
        maximumFractionDigits: 0,
    }).format(value || 0);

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
