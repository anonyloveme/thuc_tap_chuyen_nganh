<?php
// Tạo duy nhất một quản trị viên cho máy học tập, chỉ chạy trong terminal.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit("Chỉ chạy bằng terminal.\n"); }
require __DIR__ . '/ket_noi.php';
$ten = $argv[1] ?? '';
$mat_khau = $argv[2] ?? '';
if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $ten) || strlen($mat_khau) < 8) {
    exit("Cách dùng: php khoi_tao_demo.php ten_dang_nhap mat_khau_demo (ít nhất 8 ký tự)\n");
}
if ((int) $conn->query("SELECT COUNT(*) FROM nhan_vien")->fetchColumn() > 0) {
    exit("Đã có nhân viên; không tạo lại.\n");
}
$cau_lenh = $conn->prepare("INSERT INTO nhan_vien (ho_ten, ten_dang_nhap, mat_khau, vai_tro, trang_thai) VALUES (:ho_ten, :ten, :mat_khau, 'quan_tri', 'hoat_dong')");
$cau_lenh->execute([':ho_ten'=>'Quản trị mẫu', ':ten'=>$ten, ':mat_khau'=>password_hash($mat_khau, PASSWORD_DEFAULT)]);
echo "Đã tạo tài khoản quản trị cho bản thực hành.\n";
