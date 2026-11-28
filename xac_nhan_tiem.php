<?php
require 'chung.php'; $nhan_vien=can_dang_nhap(['quan_tri','y_te']);
$id=ma_hop_le($_SERVER['REQUEST_METHOD']==='POST' ? ($_POST['id'] ?? '') : ($_GET['id'] ?? ''));
if (!$id) bao_loi('Mã lượt không hợp lệ.');
$loi=''; $ghi_chu='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    kiem_tra_csrf(); $ghi_chu=trim($_POST['ghi_chu'] ?? '');
    if (($_POST['da_tiem'] ?? '') !== '1' || mb_strlen($ghi_chu)>255) { $loi='Hãy xác nhận đã thực sự tiêm và nhập ghi chú tối đa 255 ký tự.'; }
    else {
        try {
            $conn->beginTransaction();
            $cau_lenh=$conn->prepare('SELECT id FROM tiep_nhan WHERE id=? FOR UPDATE'); $cau_lenh->execute([$id]); if (!$cau_lenh->fetch()) throw new Exception();
            $cau_lenh=$conn->prepare("SELECT s.ket_qua,h.trang_thai AS thanh_toan,v.trang_thai,v.han_su_dung FROM tiep_nhan t JOIN sang_loc s ON s.id_tiep_nhan=t.id JOIN chi_tiet_hoa_don c ON c.id_tiep_nhan=t.id JOIN hoa_don h ON h.id=c.id_hoa_don JOIN vac_xin v ON v.id=t.id_vac_xin WHERE t.id=? FOR UPDATE"); $cau_lenh->execute([$id]); $dong=$cau_lenh->fetch();
            $cau_lenh=$conn->prepare('SELECT id FROM mui_tiem WHERE id_tiep_nhan=?'); $cau_lenh->execute([$id]); $da_tiem=$cau_lenh->fetch();
            if (!$dong || $dong['ket_qua']!=='duoc_chi_dinh' || $dong['thanh_toan']!=='da_thanh_toan' || $dong['trang_thai']!=='dang_dung' || $dong['han_su_dung']<date('Y-m-d') || $da_tiem) throw new Exception();
            $cau_lenh=$conn->prepare('INSERT INTO mui_tiem(id_tiep_nhan,ngay_tiem,id_nhan_vien,ghi_chu) VALUES(?,CURDATE(),?,?)'); $cau_lenh->execute([$id,$nhan_vien['id'],$ghi_chu]);
            $conn->commit(); header('Location: danh_sach_cho_tiem.php'); exit;
        } catch(Throwable $e) { if($conn->inTransaction()) $conn->rollBack(); $loi='Không thể xác nhận: lượt chưa đủ điều kiện, vắc xin hết hạn hoặc đã được xác nhận.'; }
    }
}
$cau_lenh=$conn->prepare('SELECT t.id,n.ho_ten,v.ten_vac_xin FROM tiep_nhan t JOIN nguoi_tiem n ON n.id=t.id_nguoi_tiem JOIN vac_xin v ON v.id=t.id_vac_xin WHERE t.id=?'); $cau_lenh->execute([$id]); $luot=$cau_lenh->fetch(); if(!$luot) bao_loi('Không tìm thấy lượt.',404);
$tieu_de='Xác nhận đã tiêm'; require 'dau_trang.php';
?>
<section class="hop_noi_dung"><h1>Xác nhận đã tiêm</h1><p>Mã lượt: <?= (int)$id ?></p><p>Người tiêm: <?= hien_thi($luot['ho_ten']) ?></p><p>Vắc xin: <?= hien_thi($luot['ten_vac_xin']) ?></p><p>Ngày ghi nhận: <?= hien_thi(date('d/m/Y')) ?></p>
<?php if($loi): ?><p class="hop_loi"><?= hien_thi($loi) ?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= hien_thi(ma_csrf()) ?>"><input type="hidden" name="id" value="<?= (int)$id ?>"><div class="o_nhap"><label for="ghi_chu">Ghi chú</label><input id="ghi_chu" name="ghi_chu" maxlength="255" value="<?= hien_thi($ghi_chu) ?>"></div><p><label><input type="checkbox" name="da_tiem" value="1" required> Tôi xác nhận mũi này đã được tiêm thực tế</label></p><button class="nut nut_chinh">Xác nhận đã tiêm</button> <a href="danh_sach_cho_tiem.php">Quay lại</a></form></section><?php require 'cuoi_trang.php'; ?>
