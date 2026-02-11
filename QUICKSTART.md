# 🚀 Quick Start - Hướng Dẫn Nhanh Admin Panel

## Đăng Nhập Admin

1. **Truy cập URL**: `http://127.0.0.1:8000/admin`
2. **Email**: `admin@example.com`
3. **Password**: `password`

---

## 📌 Các Chức Năng Chính

### 1️⃣ Dashboard (Tổng Quan)

- Xem tổng doanh thu, số đơn hàng, số sản phẩm
- Theo dõi đơn hàng gần đây
- **Đường dẫn**: `/admin`

### 2️⃣ Quản Lý Sản Phẩm

- Thêm sản phẩm mới: **Thêm mới** → Nhập tên, mô tả, giá
- Chỉnh sửa: Bấm icon ✏️ để sửa
- Xóa: Bấm icon 🗑️ để xóa
- **Đường dẫn**: `/admin/products`

### 3️⃣ Quản Lý Danh Mục

- Tổ chức sản phẩm theo danh mục
- Mỗi danh mục có tên, slug, mô tả
- **Đường dẫn**: `/admin/categories`

### 4️⃣ Quản Lý Khách Hàng

- Xem danh sách tất cả người dùng
- Xem chi tiết, chỉnh sửa thông tin
- Xóa tài khoản không cần thiết
- **Đường dẫn**: `/admin/users`

### 5️⃣ Quản Lý Đơn Hàng

- Xem danh sách đơn hàng đầy đủ
- Chi tiết đơn hàng (sản phẩm, giá, khách hàng)
- Cập nhật trạng thái: `pending` → `processing` → `completed`
- Thêm ghi chú cho đơn hàng
- **Đường dẫn**: `/admin/orders`

### 6️⃣ Quản Lý Thanh Toán

- Theo dõi tất cả giao dịch thanh toán
- Cập nhật trạng thái: `pending` → `completed`
- Quản lý phương thức: thẻ, chuyển khoản, ví, COD
- **Đường dẫn**: `/admin/payments`

### 7️⃣ Quản Lý Khuyến Mãi

- Tạo mã giảm giá (VD: "GIAM20")
- Chọn kiểu: **Phần trăm (%)** hoặc **Cố định (đ)**
- Đặt giới hạn số lần dùng
- Chọn khoảng thời gian hết hạn
- **Đường dẫn**: `/admin/promotions`

### 8️⃣ Quản Lý Bài Viết

- Viết tin tức / blog cho trang web
- Trạng thái: **Nháp** (chỉnh sửa), **Xuất bản** (hiển thị), **Lưu trữ** (ẩn)
- Tự động tạo slug từ tiêu đề
- **Đường dẫn**: `/admin/articles`

### 9️⃣ Quản Lý Đánh Giá

- Xem đánh giá từ khách hàng (sao ⭐)
- Xóa đánh giá không phù hợp
- Chỉ xem, không sửa
- **Đường dẫn**: `/admin/reviews`

### 🔟 Quản Lý Banner

- Tạo banner quảng cáo cho trang chủ
- Chọn vị trí: **Trang chủ**, **Danh mục**, **Sản phẩm**
- Thêm hình ảnh (URL) và liên kết
- Bật/tắt banner nhanh chóng
- **Đường dẫn**: `/admin/banners`

### 1️⃣1️⃣ Quản Lý Hỗ Trợ

- Xem các yêu cầu từ khách hàng
- 4 mức ưu tiên: **Bình thường**, **Cao** 🟡, **Khẩn cấp** 🔴
- Thay đổi trạng thái: **Open** → **In Progress** → **Closed**
- **Đường dẫn**: `/admin/tickets`

### 1️⃣2️⃣ Cài Đặt

- Điều chỉnh thông tin cửa hàng
- Tên cửa hàng, email, số điện thoại, địa chỉ
- Mô tả kinh doanh
- **Đường dẫn**: `/admin/settings`

---

## 🎯 Quy Trình Thường Dùng

### Xử Lý Đơn Hàng Mới

```
1. Vào /admin/orders
2. Bấm icon 👁️ để xem chi tiết
3. Bấm ✏️ để chỉnh sửa trạng thái
4. Thay đổi: pending → processing → completed
5. Thêm ghi chú nếu cần
6. Bấm "Lưu thay đổi"
```

### Tạo Khuyến Mãi

```
1. Vào /admin/promotions
2. Bấm "Thêm mới"
3. Nhập mã (VD: THIENAN2024)
4. Chọn kiểu giảm: % hoặc đ
5. Nhập giá trị giảm
6. Đặt ngày bắt đầu & kết thúc
7. Bấm "Tạo khuyến mãi"
```

### Viết Bài Viết

```
1. Vào /admin/articles
2. Bấm "Thêm mới"
3. Nhập tiêu đề (slug tự động)
4. Viết nội dung
5. Chọn trạng thái: draft (chỉnh sửa) hoặc published (hiển thị)
6. Bấm "Tạo bài viết"
```

---

## ⚙️ Thông Tin Kỹ Thuật

### Stack Công Nghệ

- **Backend**: Laravel 11
- **Frontend**: Vue 3 + Vite
- **Database**: MySQL
- **UI**: Bootstrap 5.3 + Custom CSS

### File Cấu Hình Quan Trọng

- `routes/web.php` - Định nghĩa tất cả route
- `.env` - Biến môi trường (DB, session driver)
- `config/database.php` - Cấu hình database

### Lệnh Hữu Ích

```bash
# Khởi động server
php artisan serve

# Chạy migrations
php artisan migrate

# Xem danh sách route
php artisan route:list

# Tạo database migration mới
php artisan make:migration create_table_name

# Tạo model mới
php artisan make:model ModelName -m
```

---

## 🔒 Bảo Mật

- ✅ Admin password được hash (bcrypt)
- ✅ Session-based authentication
- ✅ CSRF protection trên tất cả form
- ✅ Middleware protection cho `/admin` routes
- ✅ Automatic logout khi session hết

---

## 🆘 Troubleshooting

### Nếu không thể đăng nhập

1. Kiểm tra email: `admin@example.com`
2. Kiểm tra password: `password`
3. Xóa file session: `storage/framework/sessions/`
4. Chạy lại: `php artisan migrate --force`

### Nếu trang admin trắng

1. Kiểm tra `.env` có `SESSION_DRIVER=file`
2. Kiểm tra folder `storage/framework/sessions/` tồn tại
3. Chạy: `php artisan config:clear`

### Nếu form validation lỗi

1. Kiểm tra dữ liệu nhập vào
2. Xem error message trong form
3. Kiểm tra database constraints

---

## 📞 Hỗ Trợ

Nếu gặp vấn đề:

1. Kiểm tra error log: `storage/logs/laravel.log`
2. Mở DevTools (F12) xem console errors
3. Kiểm tra database connection

---

**Chúc bạn sử dụng vui vẻ! 🎉**
