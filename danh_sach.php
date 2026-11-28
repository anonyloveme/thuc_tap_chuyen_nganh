<?php
require "chung.php";
$nhan_vien = can_dang_nhap(["quan_tri", "le_tan"]);
$tieu_de = "Hồ sơ người tiêm";
$tu_khoa = trim($_GET["tu_khoa"] ?? "");
$cau_lenh = $conn->prepare("SELECT * FROM nguoi_tiem WHERE ho_ten LIKE :ten OR so_dien_thoai LIKE :dien_thoai OR cccd LIKE :cccd OR sdt_nguoi_dai_dien LIKE :dai_dien ORDER BY id DESC");
$cau_lenh->execute([":ten"=>"%".$tu_khoa."%", ":dien_thoai"=>"%".$tu_khoa."%", ":cccd"=>"%".$tu_khoa."%", ":dai_dien"=>"%".$tu_khoa."%"]);
$danh_sach = $cau_lenh->fetchAll(PDO::FETCH_ASSOC);
require "dau_trang.php";
?>
<section class="hop_noi_dung"><p class="chu_mo">Mỗi người có một hồ sơ riêng, kể cả trẻ nhỏ.</p><p><a class="nut nut_chinh" href="them_nguoi_tiem.php">+ Thêm người tiêm</a></p>
<form method="get"><label for="tu_khoa">Tìm theo họ tên, số điện thoại, CCCD hoặc số người đại diện</label> <input id="tu_khoa" name="tu_khoa" value="<?= hien_thi($tu_khoa) ?>"> <button class="nut nut_phu">Tìm</button> <a href="danh_sach.php">Xem tất cả</a></form>
<table class="bang"><thead><tr><th>ID</th><th>Họ tên</th><th>Ngày sinh</th><th>Giới tính</th><th>Điện thoại / đại diện</th><th>Thao tác</th></tr></thead><tbody>
<?php if (!$danh_sach): ?><tr><td colspan="6">Không tìm thấy hồ sơ.</td></tr><?php endif; ?>
<?php foreach ($danh_sach as $nguoi_tiem): ?><tr><td><?= (int)$nguoi_tiem["id"] ?></td><td><?= hien_thi($nguoi_tiem["ho_ten"]) ?></td><td><?= hien_thi($nguoi_tiem["ngay_sinh"]) ?></td><td><?= hien_thi($nguoi_tiem["gioi_tinh"]) ?></td><td><?= hien_thi($nguoi_tiem["so_dien_thoai"] ?: ($nguoi_tiem["sdt_nguoi_dai_dien"] ?: "Chưa cung cấp")) ?></td><td><a href="chi_tiet_nguoi_tiem.php?id=<?= (int)$nguoi_tiem["id"] ?>">Chi tiết</a> | <a href="sua_nguoi_tiem.php?id=<?= (int)$nguoi_tiem["id"] ?>">Sửa</a></td></tr><?php endforeach; ?>
</tbody></table></section>
<?php require "cuoi_trang.php"; ?>
