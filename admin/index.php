<?php
require_once __DIR__ . '/../connect.php';
require_once __DIR__ . '/../includes/functions.php';

if (!laAdmin()) {
    header('Location: ../dang-nhap.php');
    exit;
}

$trang = $_GET['trang'] ?? 'tongquan';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản trị Elmich</title>
    <style>
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; font-size: 14px; background: #f5f5f3; color: #232323; }
        nav { background-color: #e2231a; padding: 0 20px; }
        nav ul { display: flex; flex-wrap: wrap; gap: 6px; margin: 0; padding: 0; list-style: none; max-width: 1200px; margin: 0 auto; }
        nav li a { display: block; padding: 14px 16px; text-decoration: none; color: #ffffff; font-weight: bold; }
        nav li a:hover, nav li a.active { background-color: #bf1a12; }
        .container { max-width: 1200px; margin: 24px auto; padding: 24px; background: #ffffff; border-radius: 10px; border: 1px solid #e8e8e8; }
        h1 { margin-top: 0; font-size: 22px; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border: 1px solid #e0e0e0; padding: 10px; text-align: left; vertical-align: middle; }
        th { background-color: #f7f7f5; }
        img.thumb { width: 64px; height: 64px; object-fit: contain; }
        a.btn, button.btn { display: inline-block; padding: 8px 14px; background: #e2231a; color: #fff; text-decoration: none; border: 0; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 13px; }
        a.btn:hover, button.btn:hover { background: #bf1a12; }
        a.sua { color: #0958d9; text-decoration: none; font-weight: bold; margin-right: 10px; }
        a.xoa { color: #cf1322; text-decoration: none; font-weight: bold; }
        form.admin-form { max-width: 560px; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 6px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 9px 10px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-family: inherit; }
        .stats { display: flex; gap: 16px; flex-wrap: wrap; margin-top: 16px; }
        .stat-card { flex: 1; min-width: 180px; padding: 18px; background: #f9f9f7; border: 1px solid #ececec; border-radius: 8px; }
        .stat-card .num { font-size: 26px; font-weight: bold; color: #e2231a; margin-top: 6px; }
        .alert { padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; background: #fff2f0; color: #cf1322; border: 1px solid #ffccc7; }
    </style>
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php?trang=tongquan" class="<?php echo $trang === 'tongquan' ? 'active' : ''; ?>">Tổng quan</a></li>
            <li><a href="index.php?trang=sanpham" class="<?php echo strpos($trang, 'sanpham') !== false ? 'active' : ''; ?>">Sản phẩm</a></li>
            <li><a href="index.php?trang=danhmuc" class="<?php echo strpos($trang, 'danhmuc') !== false ? 'active' : ''; ?>">Danh mục</a></li>
            <li><a href="index.php?trang=donhang" class="<?php echo strpos($trang, 'donhang') !== false ? 'active' : ''; ?>">Đơn hàng</a></li>
            <li><a href="index.php?trang=taikhoan" class="<?php echo strpos($trang, 'taikhoan') !== false ? 'active' : ''; ?>">Tài khoản</a></li>
            <li><a href="index.php?trang=lienhe" class="<?php echo $trang === 'lienhe' ? 'active' : ''; ?>">Liên hệ</a></li>
            <li style="margin-left: auto;"><a href="../index.php">Xem trang chủ</a></li>
            <li><a href="../dang-xuat.php">Đăng xuất</a></li>
        </ul>
    </nav>

    <div class="container">
        <?php
        switch ($trang) {
            case 'sanpham':
                include __DIR__ . '/sanpham.php';
                break;
            case 'themmoisanpham':
                include __DIR__ . '/themmoisanpham.php';
                break;
            case 'capnhatsanpham':
                include __DIR__ . '/capnhatsanpham.php';
                break;
            case 'xoasanpham':
                include __DIR__ . '/xoasanpham.php';
                break;
            case 'danhmuc':
                include __DIR__ . '/danhmuc.php';
                break;
            case 'themmoidanhmuc':
                include __DIR__ . '/themmoidanhmuc.php';
                break;
            case 'capnhatdanhmuc':
                include __DIR__ . '/capnhatdanhmuc.php';
                break;
            case 'xoadanhmuc':
                include __DIR__ . '/xoadanhmuc.php';
                break;
            case 'donhang':
                include __DIR__ . '/donhang.php';
                break;
            case 'chitietdonhang':
                include __DIR__ . '/chitietdonhang.php';
                break;
            case 'taikhoan':
                include __DIR__ . '/taikhoan.php';
                break;
            case 'themmoitaikhoan':
                include __DIR__ . '/themmoitaikhoan.php';
                break;
            case 'capnhattaikhoan':
                include __DIR__ . '/capnhattaikhoan.php';
                break;
            case 'xoataikhoan':
                include __DIR__ . '/xoataikhoan.php';
                break;
            case 'lienhe':
                include __DIR__ . '/lienhe.php';
                break;
            default:
                include __DIR__ . '/tongquan.php';
                break;
        }
        ?>
    </div>
</body>
</html>
