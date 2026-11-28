<?php
require "chung.php";
$nhan_vien = can_dang_nhap(["quan_tri"]);
$tieu_de = "Danh sách nhân viên";
$danh_sach = $conn->query("SELECT id,ho_ten,ten_dang_nhap,vai_tro,trang_thai FROM nhan_vien ORDER BY id DESC")->fetchAll();
require "dau_trang.php";
?>
<section class="hop_noi_dung"><p><a class="nut nut_chinh" href="them_nhan_vien.php">Thêm nhân viên</a></p><table class="bang"><tr><th>ID</th><th>Họ tên</th><th>Tên đăng nhập</th><th>Vai trò</th><th>Trạng thái</th><th>Thao tác</th></tr>
<?php foreach ($danh_sach as $nguoi): ?><tr><td><?= (int)$nguoi['id'] ?></td><td><?= hien_thi($nguoi['ho_ten']) ?></td><td><?= hien_thi($nguoi['ten_dang_nhap']) ?></td><td><?= hien_thi($nguoi['vai_tro']) ?></td><td><?= hien_thi($nguoi['trang_thai']) ?></td><td><a href="sua_nhan_vien.php?id=<?= (int)$nguoi['id'] ?>">Sửa / khóa</a></td></tr><?php endforeach; ?></table></section>
<?php require "cuoi_trang.php"; ?>
