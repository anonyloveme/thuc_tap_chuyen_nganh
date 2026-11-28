<?php
require 'chung.php'; $nhan_vien=can_dang_nhap(['quan_tri','le_tan']); $tieu_de='Tạo lượt tiếp nhận'; $loi=[];
$nguoi=$conn->query('SELECT id,ho_ten,ngay_sinh FROM nguoi_tiem ORDER BY ho_ten')->fetchAll();
$vac_xin=$conn->query("SELECT id,ten_vac_xin,gia FROM vac_xin WHERE trang_thai='dang_dung' AND han_su_dung >= CURDATE() ORDER BY ten_vac_xin")->fetchAll();
if ($_SERVER['REQUEST_METHOD']==='POST') {
 kiem_tra_csrf(); $id_nguoi=ma_hop_le($_POST['id_nguoi_tiem'] ?? ''); $id_vac=ma_hop_le($_POST['id_vac_xin'] ?? ''); $ghi_chu=trim($_POST['ghi_chu'] ?? '');
 if (!$id_nguoi || !$id_vac) $loi[]='Hãy chọn người tiêm và vắc xin.';
 if (mb_strlen($ghi_chu)>255) $loi[]='Ghi chú tối đa 255 ký tự.';
 if (!$loi) {
  try {
   $conn->beginTransaction();
   $tim=$conn->prepare('SELECT id FROM nguoi_tiem WHERE id=:id'); $tim->execute([':id'=>$id_nguoi]); if (!$tim->fetch()) throw new RuntimeException('Không tìm thấy người tiêm.');
   $tim=$conn->prepare("SELECT id FROM vac_xin WHERE id=:id AND trang_thai='dang_dung' AND han_su_dung>=CURDATE() FOR UPDATE"); $tim->execute([':id'=>$id_vac]); if (!$tim->fetch()) throw new RuntimeException('Vắc xin không còn sử dụng hoặc đã hết hạn.');
   $cau_lenh=$conn->prepare('INSERT INTO tiep_nhan(id_nguoi_tiem,id_vac_xin,ngay_tiep_nhan,ghi_chu) VALUES(:nguoi,:vac,CURDATE(),:ghi_chu)'); $cau_lenh->execute([':nguoi'=>$id_nguoi,':vac'=>$id_vac,':ghi_chu'=>$ghi_chu]);
   $conn->commit(); header('Location: danh_sach_tiep_nhan.php'); exit;
  } catch (Throwable $e) { if ($conn->inTransaction()) $conn->rollBack(); $loi[]=$e instanceof RuntimeException ? $e->getMessage() : 'Không thể tạo lượt. Hãy thử lại.'; }
 }
}
require 'dau_trang.php';
?>
<section class="hop_noi_dung"><?php foreach($loi as $dong): ?><p class="hop_loi"><?= hien_thi($dong) ?></p><?php endforeach; ?><form method="post"><input type="hidden" name="csrf" value="<?= hien_thi(ma_csrf()) ?>"><div class="o_nhap"><label>Người tiêm *</label><select name="id_nguoi_tiem"><option value="">-- Chọn hồ sơ --</option><?php foreach($nguoi as $n): ?><option value="<?= (int)$n['id'] ?>"><?= (int)$n['id'] ?> — <?= hien_thi($n['ho_ten']) ?> — <?= hien_thi($n['ngay_sinh']) ?></option><?php endforeach; ?></select></div><div class="o_nhap"><label>Vắc xin *</label><select name="id_vac_xin"><option value="">-- Chọn vắc xin còn hạn --</option><?php foreach($vac_xin as $v): ?><option value="<?= (int)$v['id'] ?>"><?= hien_thi($v['ten_vac_xin']) ?> — <?= tien($v['gia']) ?></option><?php endforeach; ?></select></div><div class="o_nhap"><label>Ghi chú</label><input name="ghi_chu" maxlength="255"></div><button class="nut nut_chinh">Tạo lượt</button> <a href="danh_sach_tiep_nhan.php">Hủy</a></form></section>
<?php require 'cuoi_trang.php'; ?>
