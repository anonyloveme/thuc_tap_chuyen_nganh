<?php

require "chung.php";
$nhan_vien = can_dang_nhap(["quan_tri", "le_tan"]);
$tieu_de = "Sửa người tiêm";

// Lấy mã từ đường dẫn khi mở form, hoặc từ form khi bấm Lưu.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
} else {
    $id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);
}

if ($id === false || $id <= 0) {
    die("Mã người tiêm không hợp lệ.");
}

$cau_lenh = $conn->prepare("SELECT * FROM nguoi_tiem WHERE id = :id");
$cau_lenh->execute([":id" => $id]);
$nguoi_tiem = $cau_lenh->fetch(PDO::FETCH_ASSOC);

if (!$nguoi_tiem) {
    die("Không tìm thấy người tiêm.");
}

// Lấy dữ liệu cũ để hiển thị trên form.
$ho_ten = $nguoi_tiem["ho_ten"] ?? "";
$ngay_sinh = $nguoi_tiem["ngay_sinh"] ?? "";
$gioi_tinh = $nguoi_tiem["gioi_tinh"] ?? "";
$so_dien_thoai = $nguoi_tiem["so_dien_thoai"] ?? "";
$cccd = $nguoi_tiem["cccd"] ?? "";
$dia_chi = $nguoi_tiem["dia_chi"] ?? "";
$tien_su_di_ung = $nguoi_tiem["tien_su_di_ung"] ?? "";
$ten_nguoi_dai_dien = $nguoi_tiem["ten_nguoi_dai_dien"] ?? "";
$sdt_nguoi_dai_dien = $nguoi_tiem["sdt_nguoi_dai_dien"] ?? "";
$quan_he_nguoi_dai_dien = $nguoi_tiem["quan_he_nguoi_dai_dien"] ?? "";

// Mảng chứa các thông báo lỗi.
$danh_sach_loi = [];

// Chỉ xử lý khi biểu mẫu được gửi bằng POST.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    kiem_tra_csrf();

    // Lấy dữ liệu từ biểu mẫu.
    $ho_ten = trim($_POST["ho_ten"] ?? "");
    $ngay_sinh = trim($_POST["ngay_sinh"] ?? "");
    $gioi_tinh = trim($_POST["gioi_tinh"] ?? "");
    $so_dien_thoai = trim($_POST["so_dien_thoai"] ?? "");
    $cccd = trim($_POST["cccd"] ?? "");
    $dia_chi = trim($_POST["dia_chi"] ?? "");
    $tien_su_di_ung = trim($_POST["tien_su_di_ung"] ?? "");
    $ten_nguoi_dai_dien = trim($_POST["ten_nguoi_dai_dien"] ?? "");
    $sdt_nguoi_dai_dien = trim($_POST["sdt_nguoi_dai_dien"] ?? "");
    $quan_he_nguoi_dai_dien = trim($_POST["quan_he_nguoi_dai_dien"] ?? "");

    // Kiểm tra họ tên.
    if ($ho_ten === "") {
        $danh_sach_loi[] = "Vui lòng nhập họ tên.";
    } elseif (mb_strlen($ho_ten) > 100) {
        $danh_sach_loi[] = "Họ tên không được vượt quá 100 ký tự.";
    }

    // Kiểm tra ngày sinh.
    if ($ngay_sinh === "") {
        $danh_sach_loi[] = "Vui lòng nhập ngày sinh.";
    } else {
        $ngay_da_tao = DateTime::createFromFormat("!Y-m-d", $ngay_sinh);

        if (
            $ngay_da_tao === false ||
            $ngay_da_tao->format("Y-m-d") !== $ngay_sinh ||
            $ngay_sinh > date("Y-m-d")
        ) {
            $danh_sach_loi[] = "Ngày sinh không hợp lệ hoặc ở tương lai.";
        }
    }

    // Kiểm tra giới tính.
    if (
        $gioi_tinh !== "Nam" &&
        $gioi_tinh !== "Nữ" &&
        $gioi_tinh !== "Khác"
    ) {
        $danh_sach_loi[] = "Vui lòng chọn giới tính.";
    }

    // Kiểm tra số điện thoại.
    if (mb_strlen($so_dien_thoai) > 30) {
        $danh_sach_loi[] = "Số điện thoại không được vượt quá 30 ký tự.";
    }

    // Kiểm tra các trường không bắt buộc.
    if (mb_strlen($cccd) > 30) {
        $danh_sach_loi[] = "CCCD không được vượt quá 30 ký tự.";
    }

    if (mb_strlen($dia_chi) > 255) {
        $danh_sach_loi[] = "Địa chỉ không được vượt quá 255 ký tự.";
    }

    if (mb_strlen($tien_su_di_ung) > 10000) {
        $danh_sach_loi[] = "Tiền sử dị ứng không được vượt quá 10000 ký tự.";
    }

    if (mb_strlen($ten_nguoi_dai_dien) > 100) {
        $danh_sach_loi[] = "Tên người đại diện không được vượt quá 100 ký tự.";
    }
    if (mb_strlen($sdt_nguoi_dai_dien) > 30) {
        $danh_sach_loi[] = "Số điện thoại người đại diện không được vượt quá 30 ký tự.";
    }
    if (mb_strlen($quan_he_nguoi_dai_dien) > 50) {
        $danh_sach_loi[] = "Quan hệ với người tiêm không được vượt quá 50 ký tự.";
    }

    // Nếu không có lỗi thì cập nhật hồ sơ.
    if (count($danh_sach_loi) === 0) {

        $cau_lenh = $conn->prepare(
            "UPDATE nguoi_tiem SET
                ho_ten = :ho_ten, ngay_sinh = :ngay_sinh, gioi_tinh = :gioi_tinh,
                so_dien_thoai = :so_dien_thoai, cccd = :cccd, dia_chi = :dia_chi,
                tien_su_di_ung = :tien_su_di_ung, ten_nguoi_dai_dien = :ten_nguoi_dai_dien,
                sdt_nguoi_dai_dien = :sdt_nguoi_dai_dien, quan_he_nguoi_dai_dien = :quan_he_nguoi_dai_dien
             WHERE id = :id"
        );

        $cau_lenh->execute([
            ":ho_ten" => $ho_ten,
            ":ngay_sinh" => $ngay_sinh,
            ":gioi_tinh" => $gioi_tinh,
            ":so_dien_thoai" => $so_dien_thoai,
            ":cccd" => $cccd,
            ":dia_chi" => $dia_chi,
            ":tien_su_di_ung" => $tien_su_di_ung,
            ":ten_nguoi_dai_dien" => $ten_nguoi_dai_dien,
            ":sdt_nguoi_dai_dien" => $sdt_nguoi_dai_dien,
            ":quan_he_nguoi_dai_dien" => $quan_he_nguoi_dai_dien,
            ":id" => $id
        ]);

        header("Location: danh_sach.php");
        exit;
    }
}

require "dau_trang.php";
?>
<section class="hop_noi_dung">

            <h1>Sửa người tiêm</h1>

            <p class="chu_mo">Các trường có dấu * là bắt buộc</p>

            <?php if (count($danh_sach_loi) > 0): ?>
                <div class="hop_loi">
                    <p>Chưa thể lưu hồ sơ:</p>

                    <ul>
                        <?php foreach ($danh_sach_loi as $loi): ?>
                            <li><?= hien_thi($loi) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="sua_nguoi_tiem.php" novalidate>
                <input type="hidden" name="csrf" value="<?= hien_thi(ma_csrf()) ?>">
                <input type="hidden" name="id" value="<?= (int) $id ?>">

                <div class="o_nhap">
                    <label for="ho_ten">Họ tên *</label>

                    <input type="text" id="ho_ten" name="ho_ten" maxlength="100" value="<?= htmlspecialchars($ho_ten, ENT_QUOTES, "UTF-8") ?>">
                </div>

                <div class="o_nhap">
                    <label for="ngay_sinh">Ngày sinh *</label>

                    <input type="date" id="ngay_sinh" name="ngay_sinh" value="<?= htmlspecialchars($ngay_sinh, ENT_QUOTES, "UTF-8") ?>">
                </div>

                <div class="o_nhap">
                    <label for="gioi_tinh">Giới tính *</label>

                    <select id="gioi_tinh" name="gioi_tinh">
                        <option value="">-- Chọn giới tính --</option>

                        <option value="Nam" <?php if ($gioi_tinh === "Nam")
                            echo "selected"; ?> >Nam</option>

                        <option value="Nữ" <?php if ($gioi_tinh === "Nữ")
                            echo "selected"; ?> >Nữ</option>

                        <option value="Khác" <?php if ($gioi_tinh === "Khác")
                            echo "selected"; ?> >Khác</option>
                    </select>
                </div>

                <div class="o_nhap">
                    <label for="so_dien_thoai">Số điện thoại</label>

                    <input 
                    type="text" 
                    id="so_dien_thoai" 
                    name="so_dien_thoai" 
                    maxlength="30"
                    value="<?= htmlspecialchars($so_dien_thoai, ENT_QUOTES, "UTF-8") ?>"
                    >
                </div>

                <div class="o_nhap">
                    <label for="cccd">CCCD</label>

                    <input 
                    type="text" 
                    id="cccd" 
                    name="cccd" 
                    maxlength="30" 
                    value="<?= htmlspecialchars($cccd, ENT_QUOTES, "UTF-8") ?>"
                    >
                </div>

                <div class="o_nhap">
                    <label for="dia_chi">Địa chỉ</label>

                    <input 
                    type="text" 
                    id="dia_chi" 
                    name="dia_chi" 
                    maxlength="255" 
                    value="<?= htmlspecialchars($dia_chi, ENT_QUOTES, "UTF-8") ?>"
                    >
                </div>

                <div class="o_nhap">
                    <label for="tien_su_di_ung">Tiền sử dị ứng</label>

                    <textarea 
                    id="tien_su_di_ung" 
                    name="tien_su_di_ung" 
                    rows="4"
                    maxlength="10000"
                    ><?= htmlspecialchars($tien_su_di_ung, ENT_QUOTES, "UTF-8") ?></textarea>
                </div>

                <div class="o_nhap">
                    <label for="ten_nguoi_dai_dien">Tên người đại diện</label>
                    <input type="text" id="ten_nguoi_dai_dien" name="ten_nguoi_dai_dien" maxlength="100" value="<?= htmlspecialchars($ten_nguoi_dai_dien, ENT_QUOTES, "UTF-8") ?>">
                </div>
                <div class="o_nhap">
                    <label for="sdt_nguoi_dai_dien">Số điện thoại người đại diện</label>
                    <input type="text" id="sdt_nguoi_dai_dien" name="sdt_nguoi_dai_dien" maxlength="30" value="<?= htmlspecialchars($sdt_nguoi_dai_dien, ENT_QUOTES, "UTF-8") ?>">
                </div>
                <div class="o_nhap">
                    <label for="quan_he_nguoi_dai_dien">Quan hệ với người tiêm</label>
                    <input type="text" id="quan_he_nguoi_dai_dien" name="quan_he_nguoi_dai_dien" maxlength="50" value="<?= htmlspecialchars($quan_he_nguoi_dai_dien, ENT_QUOTES, "UTF-8") ?>">
                </div>

                <div class="nhom_nut">
                    <button class="nut nut_chinh" type="submit">
                        Lưu
                    </button>

                    <a class="nut nut_phu" href="danh_sach.php">
                        Hủy
                    </a>
                </div>

            </form>

        </section>
<?php require "cuoi_trang.php"; ?>
