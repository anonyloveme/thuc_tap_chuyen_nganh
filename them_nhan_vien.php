<?php
require "chung.php";
$nhan_vien = can_dang_nhap(["quan_tri"]);
$tieu_de = "Thêm nhân viên";
$ho_ten = ""; $ten_dang_nhap = ""; $vai_tro = "le_tan"; $loi = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    kiem_tra_csrf();
    $ho_ten = trim($_POST["ho_ten"] ?? "");
    $ten_dang_nhap = trim($_POST["ten_dang_nhap"] ?? "");
    $mat_khau = $_POST["mat_khau"] ?? "";
    $vai_tro = $_POST["vai_tro"] ?? "";
    if ($ho_ten === "" || mb_strlen($ho_ten) > 100) $loi[] = "Họ tên bắt buộc, tối đa 100 ký tự.";
    if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $ten_dang_nhap)) $loi[] = "Tên đăng nhập gồm 3–50 chữ không dấu, số hoặc dấu _.";
    if (!is_string($mat_khau) || strlen($mat_khau) < 8 || strlen($mat_khau) > 72) $loi[] = "Mật khẩu dài từ 8 đến 72 byte.";
    if (!in_array($vai_tro, ["quan_tri","le_tan","y_te"], true)) $loi[] = "Vai trò không hợp lệ.";
    $tim = $conn->prepare("SELECT id FROM nhan_vien WHERE ten_dang_nhap=:ten");
    $tim->execute([":ten"=>$ten_dang_nhap]);
    if ($tim->fetch()) $loi[] = "Tên đăng nhập đã tồn tại.";
    if (!$loi) {
        try {
            $cau_lenh = $conn->prepare("INSERT INTO nhan_vien (ho_ten,ten_dang_nhap,mat_khau,vai_tro) VALUES (:ho_ten,:ten,:mat_khau,:vai_tro)");
            $cau_lenh->execute([":ho_ten"=>$ho_ten,":ten"=>$ten_dang_nhap,":mat_khau"=>password_hash($mat_khau,PASSWORD_DEFAULT),":vai_tro"=>$vai_tro]);
            header("Location: danh_sach_nhan_vien.php"); exit;
        } catch (PDOException $e) { $loi[] = "Không thể lưu tài khoản; hãy kiểm tra tên đăng nhập."; }
    }
}
require "dau_trang.php";
?>
<section class="hop_noi_dung"><?php foreach ($loi as $dong): ?><p class="hop_loi"><?= hien_thi($dong) ?></p><?php endforeach; ?><form method="post"><input type="hidden" name="csrf" value="<?= hien_thi(ma_csrf()) ?>">
<div class="o_nhap"><label>Họ tên *</label><input name="ho_ten" value="<?= hien_thi($ho_ten) ?>" required></div><div class="o_nhap"><label>Tên đăng nhập *</label><input name="ten_dang_nhap" value="<?= hien_thi($ten_dang_nhap) ?>" required></div><div class="o_nhap"><label>Mật khẩu *</label><input type="password" name="mat_khau" required></div><div class="o_nhap"><label>Vai trò</label><select name="vai_tro"><?php foreach (["quan_tri"=>"Quản trị", "le_tan"=>"Lễ tân / thu ngân", "y_te"=>"Nhân viên y tế"] as $gia_tri=>$nhan): ?><option value="<?= hien_thi($gia_tri) ?>" <?= $vai_tro === $gia_tri ? "selected" : "" ?>><?= hien_thi($nhan) ?></option><?php endforeach; ?></select></div><button class="nut nut_chinh">Lưu</button> <a href="danh_sach_nhan_vien.php">Hủy</a></form></section>
<?php require "cuoi_trang.php"; ?>
