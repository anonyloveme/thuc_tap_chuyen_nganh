<?php
require "chung.php";
$ten_dang_nhap = "";
$loi = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    kiem_tra_csrf();
    $ten_dang_nhap = trim($_POST["ten_dang_nhap"] ?? "");
    $mat_khau = $_POST["mat_khau"] ?? "";
    $cau_lenh = $conn->prepare("SELECT * FROM nhan_vien WHERE ten_dang_nhap = :ten");
    $cau_lenh->execute([":ten" => $ten_dang_nhap]);
    $nguoi_dung = $cau_lenh->fetch();
    if ($nguoi_dung && $nguoi_dung["trang_thai"] === "hoat_dong" && is_string($mat_khau) && password_verify($mat_khau, $nguoi_dung["mat_khau"])) {
        session_regenerate_id(true);
        $_SESSION["nhan_vien_id"] = (int) $nguoi_dung["id"];
        header("Location: tong_quan.php");
        exit;
    }
    $loi = "Thông tin đăng nhập không đúng hoặc tài khoản đã bị khóa.";
}
?>
<!doctype html><html lang="vi"><head><meta charset="utf-8"><title>Đăng nhập</title><link rel="stylesheet" href="giao_dien.css"></head><body>
<main class="dang_nhap"><section class="hop_noi_dung"><h1>Đăng nhập nhân viên</h1><p class="chu_mo">Trung tâm tiêm chủng — bản thực hành nội bộ</p>
<?php if ($loi !== ""): ?><p class="hop_loi"><?= hien_thi($loi) ?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= hien_thi(ma_csrf()) ?>"><div class="o_nhap"><label for="ten_dang_nhap">Tên đăng nhập</label><input id="ten_dang_nhap" name="ten_dang_nhap" value="<?= hien_thi($ten_dang_nhap) ?>" required></div><div class="o_nhap"><label for="mat_khau">Mật khẩu</label><input id="mat_khau" type="password" name="mat_khau" required></div><button class="nut nut_chinh" type="submit">Đăng nhập</button></form></section></main></body></html>
