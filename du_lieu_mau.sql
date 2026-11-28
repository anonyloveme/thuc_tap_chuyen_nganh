-- Chỉ import một lần SAU database.sql, vào database tiemchung_nhom_demo mới.
-- Dữ liệu dưới đây hoàn toàn giả; không dùng thông tin người thật.
USE tiemchung_nhom_demo;
INSERT INTO nguoi_tiem (ho_ten,ngay_sinh,gioi_tinh,ten_nguoi_dai_dien,sdt_nguoi_dai_dien,quan_he_nguoi_dai_dien) VALUES
('Nguyen An','1992-03-12','Nam','','',''),
('Nguyen Binh','1994-06-05','Nữ','','',''),
('Nguyen Chi','2025-02-15','Nữ','Nguyen An','0900000000','Cha'),
('Nguyen Dung','2026-08-20','Nam','Nguyen An','0900000000','Cha');
INSERT INTO vac_xin (ten_vac_xin,gia,han_su_dung) VALUES
('Vac xin A - gia lap',500000,DATE_ADD(CURDATE(),INTERVAL 1 YEAR)),
('Vac xin B - gia lap',400000,DATE_ADD(CURDATE(),INTERVAL 1 YEAR)),
('Vac xin het han - gia lap',100000,DATE_SUB(CURDATE(),INTERVAL 1 DAY));
