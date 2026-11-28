<?php
require 'chung.php'; $nhan_vien=can_dang_nhap(['quan_tri','y_te']); $tieu_de='Sàng lọc trước tiêm';
$id=ma_hop_le($_SERVER['REQUEST_METHOD']==='POST' ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '')); if(!$id) bao_loi('Mã lượt không hợp lệ.');
$sql='SELECT t.id,n.ho_ten,v.ten_vac_xin,s.ket_qua,s.ghi_chu FROM tiep_nhan t JOIN nguoi_tiem n ON n.id=t.id_nguoi_tiem JOIN vac_xin v ON v.id=t.id_vac_xin LEFT JOIN sang_loc s ON s.id_tiep_nhan=t.id WHERE t.id=:id';
$cau_lenh=$conn->prepare($sql); $cau_lenh->execute([':id'=>$id]); $luot=$cau_lenh->fetch(); if(!$luot) bao_loi('Không tìm thấy lượt tiếp nhận.',404);
$ket_qua=$luot['ket_qua'] ?: ''; $ghi_chu=$luot['ghi_chu'] ?: ''; $loi=[];
if($_SERVER['REQUEST_METHOD']==='POST') {
 kiem_tra_csrf(); $ket_qua=$_POST['ket_qua'] ?? ''; $ghi_chu=trim($_POST['ghi_chu'] ?? '');
 if(!in_array($ket_qua,['duoc_chi_dinh','hoan','khong_chi_dinh'],true)) $loi[]='Hãy chọn kết luận.';
 if(mb_strlen($ghi_chu)>255) $loi[]='Ghi chú tối đa 255 ký tự.';
 if(!$loi) { try {
  $conn->beginTransaction(); $tim=$conn->prepare('SELECT id FROM tiep_nhan WHERE id=:id FOR UPDATE'); $tim->execute([':id'=>$id]); if(!$tim->fetch()) throw new RuntimeException('Không tìm thấy lượt.');
  $tim=$conn->prepare('SELECT id FROM chi_tiet_hoa_don WHERE id_tiep_nhan=:id'); $tim->execute([':id'=>$id]); if($tim->fetch()) throw new RuntimeException('Lượt đã có hóa đơn, không thể tự sửa kết quả.');
  $tim=$conn->prepare('SELECT id FROM mui_tiem WHERE id_tiep_nhan=:id'); $tim->execute([':id'=>$id]); if($tim->fetch()) throw new RuntimeException('Lượt đã ghi tiêm, không thể sửa kết quả.');
  $tim=$conn->prepare('SELECT id FROM sang_loc WHERE id_tiep_nhan=:id'); $tim->execute([':id'=>$id]); $cu=$tim->fetch();
  if($cu) { $cau_lenh=$conn->prepare('UPDATE sang_loc SET ket_qua=:ket_qua,ghi_chu=:ghi_chu,id_nhan_vien=:nhan_vien WHERE id_tiep_nhan=:id'); }
  else { $cau_lenh=$conn->prepare('INSERT INTO sang_loc(ket_qua,ghi_chu,id_nhan_vien,id_tiep_nhan) VALUES(:ket_qua,:ghi_chu,:nhan_vien,:id)'); }
  $cau_lenh->execute([':ket_qua'=>$ket_qua,':ghi_chu'=>$ghi_chu,':nhan_vien'=>$nhan_vien['id'],':id'=>$id]); $conn->commit(); header('Location: danh_sach_sang_loc.php'); exit;
 } catch(Throwable $e) { if($conn->inTransaction()) $conn->rollBack(); $loi[]=$e instanceof RuntimeException ? $e->getMessage() : 'Không thể lưu sàng lọc. Hãy thử lại.'; } }
}
require 'dau_trang.php';
?>
<section class="hop_noi_dung"><p>Lượt #<?= (int)$id ?> — <?= hien_thi($luot['ho_ten']) ?> — <?= hien_thi($luot['ten_vac_xin']) ?></p><p class="chu_mo">Nhân viên y tế quyết định kết quả; phần mềm chỉ ghi nhận.</p><?php foreach($loi as $dong): ?><p class="hop_loi"><?= hien_thi($dong) ?></p><?php endforeach; ?><form method="post"><input type="hidden" name="csrf" value="<?= hien_thi(ma_csrf()) ?>"><input type="hidden" name="id" value="<?= (int)$id ?>"><div class="o_nhap"><label>Kết luận *</label><select name="ket_qua"><option value="">-- Chọn kết luận --</option><?php foreach(['duoc_chi_dinh'=>'Được chỉ định','hoan'=>'Hoãn','khong_chi_dinh'=>'Không chỉ định'] as $gt=>$ten): ?><option value="<?= hien_thi($gt) ?>" <?= $ket_qua===$gt?'selected':'' ?>><?= hien_thi($ten) ?></option><?php endforeach; ?></select></div><div class="o_nhap"><label>Ghi chú</label><textarea name="ghi_chu" maxlength="255"><?= hien_thi($ghi_chu) ?></textarea></div><button class="nut nut_chinh">Lưu kết quả</button> <a href="danh_sach_sang_loc.php">Hủy</a></form></section>
<?php require 'cuoi_trang.php'; ?>
