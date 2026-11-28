<?php
require "chung.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") { bao_loi("Yêu cầu không hợp lệ.", 405); }
kiem_tra_csrf();
session_unset();
session_destroy();
header("Location: dang_nhap.php"); exit;
