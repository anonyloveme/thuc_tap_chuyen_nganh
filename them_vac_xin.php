<?php
require "chung.php";
$nhan_vien = can_dang_nhap(["quan_tri","y_te"]); $tieu_de = "Thêm vắc xin";
$ten = ""; $gia = ""; $han = ""; $loi = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    kiem_tra_csrf(); $ten = trim($_POST['ten_vac_xin'] ?? ''); $gia = trim($_POST['gia'] ?? ''); $han = trim($_POST['han_su_dung'] ?? '');
    if ($ten === '' || mb_strlen($ten) > 100) $loi[] = 'Tên vắc xin bắt buộc, tối đa 100 ký tự.';
    if (filter_var($gia, FILTER_VALIDATE_INT, ['options'=>['min_range'=>0,'max_range'=>1000000000]]) === false) $loi[] = 'Giá phải là số nguyên từ 0 đến 1.000.000.000 đồng.';
    if (!ngay_hop_le($han)) $loi[] = 'Hạn sử dụng không hợp lệ.';
    if (!$loi) { $cau_lenh=$conn->prepare('INSERT INTO vac_xin(ten_vac_xin,gia,han_su_dung) VALUES(:ten,:gia,:han)'); $cau_lenh->execute([':ten'=>$ten,':gia'=>$gia,':han'=>$han]); header('Location: danh_sach_vac_xin.php'); exit; }
}
require 'dau_trang.php';
?>
<section class="hop_noi_dung"><?php foreach ($loi as $dong): ?><p class="hop_loi"><?= hien_thi($dong) ?></p><?php endforeach; ?><form method="post"><input type="hidden" name="csrf" value="<?= hien_thi(ma_csrf()) ?>"><div class="o_nhap"><label>Tên vắc xin *</label><input name="ten_vac_xin" value="<?= hien_thi($ten) ?>" required></div><div class="o_nhap"><label>Giá (đồng) *</label><input type="number" min="0" name="gia" value="<?= hien_thi($gia) ?>" required></div><div class="o_nhap"><label>Hạn sử dụng *</label><input type="date" name="han_su_dung" value="<?= hien_thi($han) ?>" required></div><button class="nut nut_chinh">Lưu</button> <a href="danh_sach_vac_xin.php">Hủy</a></form></section>
<?php require 'cuoi_trang.php'; ?>
