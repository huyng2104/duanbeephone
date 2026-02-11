<template>
    <main class="max-w-[1440px] mx-auto px-4 lg:px-12 py-10">
        <section class="flex flex-col gap-8">
            <div
                class="flex flex-col md:flex-row md:items-center justify-between gap-4"
            >
                <div class="flex flex-col gap-1">
                    <h1
                        class="text-[#181611] text-3xl font-black leading-tight tracking-tight"
                    >
                        Sản phẩm yêu thích của bạn
                    </h1>
                    <p class="text-[#8a8060] text-base font-normal">
                        Quản lý danh sách các sản phẩm bạn quan tâm nhất
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <button
                        class="flex flex-1 md:flex-none items-center justify-center rounded-lg h-11 px-5 bg-white border border-[#f5f3f0] text-[#181611] text-sm font-bold hover:bg-gray-50 transition-colors"
                        type="button"
                    >
                        Xóa tất cả
                    </button>
                    <button
                        class="flex flex-1 md:flex-none items-center justify-center rounded-lg h-11 px-5 bg-primary text-[#181611] text-sm font-bold hover:shadow-lg transition-all active:scale-[0.98]"
                        type="button"
                    >
                        Thêm tất cả vào giỏ
                    </button>
                </div>
            </div>

            <div
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"
            >
                <div
                    class="bg-white rounded-xl overflow-hidden border border-[#f5f3f0] hover:shadow-xl transition-all group relative"
                >
                    <button
                        class="absolute top-3 right-3 z-10 size-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-red-500 shadow-sm hover:scale-110 transition-transform"
                        type="button"
                    >
                        <span
                            class="material-symbols-outlined fill-icon text-2xl"
                            >favorite</span
                        >
                    </button>
                    <div
                        class="aspect-square bg-[#f8f8f5] p-6 flex items-center justify-center"
                    >
                        <div
                            class="w-full h-full bg-center bg-no-repeat bg-contain"
                            style="
                                background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuB8k-2fsLJOkgDZbGyfqmFtwcnlxf3xDxjEGx8VDgSF6wwVWDfTqlBqq4Gkx5F1dVmsJkrBgxFQCkloMxqzfWhMfx9nhVjMg0UWDdME9ps5uoI7F0Ndy8_SEoYD6pk6p8RtcfqNPWD7lDwcdCp1sLaUVn8L0W0ACx_4l4S39DyVCw34HaEEmZnvZMNqJ8xchIpq27LHC8Mo52Uh0O-rHouUG2UFSG6XhnA89pDl1imstv-2lLqzuT26l0aqL6alnU__4_U2gb1-4XI&quot;);
                            "
                        ></div>
                    </div>
                    <div class="p-5 flex flex-col gap-3">
                        <div class="flex justify-between items-start">
                            <span
                                class="px-2 py-1 rounded bg-green-100 text-green-700 text-[10px] font-bold uppercase tracking-wider"
                                >Còn hàng</span
                            >
                        </div>
                        <h3
                            class="text-[#181611] text-base font-bold line-clamp-2 min-h-[3rem]"
                        >
                            iPhone 15 Pro Max 256GB - Titan tự nhiên
                        </h3>
                        <div class="flex flex-col">
                            <span class="text-[#181611] text-lg font-black"
                                >28.990.000đ</span
                            >
                            <span
                                class="text-[#8a8060] text-xs line-through italic"
                                >34.990.000đ</span
                            >
                        </div>
                        <button
                            class="mt-2 w-full flex items-center justify-center gap-2 rounded-lg h-10 bg-primary/10 hover:bg-primary text-[#181611] text-sm font-bold transition-all group"
                            type="button"
                        >
                            <span
                                class="material-symbols-outlined text-xl group-hover:fill-icon"
                                >shopping_cart</span
                            >
                            Thêm vào giỏ
                        </button>
                    </div>
                </div>

                <div
                    class="bg-white rounded-xl overflow-hidden border border-[#f5f3f0] hover:shadow-xl transition-all group relative opacity-90"
                >
                    <button
                        class="absolute top-3 right-3 z-10 size-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-red-500 shadow-sm hover:scale-110 transition-transform"
                        type="button"
                    >
                        <span
                            class="material-symbols-outlined fill-icon text-2xl"
                            >favorite</span
                        >
                    </button>
                    <div
                        class="aspect-square bg-[#f8f8f5] p-6 flex items-center justify-center"
                    >
                        <div
                            class="w-full h-full bg-center bg-no-repeat bg-contain"
                            style="
                                background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuDp59MPi0XADNlteGtpPkixESEW3253cXEpug1GVl1Uw2WCje-ICGDZCHveGQ79CBvhFR96t_BIpNnkrj5FFaiSEXPh_LMr18CWAu6RSIkf___H2EmYqBO8G8Y1aWqSqpKEYyeDy6cWT_ngjfi7G3gO_z0XxWOHgcJKYqtj5E3IAeSHiQUnprXza66JfT1iMKWQgZ3NBKfo4CGE8-2Q9A3GrUZ_lwVBvXPmu3OxdiOUbHCmV4szqgpUonaZqfMzzVSpvRwP1ZEaLr0&quot;);
                            "
                        ></div>
                    </div>
                    <div class="p-5 flex flex-col gap-3">
                        <div class="flex justify-between items-start">
                            <span
                                class="px-2 py-1 rounded bg-gray-100 text-gray-500 text-[10px] font-bold uppercase tracking-wider"
                                >Tạm hết hàng</span
                            >
                        </div>
                        <h3
                            class="text-[#181611] text-base font-bold line-clamp-2 min-h-[3rem]"
                        >
                            Samsung Galaxy S24 Ultra 12GB/512GB
                        </h3>
                        <div class="flex flex-col">
                            <span class="text-[#181611] text-lg font-black"
                                >26.490.000đ</span
                            >
                            <span
                                class="text-[#8a8060] text-xs line-through italic"
                                >31.990.000đ</span
                            >
                        </div>
                        <button
                            class="mt-2 w-full flex items-center justify-center gap-2 rounded-lg h-10 bg-gray-100 text-gray-400 text-sm font-bold cursor-not-allowed"
                            type="button"
                            disabled
                        >
                            Thông báo khi có hàng
                        </button>
                    </div>
                </div>

                <div
                    class="bg-white rounded-xl overflow-hidden border border-[#f5f3f0] hover:shadow-xl transition-all group relative"
                >
                    <button
                        class="absolute top-3 right-3 z-10 size-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-red-500 shadow-sm hover:scale-110 transition-transform"
                        type="button"
                    >
                        <span
                            class="material-symbols-outlined fill-icon text-2xl"
                            >favorite</span
                        >
                    </button>
                    <div
                        class="aspect-square bg-[#f8f8f5] p-6 flex items-center justify-center"
                    >
                        <div
                            class="w-full h-full bg-center bg-no-repeat bg-contain"
                            style="
                                background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuC7BKlMw3H7yUAO6MvMHcKElfWxmz9O3x3lYG_X9lIKkTeUN4cdXshmqtMfgQyeFV_cCtGVfOxXjESJrTFdvxiOgyETwaKnUit1zJDWpiZXtjGHt9ev-4hFMo7hVOo-b2GX9SwlOTSWjGxw9dq8WCU69Xzn-cU8iWdtYwxPAMJTx4JgU9CzkfrpB4fNtmi1nGKwwSUKKg-ZQysb7Y5jCyuGcOMJZxQSu1tN7nOhi2iBwGYwxsAGqCXaD_xYtTcXRiBfoGG00fzM3oE&quot;);
                            "
                        ></div>
                    </div>
                    <div class="p-5 flex flex-col gap-3">
                        <div class="flex justify-between items-start">
                            <span
                                class="px-2 py-1 rounded bg-green-100 text-green-700 text-[10px] font-bold uppercase tracking-wider"
                                >Còn hàng</span
                            >
                        </div>
                        <h3
                            class="text-[#181611] text-base font-bold line-clamp-2 min-h-[3rem]"
                        >
                            AirPods Pro (2nd Generation) với MagSafe USB-C
                        </h3>
                        <div class="flex flex-col">
                            <span class="text-[#181611] text-lg font-black"
                                >4.990.000đ</span
                            >
                            <span
                                class="text-[#8a8060] text-xs line-through italic"
                                >6.190.000đ</span
                            >
                        </div>
                        <button
                            class="mt-2 w-full flex items-center justify-center gap-2 rounded-lg h-10 bg-primary/10 hover:bg-primary text-[#181611] text-sm font-bold transition-all group"
                            type="button"
                        >
                            <span
                                class="material-symbols-outlined text-xl group-hover:fill-icon"
                                >shopping_cart</span
                            >
                            Thêm vào giỏ
                        </button>
                    </div>
                </div>

                <div
                    class="bg-white rounded-xl overflow-hidden border border-[#f5f3f0] hover:shadow-xl transition-all group relative"
                >
                    <button
                        class="absolute top-3 right-3 z-10 size-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-red-500 shadow-sm hover:scale-110 transition-transform"
                        type="button"
                    >
                        <span
                            class="material-symbols-outlined fill-icon text-2xl"
                            >favorite</span
                        >
                    </button>
                    <div
                        class="aspect-square bg-[#f8f8f5] p-6 flex items-center justify-center"
                    >
                        <div
                            class="w-full h-full bg-center bg-no-repeat bg-contain"
                            style="
                                background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuB3_a_0g5l_S6z_N8QUB_XWqkkLXxhIL2bL3s6beA7HTmewF5UweBRFjgxzbN0eovd43Kwz60KzelIj_7QIfo6cS40ltZwRcsCwWt6v5nZguizIvdWhrfOHEosWJ5rwoxcbbK6HMm3OvGqY46lu2UijN-aK2d24MC23NvmPtZjr3Bx9r7pCa-bbVNAJfgOCSQca55QIPu1DK6ymMmD3YEoYT-7Q5aQQv182xQWQeMx5AYssHZRNk4xZIwK1bCABizzdWWxICnpf4BA&quot;);
                            "
                        ></div>
                    </div>
                    <div class="p-5 flex flex-col gap-3">
                        <div class="flex justify-between items-start">
                            <span
                                class="px-2 py-1 rounded bg-green-100 text-green-700 text-[10px] font-bold uppercase tracking-wider"
                                >Còn hàng</span
                            >
                        </div>
                        <h3
                            class="text-[#181611] text-base font-bold line-clamp-2 min-h-[3rem]"
                        >
                            Ốp lưng Silicone với MagSafe cho iPhone 15 - Xanh
                            Dương
                        </h3>
                        <div class="flex flex-col">
                            <span class="text-[#181611] text-lg font-black"
                                >1.290.000đ</span
                            >
                            <span
                                class="text-[#8a8060] text-xs line-through italic"
                                >1.490.000đ</span
                            >
                        </div>
                        <button
                            class="mt-2 w-full flex items-center justify-center gap-2 rounded-lg h-10 bg-primary/10 hover:bg-primary text-[#181611] text-sm font-bold transition-all group"
                            type="button"
                        >
                            <span
                                class="material-symbols-outlined text-xl group-hover:fill-icon"
                                >shopping_cart</span
                            >
                            Thêm vào giỏ
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </main>
</template>
<script setup></script>

<style scoped>
.fill-icon {
    font-variation-settings: "FILL" 1;
}
</style>
