<?php
require 'chung.php'; $nhan_vien=can_dang_nhap(['quan_tri','le_tan']); $tieu_de='Danh sách tiếp nhận';
$sql="SELECT t.id,t.ngay_tiep_nhan,n.ho_ten,v.ten_vac_xin,s.ket_qua FROM tiep_nhan t JOIN nguoi_tiem n ON n.id=t.id_nguoi_tiem JOIN vac_xin v ON v.id=t.id_vac_xin LEFT JOIN sang_loc s ON s.id_tiep_nhan=t.id ORDER BY t.id DESC";
$danh_sach=$conn->query($sql)->fetchAll(); require 'dau_trang.php';
?>
<section class="hop_noi_dung"><p><a class="nut nut_chinh" href="them_tiep_nhan.php">Tạo lượt tiếp nhận</a></p><table class="bang"><tr><th>Mã lượt</th><th>Ngày</th><th>Người tiêm</th><th>Vắc xin</th><th>Sàng lọc</th></tr><?php if (!$danh_sach): ?><tr><td colspan="5">Chưa có lượt tiếp nhận.</td></tr><?php endif; ?><?php foreach($danh_sach as $dong): ?><tr><td><?= (int)$dong['id'] ?></td><td><?= hien_thi($dong['ngay_tiep_nhan']) ?></td><td><?= hien_thi($dong['ho_ten']) ?></td><td><?= hien_thi($dong['ten_vac_xin']) ?></td><td><?= hien_thi($dong['ket_qua'] ?: 'cho_sang_loc') ?></td></tr><?php endforeach; ?></table></section>
<?php require 'cuoi_trang.php'; ?>
