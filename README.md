# Hệ thống quản lý tiêm chủng nội bộ

Bản mẫu học tập PHP dùng để thực hành quản lý hồ sơ, tiếp nhận, sàng lọc, lập phiếu thanh toán và ghi nhận mũi tiêm.

> Dự án chỉ dùng dữ liệu giả trên máy thử cục bộ. Không sử dụng cho vận hành y tế hoặc lưu thông tin thật.

## Công nghệ

- PHP 8.1 trở lên
- PDO và MySQL/MariaDB
- HTML, CSS thuần
- Apache/XAMPP
- Không sử dụng Bootstrap

## Cài đặt

1. Đặt thư mục `tiemchung_nhom` trong `htdocs` của XAMPP.
2. Bật Apache và MySQL.
3. Kiểm tra trong phpMyAdmin rằng chưa tồn tại cơ sở dữ liệu `tiemchung_nhom_demo`. Nếu đã tồn tại, đổi tên thống nhất trong `database.sql`, `du_lieu_mau.sql` và `ket_noi.php`.
4. Import `database.sql` bằng phpMyAdmin.
5. Kiểm tra thông tin kết nối trong `ket_noi.php`.
6. Tùy chọn, import `du_lieu_mau.sql` để có dữ liệu giả.
7. Mở XAMPP Shell trong thư mục dự án và chạy:

```bat
php khoi_tao_demo.php admin_demo MatKhauDemo123
```

Hoặc dùng đường dẫn đầy đủ của PHP:

```bat
C:\xampp\php\php.exe khoi_tao_demo.php admin_demo MatKhauDemo123
```

Tên đăng nhập và mật khẩu trên chỉ là dữ liệu demo.

8. Mở `http://localhost/tiemchung_nhom/dang_nhap.php`.

## Luồng thử nghiệm

1. Quản trị tạo nhân viên lễ tân và nhân viên y tế.
2. Lễ tân tạo hồ sơ người tiêm.
3. Lễ tân tạo lượt tiêm và chọn vắc xin.
4. Nhân viên y tế ghi kết quả sàng lọc.
5. Lễ tân chọn các lượt được chỉ định để lập phiếu.
6. Xác nhận đã thu tiền trên phiếu.
7. Nhân viên y tế xác nhận mũi tiêm sau khi tiêm thực tế.
8. Kiểm tra lịch sử tiêm theo từng hồ sơ người tiêm.

## Phân công học tập

- **TV1:** `dang_nhap.php`, `dang_xuat.php`, quản lý nhân viên và `tong_quan.php`
- **TV2:** hồ sơ người tiêm, tìm kiếm, sửa thông tin, chi tiết và lịch sử
- **TV3:** lập phiếu, nhiều dòng phiếu, thanh toán và transaction
- **TV4:** tiếp nhận lượt tiêm và sàng lọc
- **TV5:** danh mục vắc xin và xác nhận mũi tiêm

Các file `ket_noi.php`, `chung.php`, `dau_trang.php`, `cuoi_trang.php` và `giao_dien.css` dùng chung trong toàn dự án.

## Khắc phục lỗi

- Nếu không kết nối được CSDL: bật MySQL và kiểm tra tên CSDL, host, tài khoản trong `ket_noi.php`.
- Nếu thiếu cột: có thể đang kết nối sai CSDL.
- Nếu PHP báo thiếu `mb_strlen`: bật extension `mbstring`.
- Nếu terminal không tìm thấy `php`: dùng XAMPP Shell hoặc đường dẫn đầy đủ tới `php.exe`.
- Nếu thấy lỗi quyền truy cập: đăng nhập bằng tài khoản có vai trò phù hợp.

## Giới hạn

Bản mẫu chưa hỗ trợ hủy phiếu, hoàn tiền, lịch hẹn trực tuyến, quản lý lô/vị trí tồn kho, audit đầy đủ hoặc liên thông y tế.
