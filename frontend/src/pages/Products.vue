<template>
    <main class="max-w-[1440px] mx-auto px-6 lg:px-10 py-6">
        <nav
            class="flex items-center gap-2 mb-8 text-sm text-zinc-500 dark:text-zinc-400"
        >
            <RouterLink class="hover:text-primary" to="/">Trang chủ</RouterLink>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <span class="text-[#181611] dark:text-white font-medium"
                >Điện thoại</span
            >
        </nav>

        <div class="flex flex-col lg:flex-row gap-10">
            <aside class="w-full lg:w-64 flex-shrink-0 space-y-8">
                <div>
                    <h2
                        class="text-lg font-bold mb-4 flex items-center justify-between"
                    >
                        Bộ lọc
                        <button
                            class="text-xs text-primary font-medium hover:underline"
                        >
                            Xóa tất cả
                        </button>
                    </h2>
                    <div class="mb-6">
                        <button
                            class="flex items-center justify-between w-full py-2 group"
                        >
                            <span class="font-semibold text-sm">Danh mục</span>
                            <span
                                class="material-symbols-outlined text-xl transition-transform group-hover:translate-y-0.5"
                                >expand_more</span
                            >
                        </button>
                        <div class="mt-2 space-y-2">
                            <label
                                class="flex items-center gap-3 cursor-pointer group"
                            >
                                <input
                                    checked
                                    class="rounded border-zinc-300 text-primary focus:ring-primary"
                                    type="checkbox"
                                />
                                <span
                                    class="text-sm group-hover:text-primary transition-colors"
                                    >iPhones</span
                                >
                            </label>
                            <label
                                class="flex items-center gap-3 cursor-pointer group"
                            >
                                <input
                                    class="rounded border-zinc-300 text-primary focus:ring-primary"
                                    type="checkbox"
                                />
                                <span
                                    class="text-sm group-hover:text-primary transition-colors"
                                    >Điện thoại Android</span
                                >
                            </label>
                            <label
                                class="flex items-center gap-3 cursor-pointer group"
                            >
                                <input
                                    class="rounded border-zinc-300 text-primary focus:ring-primary"
                                    type="checkbox"
                                />
                                <span
                                    class="text-sm group-hover:text-primary transition-colors"
                                    >Hàng cũ/Đổi trả</span
                                >
                            </label>
                        </div>
                    </div>
                    <div class="mb-6">
                        <button
                            class="flex items-center justify-between w-full py-2 group"
                        >
                            <span class="font-semibold text-sm"
                                >Thương hiệu</span
                            >
                            <span class="material-symbols-outlined text-xl"
                                >expand_more</span
                            >
                        </button>
                        <div class="mt-2 space-y-2">
                            <label
                                class="flex items-center gap-3 cursor-pointer"
                            >
                                <input
                                    class="w-4 h-4 text-primary border-zinc-300 focus:ring-primary"
                                    name="brand"
                                    type="radio"
                                />
                                <span class="text-sm">Apple</span>
                            </label>
                            <label
                                class="flex items-center gap-3 cursor-pointer"
                            >
                                <input
                                    class="w-4 h-4 text-primary border-zinc-300 focus:ring-primary"
                                    name="brand"
                                    type="radio"
                                />
                                <span class="text-sm">Samsung</span>
                            </label>
                            <label
                                class="flex items-center gap-3 cursor-pointer"
                            >
                                <input
                                    class="w-4 h-4 text-primary border-zinc-300 focus:ring-primary"
                                    name="brand"
                                    type="radio"
                                />
                                <span class="text-sm">Google</span>
                            </label>
                            <label
                                class="flex items-center gap-3 cursor-pointer"
                            >
                                <input
                                    class="w-4 h-4 text-primary border-zinc-300 focus:ring-primary"
                                    name="brand"
                                    type="radio"
                                />
                                <span class="text-sm">OnePlus</span>
                            </label>
                        </div>
                    </div>
                    <div class="mb-6">
                        <button
                            class="flex items-center justify-between w-full py-2"
                        >
                            <span class="font-semibold text-sm"
                                >Khoảng giá</span
                            >
                            <span class="material-symbols-outlined text-xl"
                                >expand_more</span
                            >
                        </button>
                        <div class="mt-4 px-2">
                            <div
                                class="h-1 w-full bg-zinc-200 dark:bg-zinc-700 rounded relative"
                            >
                                <div
                                    class="absolute left-0 right-1/4 h-full bg-primary rounded"
                                ></div>
                                <div
                                    class="absolute left-0 top-1/2 -translate-y-1/2 size-4 bg-white border-2 border-primary rounded-full cursor-pointer shadow-md"
                                ></div>
                                <div
                                    class="absolute right-1/4 top-1/2 -translate-y-1/2 size-4 bg-white border-2 border-primary rounded-full cursor-pointer shadow-md"
                                ></div>
                            </div>
                            <div class="flex items-center justify-between mt-4">
                                <div
                                    class="bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded px-2 py-1 text-xs"
                                >
                                    0đ
                                </div>
                                <span class="text-zinc-400">—</span>
                                <div
                                    class="bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded px-2 py-1 text-xs"
                                >
                                    35.000.000đ
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <button
                            class="flex items-center justify-between w-full py-2"
                        >
                            <span class="font-semibold text-sm">Đánh giá</span>
                            <span class="material-symbols-outlined text-xl"
                                >expand_more</span
                            >
                        </button>
                        <div class="mt-2 space-y-2">
                            <button
                                class="flex items-center gap-2 w-full hover:bg-zinc-100 dark:hover:bg-zinc-800 p-1 rounded transition-colors group"
                            >
                                <div class="flex text-primary">
                                    <span
                                        class="material-symbols-outlined text-lg filled-star"
                                        >star</span
                                    >
                                    <span
                                        class="material-symbols-outlined text-lg filled-star"
                                        >star</span
                                    >
                                    <span
                                        class="material-symbols-outlined text-lg filled-star"
                                        >star</span
                                    >
                                    <span
                                        class="material-symbols-outlined text-lg filled-star"
                                        >star</span
                                    >
                                    <span
                                        class="material-symbols-outlined text-lg"
                                        >star</span
                                    >
                                </div>
                                <span class="text-xs font-medium">trở lên</span>
                            </button>
                            <button
                                class="flex items-center gap-2 w-full hover:bg-zinc-100 dark:hover:bg-zinc-800 p-1 rounded transition-colors group"
                            >
                                <div class="flex text-primary">
                                    <span
                                        class="material-symbols-outlined text-lg filled-star"
                                        >star</span
                                    >
                                    <span
                                        class="material-symbols-outlined text-lg filled-star"
                                        >star</span
                                    >
                                    <span
                                        class="material-symbols-outlined text-lg filled-star"
                                        >star</span
                                    >
                                    <span
                                        class="material-symbols-outlined text-lg"
                                        >star</span
                                    >
                                    <span
                                        class="material-symbols-outlined text-lg"
                                        >star</span
                                    >
                                </div>
                                <span class="text-xs font-medium">trở lên</span>
                            </button>
                        </div>
                    </div>
                </div>
            </aside>

            <div class="flex-1">
                <div
                    class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8 bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 shadow-sm"
                >
                    <div>
                        <h1 class="text-2xl font-bold">Điện thoại</h1>
                        <p class="text-sm text-zinc-500">
                            Hiển thị 1-{{ products.length }} trong
                            {{ products.length }} sản phẩm
                        </p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-medium"
                                >Sắp xếp theo:</span
                            >
                            <select
                                class="bg-zinc-50 dark:bg-zinc-800 border-zinc-200 dark:border-zinc-700 rounded-lg text-sm focus:ring-primary py-1 px-3"
                            >
                                <option>Phổ biến nhất</option>
                                <option>Giá: Thấp đến Cao</option>
                                <option>Giá: Cao đến Thấp</option>
                                <option>Mới nhất</option>
                            </select>
                        </div>
                        <div
                            class="h-6 w-[1px] bg-zinc-200 dark:bg-zinc-700"
                        ></div>
                        <div class="flex gap-1">
                            <button class="p-1.5 bg-primary rounded-lg">
                                <span
                                    class="material-symbols-outlined text-black"
                                    >grid_view</span
                                >
                            </button>
                            <button
                                class="p-1.5 hover:bg-zinc-100 dark:hover:bg-zinc-800 rounded-lg"
                            >
                                <span class="material-symbols-outlined"
                                    >view_list</span
                                >
                            </button>
                        </div>
                    </div>
                </div>

                <div
                    v-if="products.length"
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"
                >
                    <div
                        v-for="product in products"
                        :key="product.id"
                        class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-100 dark:border-zinc-800 overflow-hidden group hover:shadow-xl transition-all duration-300"
                    >
                        <div
                            class="relative aspect-[4/5] bg-[#f9f9f9] dark:bg-zinc-800 flex items-center justify-center p-4 overflow-hidden"
                        >
                            <RouterLink
                                class="w-full h-full"
                                :to="`/products/${product.id}`"
                            >
                                <img
                                    class="object-contain w-full h-full group-hover:scale-110 transition-transform duration-500"
                                    :src="product.image || fallbackImage"
                                    :alt="product.name"
                                />
                            </RouterLink>
                            <button
                                class="absolute top-3 right-3 p-2 bg-white/80 dark:bg-black/40 backdrop-blur-sm rounded-full opacity-0 group-hover:opacity-100 transition-opacity"
                                aria-label="Yêu thích"
                            >
                                <span class="material-symbols-outlined text-sm"
                                    >favorite</span
                                >
                            </button>
                        </div>
                        <div class="p-4">
                            <p
                                class="text-[10px] text-zinc-500 uppercase tracking-widest font-bold mb-1"
                            >
                                {{ getBrand(product) }}
                            </p>
                            <RouterLink
                                class="font-bold text-sm mb-1 line-clamp-1 hover:text-primary transition-colors"
                                :to="`/products/${product.id}`"
                            >
                                {{ product.name }}
                            </RouterLink>
                            <div class="flex items-center gap-1 mb-3">
                                <div class="flex text-primary">
                                    <span
                                        v-for="index in 5"
                                        :key="index"
                                        class="material-symbols-outlined text-sm"
                                        :class="{
                                            'filled-star':
                                                index <= getRating(product),
                                        }"
                                        >star</span
                                    >
                                </div>
                                <span
                                    class="text-[10px] text-zinc-400 font-medium"
                                    >({{ getReviewCount(product) }})</span
                                >
                            </div>
                            <div class="flex items-end justify-between">
                                <div>
                                    <span
                                        class="text-lg font-bold text-[#181611] dark:text-white"
                                        >{{
                                            formatPrice(getPrice(product))
                                        }}</span
                                    >
                                    <span
                                        v-if="getComparePrice(product)"
                                        class="text-xs text-zinc-400 line-through ml-2"
                                        >{{
                                            formatPrice(
                                                getComparePrice(product),
                                            )
                                        }}</span
                                    >
                                </div>
                                <button
                                    class="bg-primary hover:bg-primary/90 transition-colors size-10 rounded-lg flex items-center justify-center group/btn"
                                    aria-label="Thêm vào giỏ"
                                >
                                    <span
                                        class="material-symbols-outlined text-black font-semibold group-hover/btn:scale-110 transition-transform"
                                        >add_shopping_cart</span
                                    >
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else class="text-center text-zinc-500 py-16">
                    Không có sản phẩm để hiển thị.
                </div>

                <div class="mt-12 flex items-center justify-center gap-2">
                    <button
                        class="size-10 flex items-center justify-center rounded-lg border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors"
                    >
                        <span class="material-symbols-outlined"
                            >chevron_left</span
                        >
                    </button>
                    <button
                        class="size-10 flex items-center justify-center rounded-lg bg-primary text-black font-bold"
                    >
                        1
                    </button>
                    <button
                        class="size-10 flex items-center justify-center rounded-lg border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors font-medium"
                    >
                        2
                    </button>
                    <button
                        class="size-10 flex items-center justify-center rounded-lg border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors font-medium"
                    >
                        3
                    </button>
                    <span class="px-2 text-zinc-400">...</span>
                    <button
                        class="size-10 flex items-center justify-center rounded-lg border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors font-medium"
                    >
                        8
                    </button>
                    <button
                        class="h-10 px-4 flex items-center justify-center gap-1 rounded-lg border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors text-sm font-medium"
                    >
                        Tiếp
                        <span class="material-symbols-outlined text-sm"
                            >chevron_right</span
                        >
                    </button>
                </div>
            </div>
        </div>
    </main>
</template>

<script setup>
import { ref } from "vue";

const products = ref([
    {
        id: 1,
        name: "iPhone 15 Pro - 256GB",
        price: 9990000,
        original_price: 10990000,
        brand_name: "Apple",
        rating: 5,
        review_count: 124,
        image: "https://lh3.googleusercontent.com/aida-public/AB6AXuBORnngDUX2lVmUE-gqsHcRzlx7N287pv90pgpueibvZ1cbDtsNHIgA0So6inYCitVJnuKLWDTOdUGvR-jA9PktqBhkPcTMiuCudbRteeQlJbIpdQwAK1R8hoyIYk2oJ5kcgmkli-5as1JMRgK-r88rrKinRfLlmO7GM3IhjAOaee94fBopil1ifQG_HlR0YCzndRSPLr_eQPm0x_0cOQG4wWSrvUsF8KF2WpNeVwxtw8MmTLb6CYrMYJj1j-AoRfzjNOyhUJVSAZQ",
    },
    {
        id: 2,
        name: "Galaxy S24 Ultra 5G",
        price: 11990000,
        brand_name: "Samsung",
        rating: 4,
        review_count: 89,
        image: "https://lh3.googleusercontent.com/aida-public/AB6AXuBChOS2wP5UXyvIF5iGoRG6kuXxAONp8jBcDB7sfEhq3Rs-qrPomI6lQ8qcdVNqKX3JY39v6ZNCUmnNoJ-iF8kn-Tnt9D3Tr6GNITdCej3ZWfIXwwKzcxtChZxVzdHvFZJoR6ARtjjxw4DIc4pMPgHpbQBVVMm6tS6TBxDmElHdHWdJkCzty6zCdxdk7F1Wp6YO2D3ph0eiVq5uGXArqqfvvO5C2_eZsWh7jJJora5J-brPeHQ2rKbZa3U-7hq-XBG-cgL1sHx6u14",
    },
    {
        id: 3,
        name: "Pixel 8 Pro 128GB",
        price: 8990000,
        brand_name: "Google",
        rating: 4,
        review_count: 56,
        image: "https://lh3.googleusercontent.com/aida-public/AB6AXuDFE9bYxOmkVyf2_XJm38hkCQnLAxM3tkb_bNQRgmhsbSziH8WRh8hEG2vORdJ7YWYOjiMDy4uOTgdEGOYZbfI4ppdiTGM1ubAE7qzWPNOyJ2TsVADHbN72wxGBuj-HGd0lv3vN31PoqLmh7h_Wis65SnZRS0OKfiWzvJQ1_55BzVSwrpvzo05f8-xucAeFbc4h2u_emzDOd3z4tg9ZIzZ_6ciBGIotHJwQCI3nyloJ4YZ240UuAI5a7mfnTPHMe7q_KWD7theYiq4",
    },
    {
        id: 4,
        name: "OnePlus 12 Dual Sim",
        price: 7490000,
        original_price: 7990000,
        brand_name: "OnePlus",
        rating: 4,
        review_count: 42,
        image: "https://lh3.googleusercontent.com/aida-public/AB6AXuCAYyIHcn21YaLBOSfA6rv1sFokeyDt0_0ebLGefwsyo9vOCeH9i41Op-CiL93C5ywhxz0BTVlR376ZfHZlvACnc5Ijl3UEzLNATs-GjNfj1HaihZR2T__Vr_nlXp5PhGWNA7F7H-xzxXWwcmOogFt5TkBwGKdF7zyQa-CzVWXVx2ADS5-goOfd-aOV_vJggmpkUpUOrNVlCveCejiIelva-EjPW2dbonpuNV3hN1UGk-iv1VxUxAOcwjNINgZY62fsR1N5VwTn1AQ",
    },
]);
const fallbackImage =
    "https://lh3.googleusercontent.com/aida-public/AB6AXuCAYyIHcn21YaLBOSfA6rv1sFokeyDt0_0ebLGefwsyo9vOCeH9i41Op-CiL93C5ywhxz0BTVlR376ZfHZlvACnc5Ijl3UEzLNATs-GjNfj1HaihZR2T__Vr_nlXp5PhGWNA7F7H-xzxXWwcmOogFt5TkBwGKdF7zyQa-CzVWXVx2ADS5-goOfd-aOV_vJggmpkUpUOrNVlCveCejiIelva-EjPW2dbonpuNV3hN1UGk-iv1VxUxAOcwjNINgZY62fsR1N5VwTn1AQ";

const getBrand = (product) =>
    product.brand?.name || product.brand_name || product.brand || "Sản phẩm";

const getPrice = (product) =>
    product.sale_price ?? product.price ?? product.salePrice ?? 0;

const getComparePrice = (product) =>
    product.compare_at_price ?? product.original_price ?? product.comparePrice;

const getRating = (product) =>
    Math.round(product.average_rating ?? product.rating ?? 0);

const getReviewCount = (product) =>
    product.review_count ?? product.reviews_count ?? 0;

const formatPrice = (value) => {
    if (!value) {
        return "0đ";
    }
    return new Intl.NumberFormat("vi-VN", {
        style: "currency",
        currency: "VND",
        maximumFractionDigits: 0,
    }).format(value);
};
</script>

<style scoped>
.filled-star {
    font-variation-settings: "FILL" 1;
    color: #f4c025;
}
</style>
