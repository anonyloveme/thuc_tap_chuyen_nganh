<?php
require "chung.php";
$nhan_vien = can_dang_nhap(["quan_tri", "le_tan"]);
$tieu_de = "Chi tiết hồ sơ";
$id = ma_hop_le($_GET["id"] ?? "");
if (!$id) bao_loi("Mã người tiêm không hợp lệ.");
$cau_lenh = $conn->prepare("SELECT * FROM nguoi_tiem WHERE id = :id");
$cau_lenh->execute([":id"=>$id]); $nguoi_tiem = $cau_lenh->fetch();
if (!$nguoi_tiem) bao_loi("Không tìm thấy người tiêm.",404);
$cau_lenh = $conn->prepare("SELECT m.ngay_tiem,m.ghi_chu,v.ten_vac_xin FROM mui_tiem m JOIN tiep_nhan t ON t.id=m.id_tiep_nhan JOIN vac_xin v ON v.id=t.id_vac_xin WHERE t.id_nguoi_tiem=:id ORDER BY m.ngay_tiem DESC, m.id DESC");
$cau_lenh->execute([":id"=>$id]); $lich_su = $cau_lenh->fetchAll();
require "dau_trang.php";
?>
<section class="hop_noi_dung"><p><a href="danh_sach.php">← Danh sách</a> | <a href="sua_nguoi_tiem.php?id=<?= (int)$id ?>">Sửa hồ sơ</a></p>
<p>ID: <?= (int)$id ?></p><p>Họ tên: <?= hien_thi($nguoi_tiem['ho_ten']) ?></p><p>Ngày sinh: <?= hien_thi($nguoi_tiem['ngay_sinh']) ?></p><p>Giới tính: <?= hien_thi($nguoi_tiem['gioi_tinh']) ?></p><p>Điện thoại: <?= hien_thi($nguoi_tiem['so_dien_thoai']) ?></p><p>CCCD: <?= hien_thi($nguoi_tiem['cccd']) ?></p><p>Địa chỉ: <?= hien_thi($nguoi_tiem['dia_chi']) ?></p><p>Tiền sử dị ứng: <?= hien_thi($nguoi_tiem['tien_su_di_ung']) ?></p><h2>Người đại diện</h2><p>Họ tên: <?= hien_thi($nguoi_tiem['ten_nguoi_dai_dien']) ?></p><p>Số điện thoại: <?= hien_thi($nguoi_tiem['sdt_nguoi_dai_dien']) ?></p><p>Quan hệ: <?= hien_thi($nguoi_tiem['quan_he_nguoi_dai_dien']) ?></p>
<h2>Lịch sử tiêm</h2><table class="bang"><tr><th>Ngày tiêm</th><th>Vắc xin</th><th>Ghi chú</th></tr><?php if (!$lich_su): ?><tr><td colspan="3">Chưa có mũi được xác nhận.</td></tr><?php endif; ?><?php foreach ($lich_su as $mui): ?><tr><td><?= hien_thi($mui['ngay_tiem']) ?></td><td><?= hien_thi($mui['ten_vac_xin']) ?></td><td><?= hien_thi($mui['ghi_chu']) ?></td></tr><?php endforeach; ?></table></section>
<?php require "cuoi_trang.php"; ?>
