<template>
    <main class="max-w-7xl mx-auto px-4 py-6">
        <template v-if="product">
            <div
                class="flex flex-wrap items-center gap-2 mb-8 text-sm font-medium"
            >
                <RouterLink class="text-[#8a8060] hover:text-primary" to="/"
                    >Trang chủ</RouterLink
                >
                <span class="material-symbols-outlined text-xs text-[#8a8060]"
                    >chevron_right</span
                >
                <RouterLink
                    class="text-[#8a8060] hover:text-primary"
                    to="/products"
                    >{{ productCategory }}</RouterLink
                >
                <span class="material-symbols-outlined text-xs text-[#8a8060]"
                    >chevron_right</span
                >
                <span class="text-primary">{{ product.name }}</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
                <div class="space-y-4">
                    <div
                        class="relative group aspect-square rounded-xl overflow-hidden bg-white dark:bg-white/5 border border-black/5 dark:border-white/5"
                    >
                        <img
                            class="w-full h-full object-contain p-8"
                            :src="primaryImage"
                            :alt="product.name"
                        />
                        <button
                            class="absolute bottom-6 left-6 flex items-center gap-2 bg-black/80 text-white px-4 py-2 rounded-full backdrop-blur-sm hover:bg-primary hover:text-black transition-all"
                        >
                            <span class="material-symbols-outlined text-xl"
                                >play_circle</span
                            >
                            <span class="text-sm font-bold"
                                >Xem Video Review</span
                            >
                        </button>
                        <div class="absolute top-6 right-6">
                            <span
                                class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider"
                                >{{ badgeLabel }}</span
                            >
                        </div>
                    </div>
                    <div class="grid grid-cols-5 gap-3" v-if="images.length">
                        <button
                            v-for="(img, index) in images"
                            :key="`${img}-${index}`"
                            class="aspect-square rounded-lg overflow-hidden bg-white cursor-pointer"
                            :class="
                                index === 0
                                    ? 'border-2 border-primary'
                                    : 'border border-black/5 dark:border-white/5 hover:border-primary transition-colors'
                            "
                        >
                            <img
                                class="w-full h-full object-contain p-2"
                                :src="img"
                                :alt="`${product.name} ${index + 1}`"
                            />
                        </button>
                    </div>
                </div>

                <div class="flex flex-col">
                    <h1
                        class="text-3xl md:text-4xl font-bold leading-tight mb-2"
                    >
                        {{ product.name }}
                    </h1>
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex items-center text-primary">
                            <span
                                v-for="index in 5"
                                :key="`rating-${index}`"
                                class="material-symbols-outlined"
                                :class="{ 'fill-1': index <= rating }"
                                >star</span
                            >
                            <span
                                class="ml-2 text-sm font-bold text-[#181611] dark:text-white"
                                >{{ ratingText }}</span
                            >
                        </div>
                        <div
                            class="h-4 w-px bg-black/10 dark:bg-white/10"
                        ></div>
                        <span
                            class="text-sm font-medium text-green-600 dark:text-green-400 flex items-center gap-1"
                        >
                            <span
                                class="size-2 rounded-full bg-green-500 animate-pulse"
                            ></span>
                            Còn hàng: {{ stockCount }} sản phẩm
                        </span>
                    </div>
                    <div
                        class="bg-primary/10 dark:bg-primary/5 rounded-xl p-6 mb-8 border border-primary/20"
                    >
                        <div class="flex items-baseline gap-3 mb-1">
                            <span class="text-4xl font-bold text-primary">
                                {{ formatPrice(price) }}
                            </span>
                            <span
                                v-if="comparePrice"
                                class="text-lg text-[#8a8060] line-through"
                            >
                                {{ formatPrice(comparePrice) }}
                            </span>
                        </div>
                        <div
                            class="inline-block bg-primary text-black text-[10px] font-bold px-2 py-0.5 rounded uppercase"
                        >
                            Tiết kiệm {{ formatPrice(savings) }}
                        </div>
                    </div>

                    <div class="space-y-6 mb-10">
                        <div>
                            <span
                                class="text-sm font-bold block mb-3 uppercase tracking-wider"
                                >Màu sắc:
                                <span class="text-primary">Mặc định</span>
                            </span>
                            <div class="flex gap-3">
                                <button
                                    class="size-10 rounded-full border-2 border-primary p-0.5"
                                >
                                    <div
                                        class="w-full h-full rounded-full bg-[#8e8479]"
                                    ></div>
                                </button>
                                <button
                                    class="size-10 rounded-full border border-black/10 dark:border-white/10 p-0.5 hover:border-primary"
                                >
                                    <div
                                        class="w-full h-full rounded-full bg-[#242526]"
                                    ></div>
                                </button>
                                <button
                                    class="size-10 rounded-full border border-black/10 dark:border-white/10 p-0.5 hover:border-primary"
                                >
                                    <div
                                        class="w-full h-full rounded-full bg-[#f2f3ee]"
                                    ></div>
                                </button>
                            </div>
                        </div>
                        <div>
                            <span
                                class="text-sm font-bold block mb-3 uppercase tracking-wider"
                                >Dung lượng:</span
                            >
                            <div class="flex flex-wrap gap-3">
                                <button
                                    class="px-6 py-2 rounded-lg border-2 border-primary bg-primary/10 font-bold text-sm"
                                >
                                    128GB
                                </button>
                                <button
                                    class="px-6 py-2 rounded-lg border border-black/10 dark:border-white/10 hover:border-primary font-medium text-sm transition-colors"
                                >
                                    256GB
                                </button>
                                <button
                                    class="px-6 py-2 rounded-lg border border-black/10 dark:border-white/10 hover:border-primary font-medium text-sm transition-colors"
                                >
                                    512GB
                                </button>
                            </div>
                        </div>
                        <div class="flex items-center gap-6">
                            <div>
                                <span
                                    class="text-sm font-bold block mb-3 uppercase tracking-wider"
                                    >Số lượng:</span
                                >
                                <div
                                    class="flex items-center border border-black/10 dark:border-white/10 rounded-lg overflow-hidden w-32"
                                >
                                    <button
                                        class="w-10 h-10 flex items-center justify-center hover:bg-black/5 dark:hover:bg-white/5"
                                        type="button"
                                        @click="decrementQty"
                                    >
                                        <span class="material-symbols-outlined"
                                            >remove</span
                                        >
                                    </button>
                                    <input
                                        class="w-12 text-center border-none focus:ring-0 bg-transparent font-bold"
                                        type="number"
                                        v-model.number="quantity"
                                        min="1"
                                    />
                                    <button
                                        class="w-10 h-10 flex items-center justify-center hover:bg-black/5 dark:hover:bg-white/5"
                                        type="button"
                                        @click="incrementQty"
                                    >
                                        <span class="material-symbols-outlined"
                                            >add</span
                                        >
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 mb-4">
                        <button
                            class="flex-1 h-14 bg-primary hover:bg-primary/90 text-black font-bold rounded-xl flex items-center justify-center gap-2 transition-all shadow-lg shadow-primary/20"
                            type="button"
                            @click="addToCartAction"
                        >
                            <span class="material-symbols-outlined"
                                >shopping_cart</span
                            >
                            Thêm vào giỏ hàng
                        </button>
                        <button
                            class="flex-1 h-14 bg-[#181611] hover:bg-black text-white font-bold rounded-xl flex items-center justify-center gap-2 transition-all"
                        >
                            Mua ngay
                        </button>
                    </div>
                    <p
                        v-if="successMessage"
                        class="text-sm text-green-600 font-semibold"
                    >
                        {{ successMessage }}
                    </p>

                    <div
                        class="grid grid-cols-2 gap-4 text-[13px] font-medium p-4 border border-black/5 dark:border-white/5 rounded-xl bg-black/5 dark:bg-white/5"
                    >
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary"
                                >local_shipping</span
                            >
                            Miễn phí vận chuyển
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary"
                                >verified_user</span
                            >
                            Bảo hành 24 tháng
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary"
                                >published_with_changes</span
                            >
                            Đổi mới trong 30 ngày
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary"
                                >support_agent</span
                            >
                            Hỗ trợ kỹ thuật 24/7
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="border-t border-black/10 dark:border-white/10 pt-12 mb-16"
            >
                <div
                    class="flex border-b border-black/10 dark:border-white/10 mb-8 overflow-x-auto whitespace-nowrap scrollbar-hide"
                >
                    <button
                        class="px-8 py-4 border-b-2 border-primary text-primary font-bold text-lg"
                    >
                        Mô tả sản phẩm
                    </button>
                    <button
                        class="px-8 py-4 border-b-2 border-transparent hover:text-primary transition-colors font-bold text-lg text-[#8a8060]"
                    >
                        Thông số kỹ thuật
                    </button>
                    <button
                        class="px-8 py-4 border-b-2 border-transparent hover:text-primary transition-colors font-bold text-lg text-[#8a8060]"
                    >
                        Chính sách bảo hành
                    </button>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                    <div class="lg:col-span-2 space-y-6">
                        <h2 class="text-2xl font-bold">{{ product.name }}</h2>
                        <p
                            class="leading-relaxed text-[#8a8060] dark:text-gray-400"
                        >
                            {{
                                product.description ||
                                "Sản phẩm cao cấp chính hãng."
                            }}
                        </p>
                        <div class="rounded-xl overflow-hidden bg-white">
                            <img
                                class="w-full h-auto"
                                :src="primaryImage"
                                :alt="product.name"
                            />
                        </div>
                    </div>
                    <div
                        class="bg-black/5 dark:bg-white/5 p-6 rounded-xl h-fit"
                    >
                        <h3
                            class="text-lg font-bold mb-4 flex items-center gap-2"
                        >
                            <span class="material-symbols-outlined text-primary"
                                >list_alt</span
                            >
                            Thông số tóm tắt
                        </h3>
                        <ul class="space-y-4 text-sm font-medium">
                            <li
                                class="flex justify-between py-2 border-b border-black/5 dark:border-white/5"
                            >
                                <span class="text-[#8a8060]">Thương hiệu</span>
                                <span>{{ productBrand }}</span>
                            </li>
                            <li
                                class="flex justify-between py-2 border-b border-black/5 dark:border-white/5"
                            >
                                <span class="text-[#8a8060]">Danh mục</span>
                                <span>{{ productCategory }}</span>
                            </li>
                            <li
                                class="flex justify-between py-2 border-b border-black/5 dark:border-white/5"
                            >
                                <span class="text-[#8a8060]">Giá</span>
                                <span>{{ formatPrice(price) }}</span>
                            </li>
                            <li class="flex justify-between py-2">
                                <span class="text-[#8a8060]">Tình trạng</span>
                                <span>{{
                                    stockCount > 0 ? "Còn hàng" : "Hết hàng"
                                }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mb-16">
                <h2 class="text-2xl font-bold mb-6">Đánh giá từ khách hàng</h2>
                <div
                    class="bg-white dark:bg-white/5 rounded-xl border border-black/5 dark:border-white/10 p-6"
                >
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                        <div class="lg:col-span-3">
                            <div
                                class="bg-[#f8f8f5] dark:bg-white/5 rounded-xl p-6 text-center"
                            >
                                <div class="text-4xl font-bold text-primary">
                                    {{ product?.average_rating || 4.8 }}
                                </div>
                                <div
                                    class="flex justify-center text-primary mt-2"
                                >
                                    <span
                                        v-for="index in 5"
                                        :key="`review-star-${index}`"
                                        class="material-symbols-outlined fill-1"
                                        >star</span
                                    >
                                </div>
                                <p class="text-xs text-[#8a8060] mt-2">
                                    {{ reviewCount }} đánh giá thực tế
                                </p>
                            </div>
                        </div>
                        <div class="lg:col-span-9 space-y-3">
                            <div class="flex items-center gap-4">
                                <span class="text-sm font-medium w-4">5</span>
                                <div
                                    class="flex-1 h-2 bg-[#f5f3f0] rounded-full overflow-hidden"
                                >
                                    <div
                                        class="h-full bg-primary"
                                        style="width: 86%"
                                    ></div>
                                </div>
                                <span class="text-xs text-[#8a8060] w-10"
                                    >86%</span
                                >
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="text-sm font-medium w-4">4</span>
                                <div
                                    class="flex-1 h-2 bg-[#f5f3f0] rounded-full overflow-hidden"
                                >
                                    <div
                                        class="h-full bg-primary"
                                        style="width: 10%"
                                    ></div>
                                </div>
                                <span class="text-xs text-[#8a8060] w-10"
                                    >10%</span
                                >
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="text-sm font-medium w-4">3</span>
                                <div
                                    class="flex-1 h-2 bg-[#f5f3f0] rounded-full overflow-hidden"
                                >
                                    <div
                                        class="h-full bg-primary"
                                        style="width: 3%"
                                    ></div>
                                </div>
                                <span class="text-xs text-[#8a8060] w-10"
                                    >3%</span
                                >
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="text-sm font-medium w-4">2</span>
                                <div
                                    class="flex-1 h-2 bg-[#f5f3f0] rounded-full overflow-hidden"
                                >
                                    <div
                                        class="h-full bg-primary"
                                        style="width: 1%"
                                    ></div>
                                </div>
                                <span class="text-xs text-[#8a8060] w-10"
                                    >1%</span
                                >
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="text-sm font-medium w-4">1</span>
                                <div
                                    class="flex-1 h-2 bg-[#f5f3f0] rounded-full overflow-hidden"
                                >
                                    <div
                                        class="h-full bg-primary"
                                        style="width: 1%"
                                    ></div>
                                </div>
                                <span class="text-xs text-[#8a8060] w-10"
                                    >1%</span
                                >
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 space-y-4">
                        <div
                            class="bg-white dark:bg-white/5 rounded-xl border border-black/5 dark:border-white/10 p-4"
                        >
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="size-9 rounded-full bg-primary/20 text-primary flex items-center justify-center text-xs font-bold"
                                    >
                                        NL
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold">
                                            Nguyễn Linh
                                        </p>
                                        <div
                                            class="flex items-center text-primary"
                                        >
                                            <span
                                                v-for="index in 5"
                                                :key="`review-1-${index}`"
                                                class="material-symbols-outlined text-[16px] fill-1"
                                                >star</span
                                            >
                                        </div>
                                    </div>
                                </div>
                                <span class="text-xs text-[#8a8060]"
                                    >2 ngày trước</span
                                >
                            </div>
                            <p class="text-sm text-[#8a8060]">
                                Máy dùng ổn, mượt, thân cầm rất nhẹ tay. Màu
                                titan nhìn bên ngoài đẹp hơn trong ảnh. Shop
                                giao hàng siêu nhanh, đóng gói cẩn thận 10/10.
                            </p>
                            <div class="mt-3 flex gap-2">
                                <div
                                    class="size-12 rounded-lg bg-[#f5f3f0]"
                                ></div>
                                <div
                                    class="size-12 rounded-lg bg-[#f5f3f0]"
                                ></div>
                            </div>
                        </div>
                        <div
                            class="bg-white dark:bg-white/5 rounded-xl border border-black/5 dark:border-white/10 p-4"
                        >
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="size-9 rounded-full bg-primary/20 text-primary flex items-center justify-center text-xs font-bold"
                                    >
                                        TH
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold">
                                            Trần Hải
                                        </p>
                                        <div
                                            class="flex items-center text-primary"
                                        >
                                            <span
                                                v-for="index in 5"
                                                :key="`review-2-${index}`"
                                                class="material-symbols-outlined text-[16px] fill-1"
                                                >star</span
                                            >
                                        </div>
                                    </div>
                                </div>
                                <span class="text-xs text-[#8a8060]"
                                    >1 tuần trước</span
                                >
                            </div>
                            <p class="text-sm text-[#8a8060]">
                                Sản phẩm tuyệt vời, dịch vụ tại Bee Phone rất
                                chuyên nghiệp. Sẽ còn quay lại ủng hộ.
                            </p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <button
                            class="w-full border border-primary text-primary text-sm font-bold py-3 rounded-lg hover:bg-primary/10 transition-colors"
                            type="button"
                        >
                            Xem tất cả {{ reviewCount }} bình luận
                        </button>
                    </div>
                </div>
            </div>
        </template>
        <template v-else>
            <div class="py-16 text-center">Đang tải sản phẩm...</div>
        </template>

        <div class="mb-12">
            <h2 class="text-2xl font-bold mb-8">Sản phẩm tương tự</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div
                    v-for="item in relatedProducts"
                    :key="item.id"
                    class="group bg-white dark:bg-white/5 rounded-xl border border-black/5 dark:border-white/5 overflow-hidden hover:shadow-xl transition-all hover:-translate-y-1"
                >
                    <div class="aspect-square p-6 relative bg-white">
                        <img
                            class="w-full h-full object-contain group-hover:scale-105 transition-transform"
                            :src="item.image || fallbackImage"
                            :alt="item.name"
                        />
                    </div>
                    <div class="p-4">
                        <h3
                            class="font-bold text-sm mb-2 group-hover:text-primary transition-colors"
                        >
                            {{ item.name }}
                        </h3>
                        <div class="flex items-center justify-between">
                            <div class="font-bold text-primary">
                                {{ formatPrice(item.price || 0) }}
                            </div>
                            <div class="text-[10px] font-bold text-red-500">
                                -{{ item.discount || 0 }}%
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    v-if="!relatedProducts.length"
                    class="col-span-full text-center text-[#8a8060]"
                >
                    Chưa có sản phẩm tương tự.
                </div>
            </div>
        </div>
    </main>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import { addToCart } from "../stores/cartStore";
const product = ref(null);
const relatedProducts = ref([]);
const quantity = ref(1);
const successMessage = ref("");
const staticProduct = {
    id: "static-product",
    name: "iPhone 15 Pro - Bee Phone Edition",
    price: 28990000,
    compare_at_price: 32500000,
    average_rating: 4.8,
    review_count: 128,
    stock: 15,
    is_hot: true,
    description:
        "iPhone 15 Pro là chiếc iPhone đầu tiên sở hữu thiết kế từ titan chuẩn hàng không vũ trụ.",
    brand: { name: "Apple" },
    category: { name: "Điện thoại" },
    images: [
        "https://lh3.googleusercontent.com/aida-public/AB6AXuDz5YAHqj-HALIdOA-n07FlbPf3JveqBNZKGn_vWPQT8wnqCZWMWLLo09qsslAH6miMChN8SENWCsbkMLg92pNAx2dR-ftClFWr2ESDO_Yz17q8maD-FeY5I__TeEzjuT7uUNftiGwUDKTnJo2X19mZIf9r4St7QEFrCOHx_RmIAhX6Kj4736GHd7f7fFz5kHniM2vJM4ZaI7vU7JhwNpTHr4G07Dq_MeoM8ZIPjqOLyUJdJZZ3_1765uD7GwuToR-tB-K76MQ9yws",
        "https://lh3.googleusercontent.com/aida-public/AB6AXuDW3eFX5Z64nc1oEI8wy3E9E2pzXUBo-r4v9QSy7Qi-wmUFvi-4nl1Sn88nI4DKVyaMuB_4ISH84p8LDzSXxZOkHkTxmG1cpwgXMZeolpZZ79HIboDHBguRXasribDYyhZh-Osv68psW--11tW66vDmUr-8InIDjkasOrqc2SZLiw-7KaiO_3cluZWp_4KIeNFDYAsbLNSbIZwAP-xT9C5zqom3oeZfIQMNByjt0gdjmHkV3noi6AvEFcZow60XPhFCSicBsN3HUnQ",
        "https://lh3.googleusercontent.com/aida-public/AB6AXuB5cg50ZApe9hweSng0CD8HplpgSn0zZufZkNsEqnruMlIA05UujB36aWwao6VfT-uhWvhMnvNXKiwiot_IYVn9C1Au5F8xX-fwNREKxSIUbv5pHuroCLHAvvWMAaDxIOwPHwmTzEUW4SxJExyL-LajeSJp_qNOQZBDYwUJsDj9dmtk5dz2XbFBPvz_Vc13rhvIFT6IvfEFXGC-UVediY_4FglBfx8_wGWPMQGV7kICglIBTpT3z5mzvNlYCZ0BjB5OI7bhRWiMmAg",
    ],
};
const staticRelatedProducts = [
    {
        id: "static-iphone-15",
        name: "iPhone 15 128GB - Hồng",
        price: 21490000,
        image: "https://lh3.googleusercontent.com/aida-public/AB6AXuARzgCb6fis-Ab6jIUpK0CjBGe1VEThUg8IvrvWk0hEukh1xiNqf4VkzsiAleEA5cyVtoNZjtnbeq4uvCbQnKAE4k7jqLIGMCzKOGOtIDbMEgdftcww-btfrKF56v7iKKpKig4emJb1IBZ5yFIL4iunIQJ3VBw0SMP8h7F_1qp3vvqSkszqe-a4WYR8HHWQ0-RiV-bxJ9XQa93OeB0DdxcrB8XbYjmTgq_f9hX78N8ihb_Ev2MCbzisPz-gp7mqPDG6RfhR6bDwGI4",
        discount: 6,
    },
    {
        id: "static-ipad-air",
        name: "iPad Air M2 11 inch Wifi",
        price: 16490000,
        image: "https://lh3.googleusercontent.com/aida-public/AB6AXuCDQa3G5QfnDFNls-EGaL0MO0lcAyOEqgnnEeLs4-Lo6jDvGKwcGy-swCr9AOsk735D_1ARM2W4jA9h6DTjj-HC745QeRIxEXWmavEVk9IvnVW0bTiI4r2CDv2lQ1J6-0Bp7bUq7HeHHCb2s3EayM1ySWQJHUAyPF_rVxJZy8gMKS2ct4Ylb3WtaBPY1oYodRctVqrill5E7OBdXrpKcvAbwBxMGtSUzeO1G04sxN8mMWTREjj4fB9Uol7BdDfIYrffODDqz8LKFQc",
        discount: 0,
    },
    {
        id: "static-s24-ultra",
        name: "Galaxy S24 Ultra 256GB",
        price: 29990000,
        image: "https://lh3.googleusercontent.com/aida-public/AB6AXuBSwr_dU7LfFC4SsT5jOD6RNwc_s4PIjkzSQsOs74hmA37NqER__iw3FhAoFxFSfLKIItd2gEZoCHKRiro1IADXlE4lJQW83U_46XBuJu7VwdECM7DgOfa7W2GTaIbTM9h4AnFS9hFvQrv6lVd_2sYbNarEefFvAcPzBd3oDqNYL0OFRE_g6aj8aokMvbq3qPl35OTl8rxXeem9H26JgG8k6p7pPBupz5ulQK-c1m6Ar-OoejYYbdZIO4sVcP5w5m9Z8yYbMgBoQVI",
        discount: 11,
    },
    {
        id: "static-airpods-max",
        name: "AirPods Max - Silver",
        price: 12990000,
        image: "https://lh3.googleusercontent.com/aida-public/AB6AXuB27jh-oRv7yvpJNuzZx5jb5stCHQumFJGhsyOba18MvyN3Yf3JEbD7p3GO3ssKXWasvtKQP5ySqDA_OiWVaCeMYp1AGwVK24XqH3NYEU7OCBa1fqIaaMXc2gzwo1KpbGQfcXuwgevpu_8qmQdTrbEZHGioRq6LPJUAMZNg-hiZsYepqyVmNi3J3oVZUv3i3PSiy3m6NhyC9zRb8LUhECJZnlBcvQ5yaQWq4ynZGeUjDb2lKiYmwD1fJRpZ58g8ukErl77Tbfb_GCQ",
        discount: 7,
    },
];
const fallbackImage =
    "https://lh3.googleusercontent.com/aida-public/AB6AXuCAYyIHcn21YaLBOSfA6rv1sFokeyDt0_0ebLGefwsyo9vOCeH9i41Op-CiL93C5ywhxz0BTVlR376ZfHZlvACnc5Ijl3UEzLNATs-GjNfj1HaihZR2T__Vr_nlXp5PhGWNA7F7H-xzxXWwcmOogFt5TkBwGKdF7zyQa-CzVWXVx2ADS5-goOfd-aOV_vJggmpkUpUOrNVlCveCejiIelva-EjPW2dbonpuNV3hN1UGk-iv1VxUxAOcwjNINgZY62fsR1N5VwTn1AQ";

const images = computed(() => {
    const list = Array.isArray(product.value?.images)
        ? product.value.images
        : [];
    return list.length ? list : [fallbackImage];
});

const primaryImage = computed(() => images.value[0] || fallbackImage);

const productBrand = computed(
    () =>
        product.value?.brand?.name ||
        product.value?.brand_name ||
        product.value?.brand ||
        "Bee Phone",
);

const productCategory = computed(
    () =>
        product.value?.category?.name ||
        product.value?.category_name ||
        "Điện thoại",
);

const price = computed(
    () =>
        product.value?.sale_price ??
        product.value?.price ??
        product.value?.salePrice ??
        0,
);

const comparePrice = computed(
    () =>
        product.value?.compare_at_price ??
        product.value?.original_price ??
        product.value?.comparePrice ??
        0,
);

const savings = computed(() =>
    comparePrice.value > price.value ? comparePrice.value - price.value : 0,
);

const rating = computed(() =>
    Math.round(product.value?.average_rating ?? product.value?.rating ?? 0),
);

const reviewCount = computed(
    () => product.value?.review_count ?? product.value?.reviews_count ?? 0,
);

const ratingText = computed(() =>
    reviewCount.value
        ? `${rating.value}.0 (${reviewCount.value} đánh giá)`
        : "Chưa có đánh giá",
);

const stockCount = computed(
    () =>
        product.value?.stock ??
        product.value?.quantity ??
        product.value?.inventory ??
        0,
);

const badgeLabel = computed(() =>
    product.value?.is_hot ? "Bán chạy" : "Nổi bật",
);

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

const loadProduct = () => {
    product.value = staticProduct;
    quantity.value = 1;
};

const loadRelated = () => {
    relatedProducts.value = staticRelatedProducts;
};

onMounted(() => {
    loadProduct();
    loadRelated();
});

const incrementQty = () => {
    quantity.value += 1;
};

const decrementQty = () => {
    quantity.value = Math.max(1, quantity.value - 1);
};

const addToCartAction = () => {
    if (!product.value) {
        return;
    }
    const payload = {
        ...product.value,
        image: primaryImage.value,
        price: price.value,
        sale_price: price.value,
    };
    addToCart(payload, quantity.value);
    successMessage.value = `Đã thêm ${quantity.value} sản phẩm vào giỏ hàng.`;
    window.clearTimeout(clearMessageTimer);
    clearMessageTimer = window.setTimeout(() => {
        successMessage.value = "";
    }, 2000);
};

let clearMessageTimer = 0;
</script>

<style scoped>
.material-symbols-outlined.fill-1 {
    font-variation-settings: "FILL" 1;
}
</style>
