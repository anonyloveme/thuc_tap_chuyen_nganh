<?php
// Đổi thông tin kết nối cho phù hợp máy học tập của bạn.
// Dùng cùng múi giờ Việt Nam cho PHP và MySQL để kiểm tra ngày hết hạn.
date_default_timezone_set("Asia/Ho_Chi_Minh");
$may_chu = "localhost";
$ten_csdl = "tiemchung_nhom_demo";
$tai_khoan = "root";
$mat_khau = "";
try {
    $conn = new PDO(
        "mysql:host=$may_chu;dbname=$ten_csdl;charset=utf8mb4",
        $tai_khoan,
        $mat_khau
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    $conn->exec("SET time_zone = '+07:00'");
} catch (PDOException $loi) {
    http_response_code(500);
    exit("Không kết nối được cơ sở dữ liệu. Hãy kiểm tra cấu hình trên máy.");
}
