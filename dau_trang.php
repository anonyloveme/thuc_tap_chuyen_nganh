<?php // Các trang đã đăng nhập khai báo $nhan_vien và $tieu_de trước khi gọi file này. ?>
<!doctype html>
<html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= hien_thi($tieu_de) ?></title><link rel="stylesheet" href="giao_dien.css"></head>
<body><div class="bo_cuc"><aside class="thanh_ben"><div class="thuong_hieu">✚ TIÊM CHỦNG</div><p class="chu_mo">HỆ THỐNG NỘI BỘ</p><nav>
<a href="tong_quan.php">Tổng quan</a>
<?php if ($nhan_vien['vai_tro'] === 'quan_tri'): ?><a href="danh_sach_nhan_vien.php">Nhân viên</a><?php endif; ?>
<?php if (in_array($nhan_vien['vai_tro'], ['quan_tri','le_tan'], true)): ?><a href="danh_sach.php">Hồ sơ người tiêm</a><a href="danh_sach_tiep_nhan.php">Tiếp nhận</a><a href="danh_sach_hoa_don.php">Thanh toán</a><?php endif; ?>
<?php if (in_array($nhan_vien['vai_tro'], ['quan_tri','y_te'], true)): ?><a href="danh_sach_sang_loc.php">Sàng lọc</a><a href="danh_sach_vac_xin.php">Vắc xin</a><a href="danh_sach_cho_tiem.php">Xác nhận tiêm</a><?php endif; ?>
</nav></aside><main class="noi_dung"><header class="dau_trang"><span>Trung tâm tiêm chủng / <?= hien_thi($tieu_de) ?></span><span><?= hien_thi($nhan_vien['ho_ten']) ?> | <form method="post" action="dang_xuat.php" style="display:inline"><input type="hidden" name="csrf" value="<?= hien_thi(ma_csrf()) ?>"><button type="submit">Đăng xuất</button></form></span></header><div class="khung_trang"><h1><?= hien_thi($tieu_de) ?></h1>
