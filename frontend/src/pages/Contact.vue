<template>
    <main class="max-w-[1200px] mx-auto px-4 lg:px-10 py-10">
        <div class="mb-10 text-center max-w-2xl mx-auto">
            <h1
                class="text-[#181611] text-4xl lg:text-5xl font-black leading-tight tracking-[-0.033em] mb-4"
            >
                Chúng tôi có thể giúp gì cho bạn?
            </h1>
            <p class="text-[#8a8060] text-lg font-normal leading-normal">
                Tìm kiếm câu trả lời nhanh chóng hoặc gửi yêu cầu hỗ trợ trực
                tiếp cho đội ngũ Bee Phone
            </p>
        </div>

        <div class="max-w-3xl mx-auto mb-16">
            <div class="px-4 py-3">
                <label
                    class="flex flex-col min-w-40 h-14 w-full shadow-lg rounded-xl overflow-hidden"
                >
                    <div class="flex w-full flex-1 items-stretch rounded-xl">
                        <div
                            class="text-[#8a8060] flex border-none bg-white items-center justify-center pl-5 border-r-0"
                        >
                            <span class="material-symbols-outlined"
                                >search</span
                            >
                        </div>
                        <input
                            class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden text-[#181611] focus:outline-0 focus:ring-0 border-none bg-white h-full placeholder:text-[#8a8060] px-4 pl-3 text-lg font-normal leading-normal"
                            placeholder="Tìm kiếm câu hỏi thường gặp..."
                            value=""
                        />
                    </div>
                </label>
            </div>
        </div>

        <section class="mb-20">
            <div class="flex items-center justify-center gap-2 mb-8">
                <span class="material-symbols-outlined text-primary"
                    >help_center</span
                >
                <h2
                    class="text-[#181611] text-2xl font-bold leading-tight tracking-[-0.015em]"
                >
                    Câu hỏi thường gặp (FAQ)
                </h2>
            </div>
            <div
                class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-4"
            >
                <details
                    class="flex flex-col rounded-xl border border-[#e6e3db] bg-white px-5 py-4 group cursor-pointer hover:border-primary/50 transition-colors"
                    open
                >
                    <summary
                        class="flex items-center justify-between gap-6 py-1 list-none"
                    >
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary"
                                >local_shipping</span
                            >
                            <p class="text-[#181611] text-base font-semibold">
                                Giao hàng
                            </p>
                        </div>
                        <span
                            class="material-symbols-outlined text-[#181611] group-open:rotate-180 transition-transform"
                            >expand_more</span
                        >
                    </summary>
                    <p class="text-[#8a8060] text-sm leading-relaxed pt-4">
                        Bee Phone hỗ trợ giao hàng hỏa tốc trong 2h tại Hà Nội
                        và TP.HCM. Đối với các tỉnh thành khác, thời gian nhận
                        hàng từ 2-4 ngày làm việc. Chúng tôi miễn phí vận chuyển
                        cho đơn hàng trên 2 triệu đồng.
                    </p>
                </details>
                <details
                    class="flex flex-col rounded-xl border border-[#e6e3db] bg-white px-5 py-4 group cursor-pointer hover:border-primary/50 transition-colors"
                >
                    <summary
                        class="flex items-center justify-between gap-6 py-1 list-none"
                    >
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary"
                                >assignment_return</span
                            >
                            <p class="text-[#181611] text-base font-semibold">
                                Đổi trả
                            </p>
                        </div>
                        <span
                            class="material-symbols-outlined text-[#181611] group-open:rotate-180 transition-transform"
                            >expand_more</span
                        >
                    </summary>
                    <p class="text-[#8a8060] text-sm leading-relaxed pt-4">
                        Quý khách có thể đổi trả sản phẩm trong vòng 30 ngày nếu
                        phát sinh lỗi từ nhà sản xuất. Sản phẩm phải còn nguyên
                        hộp, phụ kiện và chưa qua sửa chữa bên ngoài.
                    </p>
                </details>
                <details
                    class="flex flex-col rounded-xl border border-[#e6e3db] bg-white px-5 py-4 group cursor-pointer hover:border-primary/50 transition-colors"
                >
                    <summary
                        class="flex items-center justify-between gap-6 py-1 list-none"
                    >
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary"
                                >verified_user</span
                            >
                            <p class="text-[#181611] text-base font-semibold">
                                Bảo hành
                            </p>
                        </div>
                        <span
                            class="material-symbols-outlined text-[#181611] group-open:rotate-180 transition-transform"
                            >expand_more</span
                        >
                    </summary>
                    <p class="text-[#8a8060] text-sm leading-relaxed pt-4">
                        Mọi sản phẩm tại Bee Phone đều được hưởng chính sách bảo
                        hành chính hãng 12 tháng. Bạn có thể tra cứu bảo hành
                        điện tử qua số IMEI/Serial Number ngay trên website.
                    </p>
                </details>
                <details
                    class="flex flex-col rounded-xl border border-[#e6e3db] bg-white px-5 py-4 group cursor-pointer hover:border-primary/50 transition-colors"
                >
                    <summary
                        class="flex items-center justify-between gap-6 py-1 list-none"
                    >
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary"
                                >payments</span
                            >
                            <p class="text-[#181611] text-base font-semibold">
                                Thanh toán
                            </p>
                        </div>
                        <span
                            class="material-symbols-outlined text-[#181611] group-open:rotate-180 transition-transform"
                            >expand_more</span
                        >
                    </summary>
                    <p class="text-[#8a8060] text-sm leading-relaxed pt-4">
                        Chúng tôi chấp nhận thanh toán qua thẻ VISA/MasterCard,
                        chuyển khoản, ví MoMo, ZaloPay và hỗ trợ trả góp 0% lãi
                        suất qua thẻ tín dụng hoặc các công ty tài chính.
                    </p>
                </details>
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-10 items-start">
            <div
                class="lg:col-span-3 bg-white rounded-2xl border border-[#e6e3db] p-8 shadow-sm"
            >
                <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary"
                        >mail</span
                    >
                    Gửi yêu cầu hỗ trợ
                </h3>
                <form class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-semibold"
                                >Họ và tên</label
                            >
                            <input
                                class="rounded-lg border-[#e6e3db] bg-background-light focus:border-primary focus:ring-primary w-full px-4 py-3"
                                placeholder="Nhập họ tên của bạn"
                                type="text"
                            />
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-semibold">Email</label>
                            <input
                                class="rounded-lg border-[#e6e3db] bg-background-light focus:border-primary focus:ring-primary w-full px-4 py-3"
                                placeholder="example@email.com"
                                type="email"
                            />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-semibold"
                                >Số điện thoại</label
                            >
                            <input
                                class="rounded-lg border-[#e6e3db] bg-background-light focus:border-primary focus:ring-primary w-full px-4 py-3"
                                placeholder="0xxx xxx xxx"
                                type="tel"
                            />
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-semibold"
                                >Chủ đề cần hỗ trợ</label
                            >
                            <select
                                class="rounded-lg border-[#e6e3db] bg-background-light focus:border-primary focus:ring-primary w-full px-4 py-3"
                            >
                                <option>Tư vấn mua hàng</option>
                                <option>Hỗ trợ kỹ thuật</option>
                                <option>Khiếu nại dịch vụ</option>
                                <option>Yêu cầu bảo hành</option>
                                <option>Khác</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-semibold"
                            >Nội dung lời nhắn</label
                        >
                        <textarea
                            class="rounded-lg border-[#e6e3db] bg-background-light focus:border-primary focus:ring-primary w-full px-4 py-3"
                            placeholder="Bạn cần chúng tôi hỗ trợ gì?"
                            rows="5"
                        ></textarea>
                    </div>
                    <button
                        class="w-full md:w-auto min-w-[200px] h-14 bg-primary text-[#181611] font-bold text-lg rounded-xl hover:opacity-90 transition-all shadow-md shadow-primary/20 flex items-center justify-center gap-2"
                        type="button"
                    >
                        <span class="material-symbols-outlined">send</span>
                        Gửi yêu cầu
                    </button>
                </form>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div
                    class="bg-white rounded-2xl border border-[#e6e3db] p-8 shadow-sm"
                >
                    <h3 class="text-xl font-bold mb-6">Liên hệ trực tiếp</h3>
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div
                                class="p-3 rounded-full bg-primary/20 text-primary"
                            >
                                <span class="material-symbols-outlined"
                                    >call</span
                                >
                            </div>
                            <div>
                                <p
                                    class="text-xs font-semibold uppercase text-[#8a8060] tracking-wider"
                                >
                                    Hotline 24/7
                                </p>
                                <p class="text-lg font-bold">1900 8888</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div
                                class="p-3 rounded-full bg-primary/20 text-primary"
                            >
                                <span class="material-symbols-outlined"
                                    >alternate_email</span
                                >
                            </div>
                            <div>
                                <p
                                    class="text-xs font-semibold uppercase text-[#8a8060] tracking-wider"
                                >
                                    Email hỗ trợ
                                </p>
                                <p class="text-lg font-bold">
                                    support@beephone.vn
                                </p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div
                                class="p-3 rounded-full bg-primary/20 text-primary"
                            >
                                <span class="material-symbols-outlined"
                                    >location_on</span
                                >
                            </div>
                            <div>
                                <p
                                    class="text-xs font-semibold uppercase text-[#8a8060] tracking-wider"
                                >
                                    Địa chỉ cửa hàng
                                </p>
                                <p class="text-base font-medium">
                                    123 Đường Láng, Quận Đống Đa, Hà Nội
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-[#e6e3db] rounded-2xl h-64 w-full overflow-hidden relative group"
                    data-location="Hanoi, Vietnam"
                >
                    <div
                        class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                        data-alt="Google Maps location preview of Bee Phone store"
                        style="
                            background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuDAdd2UHS0Gr0pyQyQ1icq1S6EaTjSiZqkkarE8LHKx5l3YZB25roFrllb49cEkJAGR7WmrJsxqAPE5f7fQENPjO4I-NEpgaSrYwSXuyOwxV-PMDPdxzGR78w8vjTP8Ig8vCAUmGn8DyQa4NCMCoqmh3ykKljG98GxWbAjo3lWYhlPoHasGG5mo3qobyKr42TQRNiYGphVj0meFPNG6VEcwRfbf8Z0UYMm3yNFC0TazqWzMOltEwFMRXjbmTdYYPy_JDRg_Kkkb5GI&quot;);
                        "
                    ></div>
                    <div
                        class="absolute inset-0 bg-black/10 flex items-center justify-center"
                    >
                        <div
                            class="bg-white px-4 py-2 rounded-lg shadow-xl flex items-center gap-2"
                        >
                            <span class="material-symbols-outlined text-red-500"
                                >location_on</span
                            >
                            <span class="text-sm font-bold"
                                >Bee Phone Hà Nội</span
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div
        class="fixed bottom-6 right-6 z-[60] flex flex-col items-end gap-3 group"
    >
        <div
            class="bg-white shadow-2xl rounded-xl py-3 px-5 border border-[#e6e3db] animate-bounce transition-all duration-300 transform opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0"
        >
            <p class="text-sm font-bold text-[#181611]">
                Chat với nhân viên tư vấn 👋
            </p>
        </div>
        <button
            class="size-16 bg-primary text-[#181611] rounded-full shadow-2xl flex items-center justify-center hover:scale-110 transition-transform relative"
            type="button"
        >
            <span class="material-symbols-outlined text-3xl">chat</span>
            <span
                class="absolute top-0 right-0 size-4 bg-red-500 border-2 border-white rounded-full"
            ></span>
        </button>
    </div>
</template>

<script setup></script>
