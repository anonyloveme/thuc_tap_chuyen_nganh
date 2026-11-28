<?php
require "chung.php";
$nhan_vien = can_dang_nhap(["quan_tri","y_te"]);
$tieu_de = "Danh mục vắc xin";
$danh_sach = $conn->query("SELECT * FROM vac_xin ORDER BY id DESC")->fetchAll();
require "dau_trang.php";
?>
<section class="hop_noi_dung"><p><a class="nut nut_chinh" href="them_vac_xin.php">Thêm vắc xin</a></p><p class="chu_mo">Mô hình học tập: mỗi loại có một hạn dùng, không quản lý nhiều lô.</p><table class="bang"><tr><th>ID</th><th>Tên</th><th>Giá</th><th>Hạn dùng</th><th>Trạng thái</th><th>Thao tác</th></tr>
<?php foreach ($danh_sach as $v): $con_han = $v['han_su_dung'] >= date('Y-m-d'); ?><tr><td><?= (int)$v['id'] ?></td><td><?= hien_thi($v['ten_vac_xin']) ?></td><td><?= tien($v['gia']) ?></td><td><?= hien_thi($v['han_su_dung']) ?></td><td><?php if ($v['trang_thai'] === 'ngung_dung'): ?>Ngừng dùng<?php elseif (!$con_han): ?><span class="het_han">Hết hạn</span><?php elseif ($v['han_su_dung'] <= date('Y-m-d', strtotime('+30 days'))): ?><span class="canh_bao">Sắp hết hạn</span><?php else: ?>Còn hạn<?php endif; ?></td><td><a href="sua_vac_xin.php?id=<?= (int)$v['id'] ?>">Sửa</a></td></tr><?php endforeach; ?></table></section>
<?php require "cuoi_trang.php"; ?>
