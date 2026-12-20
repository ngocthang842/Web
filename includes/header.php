<?php
require_once __DIR__ . '/../connect.php';
require_once __DIR__ . '/functions.php';

$trangHienTai = basename($_SERVER['PHP_SELF']);
$tuKhoaTim = isset($_GET['tu_khoa']) ? trim($_GET['tu_khoa']) : '';
$soLuongGio = demGioHang();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($tieuDeTrang) ? e($tieuDeTrang) . ' - Elmich' : 'Sản phẩm giữ nhiệt - Elmich'; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- ===== HEADER ===== -->
    <header>
        <div class="header-tren">
            <a class="logo" href="index.php">
                <img src="assets/logo-elmich.png" alt="Elmich">
            </a>

            <form class="o-tim-kiem" action="index.php" method="GET">
                <input type="text" name="tu_khoa" placeholder="Tìm bình giữ nhiệt, cốc, hộp cơm..." value="<?php echo e($tuKhoaTim); ?>">
                <button type="submit">Tìm kiếm</button>
            </form>

            <div class="header-phai">
                <?php if (daDangNhap()): ?>
                    <a class="lien-ket-header" href="tai-khoan.php">
                        Xin chào, <b><?php echo e($_SESSION['nguoi_dung']['ho_ten']); ?></b>
                    </a>
                    <?php if (laAdmin()): ?>
                        <a class="lien-ket-header nut-admin-nho" href="admin/index.php">Quản trị</a>
                    <?php endif; ?>
                    <a class="lien-ket-header" href="dang-xuat.php">Đăng xuất</a>
                <?php else: ?>
                    <a class="lien-ket-header" href="dang-nhap.php">Đăng nhập</a>
                    <a class="lien-ket-header" href="dang-ky.php">Đăng ký</a>
                <?php endif; ?>
                <a class="lien-ket-header gio-hang-link" href="gio-hang.php">
                    Giỏ hàng (<span id="so-luong-gio-hang"><?php echo $soLuongGio; ?></span>)
                </a>
            </div>
        </div>

        <!-- Thanh menu -->
        <nav class="menu">
            <ul class="danh-sach-muc">
                <li class="muc <?php echo ($trangHienTai === 'index.php' && !isset($_GET['danh_muc'])) ? 'dang-chon' : ''; ?>">
                    <a class="lien-ket-muc" href="index.php">Trang chủ</a>
                </li>
                <li class="muc <?php echo ($trangHienTai === 'index.php' || $trangHienTai === 'chi-tiet-san-pham.php') ? 'dang-chon' : ''; ?>">
                    <a class="lien-ket-muc" href="index.php">Sản phẩm</a>
                </li>
                <li class="muc <?php echo ($trangHienTai === 'gioi-thieu.php') ? 'dang-chon' : ''; ?>">
                    <a class="lien-ket-muc" href="gioi-thieu.php">Giới thiệu</a>
                </li>
                <li class="muc <?php echo ($trangHienTai === 'lien-he.php') ? 'dang-chon' : ''; ?>">
                    <a class="lien-ket-muc" href="lien-he.php">Liên hệ</a>
                </li>
            </ul>
        </nav>
    </header>
