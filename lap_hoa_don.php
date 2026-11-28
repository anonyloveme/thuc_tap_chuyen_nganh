<?php
require 'chung.php';
$nhan_vien = can_dang_nhap(['quan_tri', 'le_tan']);
$loi = '';
$nguoi_thanh_toan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    kiem_tra_csrf();
    $nguoi_thanh_toan = trim($_POST['nguoi_thanh_toan'] ?? '');
    $luot = $_POST['luot'] ?? [];
    if ($nguoi_thanh_toan === '' || mb_strlen($nguoi_thanh_toan) > 100 || !is_array($luot) || count($luot) < 1 || count($luot) > 50) {
        $loi = 'Nhập người thanh toán và chọn từ 1 đến 50 lượt.';
    } else {
        $ids = [];
        foreach ($luot as $gia_tri) {
            $id = ma_hop_le($gia_tri);
            if ($id === false || in_array($id, $ids, true)) { $loi = 'Danh sách lượt không hợp lệ.'; break; }
            $ids[] = $id;
        }
        sort($ids);
        if ($loi === '') {
            try {
                $conn->beginTransaction();
                $gia_theo_luot = [];
                foreach ($ids as $id) {
                    // Khóa lượt trước khi kiểm tra, để hai nhân viên không lập trùng.
                    $khoa = $conn->prepare('SELECT id FROM tiep_nhan WHERE id = ? FOR UPDATE');
                    $khoa->execute([$id]);
                    if (!$khoa->fetch()) { throw new Exception('Lượt không tồn tại.'); }
                    $kiem_tra = $conn->prepare("SELECT v.gia, v.han_su_dung, v.trang_thai, s.ket_qua FROM tiep_nhan t JOIN vac_xin v ON v.id=t.id_vac_xin LEFT JOIN sang_loc s ON s.id_tiep_nhan=t.id WHERE t.id=? FOR UPDATE");
                    $kiem_tra->execute([$id]);
                    $dong = $kiem_tra->fetch();
                    $da_lap = $conn->prepare('SELECT id FROM chi_tiet_hoa_don WHERE id_tiep_nhan=?');
                    $da_lap->execute([$id]);
                    if (!$dong || $dong['ket_qua'] !== 'duoc_chi_dinh' || $dong['trang_thai'] !== 'dang_dung' || $dong['han_su_dung'] < date('Y-m-d') || $da_lap->fetch()) {
                        throw new Exception('Có lượt không còn đủ điều kiện hoặc đã có trong phiếu.');
                    }
                    $gia_theo_luot[$id] = (int) $dong['gia'];
                }
                $tong = array_sum($gia_theo_luot);
                $them = $conn->prepare("INSERT INTO hoa_don(nguoi_thanh_toan, ngay_lap, tong_tien, trang_thai, id_nhan_vien) VALUES (?, NOW(), ?, 'chua_thanh_toan', ?)");
                $them->execute([$nguoi_thanh_toan, $tong, $nhan_vien['id']]);
                $id_hoa_don = $conn->lastInsertId();
                $them_dong = $conn->prepare('INSERT INTO chi_tiet_hoa_don(id_hoa_don,id_tiep_nhan,don_gia) VALUES(?,?,?)');
                foreach ($gia_theo_luot as $id => $gia) { $them_dong->execute([$id_hoa_don, $id, $gia]); }
                $conn->commit();
                header('Location: chi_tiet_hoa_don.php?id=' . $id_hoa_don); exit;
            } catch (Throwable $e) {
                if ($conn->inTransaction()) { $conn->rollBack(); }
                $loi = 'Không lập được phiếu. Kiểm tra lại điều kiện từng lượt rồi thử lại.';
            }
        }
    }
}
$danh_sach = $conn->query("SELECT t.id, n.ho_ten, v.ten_vac_xin, v.gia FROM tiep_nhan t JOIN nguoi_tiem n ON n.id=t.id_nguoi_tiem JOIN vac_xin v ON v.id=t.id_vac_xin JOIN sang_loc s ON s.id_tiep_nhan=t.id LEFT JOIN chi_tiet_hoa_don c ON c.id_tiep_nhan=t.id WHERE s.ket_qua='duoc_chi_dinh' AND v.trang_thai='dang_dung' AND v.han_su_dung >= CURDATE() AND c.id IS NULL ORDER BY t.id DESC")->fetchAll();
$tieu_de = 'Lập phiếu thanh toán'; require 'dau_trang.php';
?>
<section class="hop_noi_dung"><h1>Lập phiếu thanh toán</h1><p class="chu_mo">Chọn các lượt đủ điều kiện. Có thể gộp nhiều người vào một phiếu.</p>
<?php if ($loi): ?><p class="hop_loi"><?= hien_thi($loi) ?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= hien_thi(ma_csrf()) ?>">
<div class="o_nhap"><label for="nguoi_thanh_toan">Người thanh toán *</label><input id="nguoi_thanh_toan" name="nguoi_thanh_toan" maxlength="100" value="<?= hien_thi($nguoi_thanh_toan) ?>" required></div>
<table class="bang"><thead><tr><th>Chọn</th><th>Mã lượt</th><th>Người tiêm</th><th>Vắc xin</th><th>Đơn giá</th></tr></thead><tbody>
<?php foreach ($danh_sach as $dong): ?><tr><td><input type="checkbox" name="luot[]" value="<?= (int)$dong['id'] ?>"></td><td><?= (int)$dong['id'] ?></td><td><?= hien_thi($dong['ho_ten']) ?></td><td><?= hien_thi($dong['ten_vac_xin']) ?></td><td><?= tien($dong['gia']) ?></td></tr><?php endforeach; ?>
<?php if (!$danh_sach): ?><tr><td colspan="5">Không có lượt đủ điều kiện.</td></tr><?php endif; ?></tbody></table><p>Tổng tiền được tính khi tạo phiếu.</p><button class="nut nut_chinh" type="submit">Tạo phiếu</button> <a href="danh_sach_hoa_don.php">Danh sách phiếu</a></form></section>
<?php require 'cuoi_trang.php'; ?>
