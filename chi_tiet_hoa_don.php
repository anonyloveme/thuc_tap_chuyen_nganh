<?php
require 'chung.php'; $nhan_vien = can_dang_nhap(['quan_tri','le_tan']);
$id = ma_hop_le($_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['id'] ?? '') : ($_GET['id'] ?? ''));
if (!$id) { bao_loi('Mã phiếu không hợp lệ.'); }
$loi = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    kiem_tra_csrf();
    try {
        $conn->beginTransaction();
        $cau_lenh = $conn->prepare('SELECT * FROM hoa_don WHERE id=? FOR UPDATE'); $cau_lenh->execute([$id]); $hoa_don = $cau_lenh->fetch();
        if (!$hoa_don || $hoa_don['trang_thai'] !== 'chua_thanh_toan') { throw new Exception(); }
        $cau_lenh = $conn->prepare("SELECT v.id FROM chi_tiet_hoa_don c JOIN tiep_nhan t ON t.id=c.id_tiep_nhan JOIN vac_xin v ON v.id=t.id_vac_xin WHERE c.id_hoa_don=? AND (v.trang_thai <> 'dang_dung' OR v.han_su_dung < CURDATE()) FOR UPDATE");
        $cau_lenh->execute([$id]); if ($cau_lenh->fetch()) { throw new Exception(); }
        $cau_lenh = $conn->prepare("UPDATE hoa_don SET trang_thai='da_thanh_toan' WHERE id=?"); $cau_lenh->execute([$id]);
        $conn->commit(); header('Location: chi_tiet_hoa_don.php?id='.$id); exit;
    } catch (Throwable $e) { if ($conn->inTransaction()) $conn->rollBack(); $loi='Không thể xác nhận. Kiểm tra trạng thái phiếu và hạn vắc xin.'; }
}
$cau_lenh = $conn->prepare('SELECT * FROM hoa_don WHERE id=?'); $cau_lenh->execute([$id]); $hoa_don=$cau_lenh->fetch(); if (!$hoa_don) bao_loi('Không tìm thấy phiếu.',404);
$cau_lenh=$conn->prepare('SELECT t.id, n.ho_ten, v.ten_vac_xin, c.don_gia FROM chi_tiet_hoa_don c JOIN tiep_nhan t ON t.id=c.id_tiep_nhan JOIN nguoi_tiem n ON n.id=t.id_nguoi_tiem JOIN vac_xin v ON v.id=t.id_vac_xin WHERE c.id_hoa_don=? ORDER BY t.id'); $cau_lenh->execute([$id]); $danh_sach=$cau_lenh->fetchAll();
$tieu_de='Chi tiết phiếu'; require 'dau_trang.php';
?>
<section class="hop_noi_dung"><h1>Chi tiết phiếu #<?= (int)$id ?></h1><p>Người thanh toán: <?= hien_thi($hoa_don['nguoi_thanh_toan']) ?></p><p>Trạng thái: <?= $hoa_don['trang_thai']==='da_thanh_toan'?'Đã thanh toán':'Chưa thanh toán' ?></p>
<table class="bang"><thead><tr><th>Mã lượt</th><th>Người tiêm</th><th>Vắc xin</th><th>Đơn giá lúc lập phiếu</th></tr></thead><tbody><?php foreach ($danh_sach as $dong): ?><tr><td><?= (int)$dong['id'] ?></td><td><?= hien_thi($dong['ho_ten']) ?></td><td><?= hien_thi($dong['ten_vac_xin']) ?></td><td><?= tien($dong['don_gia']) ?></td></tr><?php endforeach; ?></tbody></table><p><strong>Tổng: <?= tien($hoa_don['tong_tien']) ?></strong></p>
<?php if ($loi): ?><p class="hop_loi"><?= hien_thi($loi) ?></p><?php endif; ?>
<?php if ($hoa_don['trang_thai']==='chua_thanh_toan'): ?><form method="post"><input type="hidden" name="csrf" value="<?= hien_thi(ma_csrf()) ?>"><input type="hidden" name="id" value="<?= (int)$id ?>"><button class="nut nut_chinh" type="submit">Xác nhận đã thu tiền</button></form><?php endif; ?><p class="chu_mo">Đã thu tiền không đồng nghĩa đã tiêm. Đây là phiếu học tập, không phải hóa đơn điện tử.</p><a href="danh_sach_hoa_don.php">Quay lại</a></section><?php require 'cuoi_trang.php'; ?>
