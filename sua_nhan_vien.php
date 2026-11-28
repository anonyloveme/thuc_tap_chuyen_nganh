<?php
require "chung.php";
$nhan_vien = can_dang_nhap(["quan_tri"]);
$tieu_de = "Sửa nhân viên";
$id = ma_hop_le($_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['id'] ?? '') : ($_GET['id'] ?? ''));
if (!$id) bao_loi("Mã nhân viên không hợp lệ.");
$cau_lenh = $conn->prepare("SELECT id,ho_ten,ten_dang_nhap,vai_tro,trang_thai FROM nhan_vien WHERE id=:id");
$cau_lenh->execute([":id"=>$id]); $nguoi = $cau_lenh->fetch();
if (!$nguoi) bao_loi("Không tìm thấy nhân viên.",404);
$loi = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    kiem_tra_csrf();
    $nguoi['ho_ten'] = trim($_POST['ho_ten'] ?? '');
    $nguoi['vai_tro'] = $_POST['vai_tro'] ?? '';
    $nguoi['trang_thai'] = $_POST['trang_thai'] ?? '';
    $mat_khau = $_POST['mat_khau'] ?? '';
    if ($nguoi['ho_ten'] === '' || mb_strlen($nguoi['ho_ten']) > 100) $loi[] = 'Họ tên bắt buộc, tối đa 100 ký tự.';
    if (!in_array($nguoi['vai_tro'], ['quan_tri','le_tan','y_te'], true)) $loi[] = 'Vai trò không hợp lệ.';
    if (!in_array($nguoi['trang_thai'], ['hoat_dong','khoa'], true)) $loi[] = 'Trạng thái không hợp lệ.';
    if (!is_string($mat_khau) || ($mat_khau !== '' && (strlen($mat_khau) < 8 || strlen($mat_khau) > 72))) $loi[] = 'Mật khẩu mới cần 8–72 byte hoặc để trống.';
    if ($id === (int)$nhan_vien['id'] && ($nguoi['trang_thai'] !== 'hoat_dong' || $nguoi['vai_tro'] !== 'quan_tri')) $loi[] = 'Không thể tự khóa hoặc tự đổi khỏi vai trò quản trị.';
    if (!$loi) {
        if ($mat_khau === '') {
            $sql = "UPDATE nhan_vien SET ho_ten=:ten,vai_tro=:vai_tro,trang_thai=:trang_thai WHERE id=:id";
            $dulieu = [':ten'=>$nguoi['ho_ten'],':vai_tro'=>$nguoi['vai_tro'],':trang_thai'=>$nguoi['trang_thai'],':id'=>$id];
        } else {
            $sql = "UPDATE nhan_vien SET ho_ten=:ten,vai_tro=:vai_tro,trang_thai=:trang_thai,mat_khau=:mat_khau WHERE id=:id";
            $dulieu = [':ten'=>$nguoi['ho_ten'],':vai_tro'=>$nguoi['vai_tro'],':trang_thai'=>$nguoi['trang_thai'],':id'=>$id,':mat_khau'=>password_hash($mat_khau,PASSWORD_DEFAULT)];
        }
        $conn->prepare($sql)->execute($dulieu); header('Location: danh_sach_nhan_vien.php'); exit;
    }
}
require 'dau_trang.php';
?>
<section class="hop_noi_dung"><?php foreach ($loi as $dong): ?><p class="hop_loi"><?= hien_thi($dong) ?></p><?php endforeach; ?><form method="post"><input type="hidden" name="csrf" value="<?= hien_thi(ma_csrf()) ?>"><input type="hidden" name="id" value="<?= (int)$id ?>">
<p>Tên đăng nhập: <?= hien_thi($nguoi['ten_dang_nhap']) ?></p><div class="o_nhap"><label>Họ tên *</label><input name="ho_ten" value="<?= hien_thi($nguoi['ho_ten']) ?>"></div><div class="o_nhap"><label>Vai trò</label><select name="vai_tro"><?php foreach (['quan_tri','le_tan','y_te'] as $gt): ?><option value="<?= hien_thi($gt) ?>" <?= $nguoi['vai_tro']===$gt?'selected':'' ?>><?= hien_thi($gt) ?></option><?php endforeach; ?></select></div><div class="o_nhap"><label>Trạng thái</label><select name="trang_thai"><?php foreach (['hoat_dong','khoa'] as $gt): ?><option value="<?= hien_thi($gt) ?>" <?= $nguoi['trang_thai']===$gt?'selected':'' ?>><?= hien_thi($gt) ?></option><?php endforeach; ?></select></div><div class="o_nhap"><label>Mật khẩu mới (để trống nếu không đổi)</label><input type="password" name="mat_khau"></div><button class="nut nut_chinh">Lưu</button> <a href="danh_sach_nhan_vien.php">Hủy</a></form></section>
<?php require 'cuoi_trang.php'; ?>
