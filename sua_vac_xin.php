<?php
require "chung.php";
$nhan_vien = can_dang_nhap(["quan_tri","y_te"]); $tieu_de = "Sửa vắc xin";
$id = ma_hop_le($_SERVER['REQUEST_METHOD']==='POST' ? ($_POST['id'] ?? '') : ($_GET['id'] ?? ''));
if (!$id) bao_loi('Mã vắc xin không hợp lệ.');
$cau_lenh = $conn->prepare('SELECT * FROM vac_xin WHERE id=:id'); $cau_lenh->execute([':id'=>$id]); $v = $cau_lenh->fetch(); if (!$v) bao_loi('Không tìm thấy vắc xin.',404);
$loi=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
 kiem_tra_csrf(); $v['ten_vac_xin']=trim($_POST['ten_vac_xin'] ?? ''); $v['gia']=trim($_POST['gia'] ?? ''); $v['han_su_dung']=trim($_POST['han_su_dung'] ?? ''); $v['trang_thai']=$_POST['trang_thai'] ?? '';
 if ($v['ten_vac_xin']==='' || mb_strlen($v['ten_vac_xin'])>100) $loi[]='Tên vắc xin bắt buộc, tối đa 100 ký tự.';
 if (filter_var($v['gia'],FILTER_VALIDATE_INT,['options'=>['min_range'=>0,'max_range'=>1000000000]])===false) $loi[]='Giá không hợp lệ.';
 if (!ngay_hop_le($v['han_su_dung'])) $loi[]='Hạn sử dụng không hợp lệ.';
 if (!in_array($v['trang_thai'],['dang_dung','ngung_dung'],true)) $loi[]='Trạng thái không hợp lệ.';
 if (!$loi) { $cau_lenh=$conn->prepare('UPDATE vac_xin SET ten_vac_xin=:ten,gia=:gia,han_su_dung=:han,trang_thai=:trang_thai WHERE id=:id'); $cau_lenh->execute([':ten'=>$v['ten_vac_xin'],':gia'=>$v['gia'],':han'=>$v['han_su_dung'],':trang_thai'=>$v['trang_thai'],':id'=>$id]); header('Location: danh_sach_vac_xin.php'); exit; }
}
require 'dau_trang.php';
?>
<section class="hop_noi_dung"><?php foreach ($loi as $dong): ?><p class="hop_loi"><?= hien_thi($dong) ?></p><?php endforeach; ?><form method="post"><input type="hidden" name="csrf" value="<?= hien_thi(ma_csrf()) ?>"><input type="hidden" name="id" value="<?= (int)$id ?>"><div class="o_nhap"><label>Tên vắc xin *</label><input name="ten_vac_xin" value="<?= hien_thi($v['ten_vac_xin']) ?>"></div><div class="o_nhap"><label>Giá (đồng) *</label><input type="number" min="0" name="gia" value="<?= hien_thi($v['gia']) ?>"></div><div class="o_nhap"><label>Hạn sử dụng *</label><input type="date" name="han_su_dung" value="<?= hien_thi($v['han_su_dung']) ?>"></div><div class="o_nhap"><label>Trạng thái</label><select name="trang_thai"><option value="dang_dung" <?= $v['trang_thai']==='dang_dung'?'selected':'' ?>>Đang dùng</option><option value="ngung_dung" <?= $v['trang_thai']==='ngung_dung'?'selected':'' ?>>Ngừng dùng</option></select></div><button class="nut nut_chinh">Lưu</button> <a href="danh_sach_vac_xin.php">Hủy</a></form></section>
<?php require 'cuoi_trang.php'; ?>
