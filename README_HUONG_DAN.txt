BỘ SOURCE THỰC HÀNH — QUẢN LÝ TIÊM CHỦNG NỘI BỘ
==================================================
Đây là bản mẫu học tập mới cho 5 thành viên, KHÔNG phải source gốc đã sửa trực tiếp. Mở và so sánh với ZIP TV2 cũ để học. Bản gốc không bị thay đổi. Không dùng dữ liệu thật, không đưa lên Internet, không sử dụng để vận hành y tế. Không có Bootstrap: HTML, CSS thuần, PHP thuần, PDO và MySQL/MariaDB.

1. CẦN CHUẨN BỊ
- XAMPP hoặc môi trường có Apache, PHP 8.1 trở lên, MySQL/MariaDB; bật PDO MySQL và mbstring. Cần phpMyAdmin để dễ thao tác.
- Trong XAMPP, bật Apache và MySQL. Tạo bản sao trước khi sửa bất kỳ source hoặc cơ sở dữ liệu nào hiện có.

2. CHẠY BẢN RIÊNG, KHÔNG ĐỤNG DATABASE CŨ
Bước 1: Giải nén, đặt thư mục tiemchung_nhom trong htdocs. Ví dụ Windows: C:\xampp\htdocs\tiemchung_nhom.
Bước 2: Mở phpMyAdmin, kiểm tra chưa có CSDL tên tiemchung_nhom_demo. Nếu đã có, DỪNG LẠI; chọn một tên mới, đổi tên trong database.sql, du_lieu_mau.sql và ket_noi.php cho thống nhất. Không xóa database cũ.
Bước 3: Trong phpMyAdmin, chọn Import và nhập database.sql. File này tạo database mới và 8 bảng. Chỉ import một lần. Nếu tài khoản không có quyền tạo CSDL, cần nhờ người quản trị môi trường học hỗ trợ; không tự thay vào database của nhóm đang dùng.
Bước 4: Mở ket_noi.php, kiểm tra tên database, host và tài khoản MySQL của máy học tập. root và mật khẩu rỗng chỉ là giá trị thường gặp trên XAMPP cục bộ, không mặc định đúng với mọi máy. Không chia sẻ mật khẩu thật.
Bước 5 (tùy chọn): Import du_lieu_mau.sql đúng một lần để có 4 người và 3 vắc xin giả. Nếu không import, tự tạo trên website. Ngày sinh trong dữ liệu mẫu là giả; khi cần thử ngày khác có thể sửa trên form.
Bước 6: Mở terminal trong thư mục dự án và chạy:
  php khoi_tao_demo.php admin_demo MatKhauDemo123
Đây CHỈ là tên và mật khẩu ví dụ, nhập mật khẩu demo tùy chọn dài tối thiểu 8 ký tự; lệnh có thể được lưu trong lịch sử terminal. Trên Windows có thể dùng XAMPP Shell hoặc C:\xampp\php\php.exe thay cho php. File chỉ tạo quản trị viên đầu tiên khi bảng nhan_vien đang rỗng và chỉ chạy từ terminal, không mở bằng trình duyệt.
Bước 7: Mở http://localhost/tiemchung_nhom/dang_nhap.php và đăng nhập bằng tài khoản vừa tạo. Quản trị viên tạo thêm một nhân viên lễ tân và một nhân viên y tế bằng chức năng Nhân viên để thử quyền.

Nếu lỗi kết nối: bật MySQL; đối chiếu ket_noi.php và tên database. Nếu thiếu cột: bạn có thể đang mở sai CSDL; KHÔNG xóa bảng. Nếu PHP báo thiếu mb_strlen: bật extension mbstring. Nếu không tìm thấy php trong terminal: dùng XAMPP Shell hoặc đường dẫn đầy đủ tới php.exe.

3. LÀM VÀ HỌC THEO 5 THÀNH VIÊN
Các tên file là file thật trong bộ này. Mỗi bạn đọc, thử và giải thích code của mình; không phải mỗi bạn tự động đã hoàn thành bài làm.

TV1 — TÀI KHOẢN VÀ TỔNG QUAN
- dang_nhap.php, dang_xuat.php: đăng nhập và thoát; password_verify kiểm tra mật khẩu đã băm, session nhớ người đang đăng nhập.
- danh_sach_nhan_vien.php, them_nhan_vien.php, sua_nhan_vien.php: quản lý nhân viên, đổi vai trò, khóa tài khoản, đổi mật khẩu.
- tong_quan.php: số liệu tổng quan đơn giản; counts từ dữ liệu hiện có, không phải báo cáo tài chính.
- Kiểm tra sai mật khẩu, tài khoản khóa và truy cập sai quyền. Người quản trị trong bản demo có quyền đi hết các bước để thuận tiện kiểm thử, không có nghĩa đó là quy trình phân quyền y tế thực tế.

TV2 — HỒ SƠ NGƯỜI TIÊM VÀ TỔNG HỢP DATABASE
- danh_sach.php: danh sách và tìm kiếm theo tên, điện thoại hoặc CCCD của người tiêm.
- them_nguoi_tiem.php, sua_nguoi_tiem.php: form nhập và sửa; giữ phong cách gần source ZIP của bạn: biến tiếng Việt, PDO, kiểm tra trước khi lưu. Trẻ có thể để trống điện thoại và CCCD, có các ô người đại diện; bản này không bắt buộc đại diện.
- chi_tiet_nguoi_tiem.php: hiển thị thông tin và lịch sử. Lịch sử đọc dữ liệu TV5 theo người tiêm, không tự sinh mũi từ thanh toán.
- database.sql là đề xuất CSDL CHUNG của cả nhóm để học. TV2 tổng hợp, nhưng từng thành viên cần giải thích bảng của mình và cả nhóm phải cùng thống nhất trước khi ghép vào source đang có. Bản này KHÔNG phải bản migration cho database cũ.
- Học theo thứ tự: kiểm tra kết nối → mở danh sách → thêm 1 bé → sửa địa chỉ → xem chi tiết → sau đó mới đọc truy vấn lịch sử. Hai bé có thể có chung số đại diện nhưng có ID riêng.

TV3 — PHIẾU VÀ THANH TOÁN
- lap_hoa_don.php: chọn các lượt được chỉ định, chưa có phiếu, vắc xin còn dùng/còn hạn; tính tổng bằng giá đọc từ CSDL, ghi giá tại thời điểm lập phiếu.
- danh_sach_hoa_don.php, chi_tiet_hoa_don.php: xem phiếu và xác nhận đã thu tiền.
- Một phiếu có nhiều dòng trong chi_tiet_hoa_don. Dùng transaction (giao dịch: lưu toàn bộ hoặc không lưu gì) và ràng buộc UNIQUE để tránh một lượt nằm ở nhiều phiếu. Bản này CHƯA làm hủy phiếu, chỉnh phiếu hoặc hoàn tiền; một lượt đã vào phiếu sẽ không được chọn lại. Báo cáo đúng giới hạn đó.

TV4 — TIẾP NHẬN VÀ SÀNG LỌC
- danh_sach_tiep_nhan.php, them_tiep_nhan.php: mỗi lượt chọn một người và một vắc xin hợp lệ.
- danh_sach_sang_loc.php, sang_loc.php: nhân viên ghi được chỉ định, hoãn hoặc không chỉ định. Quyết định y khoa do nhân viên đưa ra, phần mềm không tự quyết định.
- Sau khi lượt đã được đưa vào phiếu, code không cho tự sửa kết quả sàng lọc; tình huống bất thường xử lý thủ công ngoài bản học tập.

TV5 — DANH MỤC VẮC XIN VÀ XÁC NHẬN MŨI
- danh_sach_vac_xin.php, them_vac_xin.php, sua_vac_xin.php: tên, giá, hạn, trạng thái; vắc xin hết hạn không chọn được cho lượt mới.
- danh_sach_cho_tiem.php, xac_nhan_tiem.php: chỉ cho ghi sau khi tiêm thực tế, lượt có chỉ định, phiếu đã thanh toán, vắc xin còn hạn và chưa có mũi. Bản mẫu ghi ngày hiện tại. Không theo dõi sau tiêm trong website.
- Mỗi loại vắc xin có một hạn dùng để học; thực tế hạn gắn với từng lô. Không dùng mô hình này cho thực tế.

FILE DÙNG CHUNG
- ket_noi.php: kết nối PDO; chung.php: session, quyền, kiểm tra mã, chống gửi form giả CSRF, xuất dữ liệu an toàn. Các bạn đọc sau khi hiểu form cơ bản.
- dau_trang.php, cuoi_trang.php và giao_dien.css: khung giao diện dùng chung; sidebar và bảng lấy cảm hứng từ Figma, không cam kết giống từng pixel và chưa phải prototype Figma.
- Không bỏ kiểm tra quyền, token CSRF, prepared statements, kiểm tra dữ liệu máy chủ hoặc transaction để đổi lấy code ngắn.

4. CHẠY LUỒNG THỬ GIA ĐÌNH
Dùng dữ liệu giả: bốn hồ sơ An, Bình, Chi, Dũng. Lễ tân tạo lượt riêng: An chọn A, Bình A, Chi B, Dũng A. Nhân viên y tế ghi 3 người đầu được chỉ định, Dũng hoãn. Lễ tân chọn 3 lượt đầu để lập 1 phiếu: 500.000 + 500.000 + 400.000 = 1.400.000 đồng; xác nhận đã thu tiền. Kiểm tra trước khi xác nhận tiêm, lịch sử vẫn rỗng. Sau khi giả lập đã tiêm thực tế, nhân viên y tế xác nhận từng lượt; xem lịch sử Chi có B, Dũng vẫn trống. Dữ liệu và giá chỉ minh họa.

5. GIỚI HẠN VÀ KIỂM THỬ
Đã kiểm tra cú pháp PHP, nhập SQL và luồng chính tại môi trường thử riêng bằng PHP/MariaDB: tạo/tìm/sửa hồ sơ, tạo lượt, sàng lọc, phiếu 3 người, thanh toán, ghi từng mũi, lịch sử đúng người, một số quyền và trường hợp lỗi. Kết quả trên máy bạn có thể khác; xem log hoặc gửi ảnh lỗi nếu xảy ra sự cố. Chưa kiểm thử mọi trường hợp, tải, đồng thời thực sự, trình duyệt hoặc môi trường XAMPP của bạn. Cần cả nhóm tiếp tục kiểm thử, review, điều chỉnh và giải thích code trước khi nộp.
Không có hủy phiếu, hoàn tiền, lịch hẹn online, quản lý lô/tồn kho, audit đầy đủ, liên thông hay cơ chế an toàn cho hệ thống thực tế. Thông tin cá nhân/y tế có tính nhạy cảm: chỉ dùng dữ liệu giả và máy thử cục bộ.
