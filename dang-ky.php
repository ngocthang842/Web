<?php
include 'connect.php';
require_once 'includes/functions.php';

if (daDangNhap()) {
    header('Location: index.php');
    exit;
}

$loi = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenDangNhap = trim($_POST['ten_dang_nhap'] ?? '');
    $matKhau = $_POST['mat_khau'] ?? '';
    $nhapLaiMk = $_POST['nhap_lai_mat_khau'] ?? '';
    $hoTen = trim($_POST['ho_ten'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sdt = trim($_POST['so_dien_thoai'] ?? '');
    $diaChi = trim($_POST['dia_chi'] ?? '');

    if ($tenDangNhap === '' || $matKhau === '' || $hoTen === '') {
        $loi = 'Vui lòng nhập đầy đủ tên đăng nhập, mật khẩu và họ tên.';
    } elseif ($matKhau !== $nhapLaiMk) {
        $loi = 'Mật khẩu nhập lại không khớp.';
    } else {
        $tenEsc = mysqli_real_escape_string($conn, $tenDangNhap);
        $check = mysqli_query($conn, "SELECT id FROM nguoi_dung WHERE ten_dang_nhap = '$tenEsc'");
        if (mysqli_fetch_assoc($check)) {
            $loi = 'Tên đăng nhập này đã tồn tại.';
        } else {
            $matKhauHash = password_hash($matKhau, PASSWORD_DEFAULT);
            $hoTenEsc = mysqli_real_escape_string($conn, $hoTen);
            $emailEsc = mysqli_real_escape_string($conn, $email);
            $sdtEsc = mysqli_real_escape_string($conn, $sdt);
            $diaChiEsc = mysqli_real_escape_string($conn, $diaChi);
            $sql = "INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, ho_ten, email, so_dien_thoai, dia_chi, vai_tro)
                    VALUES ('$tenEsc', '$matKhauHash', '$hoTenEsc', '$emailEsc', '$sdtEsc', '$diaChiEsc', 'khach_hang')";
            if (mysqli_query($conn, $sql)) {
                header('Location: dang-nhap.php?dang_ky=1');
                exit;
            } else {
                $loi = 'Không thể tạo tài khoản, vui lòng thử lại.';
            }
        }
    }
}

$tieuDeTrang = 'Đăng ký tài khoản';
include __DIR__ . '/includes/header.php';
?>

<div class="khung-trang-con">
    <div class="khung-form-nho">
        <h1>Đăng ký tài khoản</h1>

        <?php if ($loi !== ''): ?>
            <div class="thong-bao thong-bao-loi"><?php echo e($loi); ?></div>
        <?php endif; ?>

        <form action="dang-ky.php" method="POST">
            <div class="nhom-input">
                <label>Tên đăng nhập *</label>
                <input type="text" name="ten_dang_nhap" required value="<?php echo e($_POST['ten_dang_nhap'] ?? ''); ?>">
            </div>
            <div class="nhom-input">
                <label>Họ và tên *</label>
                <input type="text" name="ho_ten" required value="<?php echo e($_POST['ho_ten'] ?? ''); ?>">
            </div>
            <div class="nhom-input">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo e($_POST['email'] ?? ''); ?>">
            </div>
            <div class="nhom-input">
                <label>Số điện thoại</label>
                <input type="text" name="so_dien_thoai" value="<?php echo e($_POST['so_dien_thoai'] ?? ''); ?>">
            </div>
            <div class="nhom-input">
                <label>Địa chỉ</label>
                <input type="text" name="dia_chi" value="<?php echo e($_POST['dia_chi'] ?? ''); ?>">
            </div>
            <div class="nhom-input">
                <label>Mật khẩu *</label>
                <input type="password" name="mat_khau" required>
            </div>
            <div class="nhom-input">
                <label>Nhập lại mật khẩu *</label>
                <input type="password" name="nhap_lai_mat_khau" required>
            </div>
            <button type="submit" class="nut-chinh" style="width: 100%;">Đăng ký</button>
        </form>

        <p style="text-align: center; margin-top: 16px; font-size: 13px; color: #666;">
            Đã có tài khoản? <a href="dang-nhap.php" style="color: #e2231a; font-weight: 600;">Đăng nhập</a>
        </p>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
