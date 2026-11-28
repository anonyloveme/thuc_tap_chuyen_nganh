<?php
// Các hàm nhỏ dùng chung cho 5 phần. Không mở trực tiếp file này.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require __DIR__ . "/ket_noi.php";

function hien_thi($gia_tri) {
    return htmlspecialchars((string) ($gia_tri ?? ""), ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}
function ma_hop_le($gia_tri) {
    return filter_var($gia_tri, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
}
function ngay_hop_le($ngay) {
    $doi_tuong = DateTime::createFromFormat("!Y-m-d", $ngay);
    return $doi_tuong !== false && $doi_tuong->format("Y-m-d") === $ngay;
}
function bao_loi($thong_bao, $ma = 400) {
    http_response_code($ma);
    echo '<p>' . hien_thi($thong_bao) . '</p><p><a href="tong_quan.php">Về trang tổng quan</a></p>';
    exit;
}
function can_dang_nhap($cac_vai_tro) {
    global $conn;
    if (empty($_SESSION["nhan_vien_id"])) {
        header("Location: dang_nhap.php");
        exit;
    }
    // Kiểm tra lại trạng thái và vai trò trong CSDL, không chỉ tin session cũ.
    $cau_lenh = $conn->prepare("SELECT id, ho_ten, vai_tro, trang_thai FROM nhan_vien WHERE id = :id");
    $cau_lenh->execute([":id" => $_SESSION["nhan_vien_id"]]);
    $nhan_vien = $cau_lenh->fetch();
    if (!$nhan_vien || $nhan_vien["trang_thai"] !== "hoat_dong") {
        session_unset();
        session_destroy();
        header("Location: dang_nhap.php");
        exit;
    }
    if (!in_array($nhan_vien["vai_tro"], $cac_vai_tro, true)) {
        bao_loi("Bạn không có quyền sử dụng chức năng này.", 403);
    }
    return $nhan_vien;
}
function ma_csrf() {
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}
function kiem_tra_csrf() {
    $ma = $_POST["csrf"] ?? "";
    if (!is_string($ma) || empty($_SESSION["csrf"]) || !hash_equals($_SESSION["csrf"], $ma)) {
        bao_loi("Yêu cầu không hợp lệ. Hãy tải lại trang và thử lại.", 403);
    }
}
function tien($so) {
    return number_format((int) $so, 0, ',', '.') . ' đ';
}
