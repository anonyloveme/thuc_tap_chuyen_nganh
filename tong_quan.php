<?php
require "chung.php";
$nhan_vien = can_dang_nhap(["quan_tri", "le_tan", "y_te"]);
$tieu_de = "Tổng quan";
$so_luot = (int) $conn->query("SELECT COUNT(*) FROM tiep_nhan")->fetchColumn();
$so_mui = (int) $conn->query("SELECT COUNT(*) FROM mui_tiem")->fetchColumn();
$tong_thu = (int) $conn->query("SELECT COALESCE(SUM(tong_tien),0) FROM hoa_don WHERE trang_thai = 'da_thanh_toan'")->fetchColumn();
require "dau_trang.php";
?>
<p class="chu_mo">Thống kê toàn bộ dữ liệu thực hành.</p><div class="tong_quan"><div class="o_thong_ke">Lượt tiếp nhận<h2><?= $so_luot ?></h2></div><div class="o_thong_ke">Mũi đã xác nhận<h2><?= $so_mui ?></h2></div><div class="o_thong_ke">Tổng tiền đã thu<h2><?= tien($tong_thu) ?></h2></div></div>
<?php require "cuoi_trang.php"; ?>
