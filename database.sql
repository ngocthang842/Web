-- Cơ sở dữ liệu Website Bán Sản Phẩm Giữ Nhiệt Elmich
CREATE DATABASE IF NOT EXISTS `elmich_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `elmich_db`;

-- 1. Bảng danh mục sản phẩm
CREATE TABLE IF NOT EXISTS `danh_muc` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ten_danh_muc` VARCHAR(150) NOT NULL,
    `slug` VARCHAR(150) NOT NULL,
    `hinh_anh` VARCHAR(255) DEFAULT NULL,
    `mo_ta` TEXT DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Bảng sản phẩm
CREATE TABLE IF NOT EXISTS `san_pham` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `danh_muc_id` INT NOT NULL,
    `ten_san_pham` VARCHAR(255) NOT NULL,
    `gia_moi` INT NOT NULL,
    `gia_cu` INT NOT NULL DEFAULT 0,
    `phan_tram_giam` INT NOT NULL DEFAULT 0,
    `mau_sac` VARCHAR(50) NOT NULL,
    `dung_tich` INT NOT NULL COMMENT 'Đơn vị ml',
    `dung_tich_hien_thi` VARCHAR(50) NOT NULL,
    `chat_lieu` VARCHAR(100) DEFAULT 'Inox 304',
    `so_luong_ton` INT NOT NULL DEFAULT 50,
    `hinh_anh` VARCHAR(255) NOT NULL,
    `mo_ta` TEXT DEFAULT NULL,
    `ngay_tao` DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_sanpham_danhmuc` FOREIGN KEY (`danh_muc_id`) REFERENCES `danh_muc`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Bảng người dùng (tương thích cấu trúc bài 13 + mở rộng)
CREATE TABLE IF NOT EXISTS `nguoi_dung` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ten_dang_nhap` VARCHAR(100) NOT NULL UNIQUE,
    `mat_khau` VARCHAR(255) NOT NULL,
    `ho_ten` VARCHAR(150) NOT NULL,
    `email` VARCHAR(150) DEFAULT NULL,
    `so_dien_thoai` VARCHAR(20) DEFAULT NULL,
    `dia_chi` TEXT DEFAULT NULL,
    `vai_tro` ENUM('khach_hang', 'admin') NOT NULL DEFAULT 'khach_hang',
    `ngay_tao` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Bảng đơn hàng
CREATE TABLE IF NOT EXISTS `don_hang` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nguoi_dung_id` INT DEFAULT NULL,
    `ho_ten_nguoi_nhan` VARCHAR(150) NOT NULL,
    `so_dien_thoai` VARCHAR(20) NOT NULL,
    `dia_chi_giao` TEXT NOT NULL,
    `ghi_chu` TEXT DEFAULT NULL,
    `phuong_thuc_thanh_toan` VARCHAR(50) NOT NULL DEFAULT 'COD',
    `tong_tien` INT NOT NULL DEFAULT 0,
    `trang_thai` ENUM('cho_xac_nhan', 'dang_giao', 'hoan_thanh', 'da_huy') NOT NULL DEFAULT 'cho_xac_nhan',
    `ngay_dat` DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_donhang_nguoidung` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Bảng chi tiết đơn hàng
CREATE TABLE IF NOT EXISTS `chi_tiet_don_hang` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `don_hang_id` INT NOT NULL,
    `san_pham_id` INT NOT NULL,
    `so_luong` INT NOT NULL,
    `don_gia` INT NOT NULL,
    CONSTRAINT `fk_ctdh_donhang` FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ctdh_sanpham` FOREIGN KEY (`san_pham_id`) REFERENCES `san_pham`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Bảng liên hệ
CREATE TABLE IF NOT EXISTS `lien_he` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ho_ten` VARCHAR(150) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `so_dien_thoai` VARCHAR(20) DEFAULT NULL,
    `noi_dung` TEXT NOT NULL,
    `ngay_gui` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu: Danh mục
INSERT INTO `danh_muc` (`id`, `ten_danh_muc`, `slug`, `hinh_anh`, `mo_ta`) VALUES
(1, 'Bình giữ nhiệt', 'binh-giu-nhiet', 'assets/binh-2.png', 'Bình giữ nhiệt inox 304 và 316 cao cấp giữ nóng lạnh 12-24h'),
(2, 'Cốc giữ nhiệt', 'coc-giu-nhiet', 'assets/coc.png', 'Cốc giữ nhiệt văn phòng tiện lợi, nắp chống tràn'),
(3, 'Bình giữ nhiệt cho bé', 'binh-giu-nhiet-cho-be', 'assets/binh-5.png', 'Bình giữ nhiệt an toàn cho bé có ống hút silicon'),
(4, 'Hộp cơm giữ nhiệt', 'hop-com-giu-nhiet', 'assets/hop-com.png', 'Hộp cơm giữ nhiệt nhiều tầng tiện lợi mang đi làm, đi học'),
(5, 'Phích nước', 'phich-nuoc', 'assets/binh-3.png', 'Phích nước dung tích lớn cho gia đình và văn phòng');

-- Dữ liệu mẫu: 12 sản phẩm từ giao diện Elmich
INSERT INTO `san_pham` (`id`, `danh_muc_id`, `ten_san_pham`, `gia_moi`, `gia_cu`, `phan_tram_giam`, `mau_sac`, `dung_tich`, `dung_tich_hien_thi`, `chat_lieu`, `so_luong_ton`, `hinh_anh`, `mo_ta`) VALUES
(1, 1, 'Bình giữ nhiệt Elmich 500ml inox 304 nắp bấm', 450000, 1290000, 65, 'Xanh Đậm', 500, '500ml', 'Inox 304', 45, 'assets/500mlbam.png', 'Bình giữ nhiệt Elmich dung tích 500ml làm từ inox 304 cao cấp, an toàn cho sức khỏe, nắp bấm tiện lợi mở bằng một tay, giữ nhiệt lên đến 24 giờ.'),
(2, 1, 'Bình giữ nhiệt Elmich 800ml thể thao nắp khóa', 320000, 1600000, 80, 'Xanh Ngọc', 800, '800ml', 'Inox 304', 60, 'assets/800mlkhoa.png', 'Thiết kế năng động dành cho người chơi thể thao và dã ngoại, nắp khóa an toàn chống rò rỉ tuyệt đối.'),
(3, 5, 'Bình giữ nhiệt Elmich 1 lít nắp quai xách', 380000, 1190000, 68, 'Đỏ', 1000, '1 lít', 'Inox 304', 35, 'assets/1l.png', 'Dung tích lớn 1 lít kèm quai xách chắc chắn, phù hợp mang theo cả ngày dài hoặc cho gia đình.'),
(4, 1, 'Bình giữ nhiệt Elmich 600ml inox 316 màu đen', 620000, 730000, 15, 'Đen', 600, '600ml', 'Inox 316', 28, 'assets/600ml.png', 'Chất liệu lõi inox 316 y tế siêu bền, chống ăn mòn vượt trội, màu đen nhám sang trọng.'),
(5, 3, 'Bình giữ nhiệt cho bé Elmich 400ml có ống hút', 290000, 580000, 50, 'Hồng', 400, '400ml', 'Inox 304', 52, 'assets/400ml.png', 'Thiết kế đáng yêu dành riêng cho bé với ống hút silicon mềm mại, dây đeo tiện lợi khi đi học.'),
(6, 1, 'Bình nước thể thao Elmich 750ml nắp vặn chống rò', 350000, 700000, 50, 'Vàng', 750, '750ml', 'Inox 304', 40, 'assets/750ml.png', 'Bình nước thể thao dung tích 750ml gọn nhẹ, vừa vặn giá để cốc xe hơi và xe đạp.'),
(7, 2, 'Cốc giữ nhiệt Elmich 380ml nắp trượt chống tràn', 210000, 420000, 50, 'Đen', 380, '380ml', 'Inox 304', 75, 'assets/380ml.png', 'Cốc giữ nhiệt văn phòng dung tích 380ml, nắp trượt thông minh giữ trọn hương vị cà phê, trà nóng.'),
(8, 4, 'Hộp cơm giữ nhiệt Elmich 1.2 lít 3 tầng inox', 540000, 900000, 40, 'Xanh Ngọc', 1200, '1.2 lít', 'Inox 304', 30, 'assets/3tang.png', 'Hộp cơm giữ nhiệt 3 ngăn tách biệt giúp bảo quản cơm, canh, thức ăn nóng hổi suốt 8-12 tiếng.'),
(9, 1, 'Bình giữ nhiệt Elmich 350ml mini để bàn', 260000, 520000, 50, 'Hồng', 350, '350ml', 'Inox 304', 65, 'assets/350mlmini.png', 'Kích thước nhỏ gọn 350ml dễ dàng bỏ túi xách, phù hợp cho nhân viên văn phòng và học sinh.'),
(10, 5, 'Bình giữ nhiệt Elmich 1.5 lít gia đình văn phòng', 690000, 1380000, 50, 'Xanh Đậm', 1500, '1.5 lít', 'Inox 304', 20, 'assets/1,5l.png', 'Phích nước giữ nhiệt dung tích cực đại 1.5 lít, giữ nước sôi suốt 24 giờ cho gia đình và văn phòng.'),
(11, 2, 'Cốc giữ nhiệt Elmich 500ml kèm ống hút inox', 240000, 480000, 50, 'Vàng', 500, '500ml', 'Inox 304', 55, 'assets/500mlhut.png', 'Cốc giữ nhiệt 500ml đi kèm ống hút inox tái sử dụng thân thiện môi trường, chống đọng sương bên ngoài.'),
(12, 4, 'Hộp cơm giữ nhiệt Elmich 800ml 2 tầng', 420000, 840000, 50, 'Đỏ', 800, '800ml', 'Inox 304', 38, 'assets/hopcom2tang.png', 'Hộp cơm 2 tầng nhỏ gọn 800ml, gioăng silicon kín khí chống tràn canh hiệu quả.');

-- Dữ liệu mẫu: Tài khoản (mật khẩu mặc định: 123456)
INSERT INTO `nguoi_dung` (`id`, `ten_dang_nhap`, `mat_khau`, `ho_ten`, `email`, `so_dien_thoai`, `dia_chi`, `vai_tro`) VALUES
(1, 'admin', '123456', 'Quản trị viên Elmich', 'admin@elmich.vn', '19006422', 'Tòa nhà Elmich, Hà Nội', 'admin'),
(2, 'khachhang', '123456', 'Nguyễn Văn An', 'an.nguyen@gmail.com', '0912345678', '123 Cầu Giấy, Hà Nội', 'khach_hang');
