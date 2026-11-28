<?php
require 'chung.php'; $nhan_vien = can_dang_nhap(['quan_tri','le_tan']);
$danh_sach = $conn->query('SELECT * FROM hoa_don ORDER BY id DESC')->fetchAll();
$tieu_de = 'Phiếu thanh toán'; require 'dau_trang.php';
?>
<section class="hop_noi_dung"><h1>Phiếu thanh toán</h1><a class="nut nut_chinh" href="lap_hoa_don.php">+ Lập phiếu</a><table class="bang"><thead><tr><th>Mã phiếu</th><th>Người thanh toán</th><th>Ngày lập</th><th>Tổng tiền</th><th>Trạng thái</th><th>Thao tác</th></tr></thead><tbody>
<?php foreach ($danh_sach as $dong): ?><tr><td><?= (int)$dong['id'] ?></td><td><?= hien_thi($dong['nguoi_thanh_toan']) ?></td><td><?= hien_thi($dong['ngay_lap']) ?></td><td><?= tien($dong['tong_tien']) ?></td><td><?= $dong['trang_thai'] === 'da_thanh_toan' ? 'Đã thanh toán' : 'Chưa thanh toán' ?></td><td><a href="chi_tiet_hoa_don.php?id=<?= (int)$dong['id'] ?>">Chi tiết</a></td></tr><?php endforeach; ?>
<?php if (!$danh_sach): ?><tr><td colspan="6">Chưa có phiếu.</td></tr><?php endif; ?></tbody></table></section><?php require 'cuoi_trang.php'; ?>
