-- Chỉ sử dụng trong môi trường học tập riêng. Không chạy trên database đang sử dụng.
CREATE DATABASE IF NOT EXISTS tiemchung_nhom_demo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tiemchung_nhom_demo;
CREATE TABLE nhan_vien (
 id INT AUTO_INCREMENT PRIMARY KEY,
 ho_ten VARCHAR(100) NOT NULL,
 ten_dang_nhap VARCHAR(50) NOT NULL UNIQUE,
 mat_khau VARCHAR(255) NOT NULL,
 vai_tro ENUM('quan_tri','le_tan','y_te') NOT NULL,
 trang_thai ENUM('hoat_dong','khoa') NOT NULL DEFAULT 'hoat_dong'
) ENGINE=InnoDB;
CREATE TABLE nguoi_tiem (
 id INT AUTO_INCREMENT PRIMARY KEY,
 ho_ten VARCHAR(100) NOT NULL,
 ngay_sinh DATE NOT NULL,
 gioi_tinh VARCHAR(10) NOT NULL,
 so_dien_thoai VARCHAR(30) DEFAULT NULL,
 cccd VARCHAR(30) DEFAULT NULL,
 dia_chi VARCHAR(255) DEFAULT NULL,
 tien_su_di_ung TEXT DEFAULT NULL,
 ten_nguoi_dai_dien VARCHAR(100) DEFAULT NULL,
 sdt_nguoi_dai_dien VARCHAR(30) DEFAULT NULL,
 quan_he_nguoi_dai_dien VARCHAR(50) DEFAULT NULL
) ENGINE=InnoDB;
CREATE TABLE vac_xin (
 id INT AUTO_INCREMENT PRIMARY KEY,
 ten_vac_xin VARCHAR(100) NOT NULL,
 gia INT UNSIGNED NOT NULL,
 han_su_dung DATE NOT NULL,
 trang_thai ENUM('dang_dung','ngung_dung') NOT NULL DEFAULT 'dang_dung'
) ENGINE=InnoDB;
CREATE TABLE tiep_nhan (
 id INT AUTO_INCREMENT PRIMARY KEY,
 id_nguoi_tiem INT NOT NULL,
 id_vac_xin INT NOT NULL,
 ngay_tiep_nhan DATE NOT NULL,
 ghi_chu VARCHAR(255) DEFAULT NULL,
 FOREIGN KEY (id_nguoi_tiem) REFERENCES nguoi_tiem(id),
 FOREIGN KEY (id_vac_xin) REFERENCES vac_xin(id)
) ENGINE=InnoDB;
CREATE TABLE sang_loc (
 id INT AUTO_INCREMENT PRIMARY KEY,
 id_tiep_nhan INT NOT NULL UNIQUE,
 id_nhan_vien INT NOT NULL,
 ket_qua ENUM('duoc_chi_dinh','hoan','khong_chi_dinh') NOT NULL,
 ghi_chu VARCHAR(255) DEFAULT NULL,
 FOREIGN KEY (id_tiep_nhan) REFERENCES tiep_nhan(id),
 FOREIGN KEY (id_nhan_vien) REFERENCES nhan_vien(id)
) ENGINE=InnoDB;
CREATE TABLE hoa_don (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nguoi_thanh_toan VARCHAR(100) NOT NULL,
 ngay_lap DATETIME NOT NULL,
 tong_tien BIGINT UNSIGNED NOT NULL,
 trang_thai ENUM('chua_thanh_toan','da_thanh_toan') NOT NULL DEFAULT 'chua_thanh_toan',
 id_nhan_vien INT NOT NULL,
 FOREIGN KEY (id_nhan_vien) REFERENCES nhan_vien(id)
) ENGINE=InnoDB;
CREATE TABLE chi_tiet_hoa_don (
 id INT AUTO_INCREMENT PRIMARY KEY,
 id_hoa_don INT NOT NULL,
 id_tiep_nhan INT NOT NULL UNIQUE,
 don_gia INT UNSIGNED NOT NULL,
 FOREIGN KEY (id_hoa_don) REFERENCES hoa_don(id),
 FOREIGN KEY (id_tiep_nhan) REFERENCES tiep_nhan(id)
) ENGINE=InnoDB;
CREATE TABLE mui_tiem (
 id INT AUTO_INCREMENT PRIMARY KEY,
 id_tiep_nhan INT NOT NULL UNIQUE,
 ngay_tiem DATE NOT NULL,
 id_nhan_vien INT NOT NULL,
 ghi_chu VARCHAR(255) DEFAULT NULL,
 FOREIGN KEY (id_tiep_nhan) REFERENCES tiep_nhan(id),
 FOREIGN KEY (id_nhan_vien) REFERENCES nhan_vien(id)
) ENGINE=InnoDB;
