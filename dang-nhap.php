<?php
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/includes/functions.php';

if (daDangNhap()) {
    header('Location: index.php');
    exit;
}

$loi = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenDangNhap = trim($_POST['ten_dang_nhap'] ?? '');
    $matKhau = $_POST['mat_khau'] ?? '';

    if ($tenDangNhap === '' || $matKhau === '') {
        $loi = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM nguoi_dung WHERE ten_dang_nhap = ?");
        mysqli_stmt_bind_param($stmt, 's', $tenDangNhap);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($user && (password_verify($matKhau, $user['mat_khau']) || $matKhau === $user['mat_khau'])) {
            $_SESSION['nguoi_dung'] = [
                'id' => (int)$user['id'],
                'ten_dang_nhap' => $user['ten_dang_nhap'],
                'ho_ten' => $user['ho_ten'],
                'email' => $user['email'],
                'so_dien_thoai' => $user['so_dien_thoai'],
                'dia_chi' => $user['dia_chi'],
                'vai_tro' => $user['vai_tro']
            ];
            if ($user['vai_tro'] === 'admin') {
                header('Location: admin/index.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $loi = 'Tên đăng nhập hoặc mật khẩu không chính xác.';
        }
    }
}

$tieuDeTrang = 'Đăng nhập';
include __DIR__ . '/includes/header.php';
?>

<div class="khung-trang-con">
    <div class="khung-form-nho">
        <h1>Đăng nhập</h1>

        <?php if (isset($_GET['dang_ky']) && $_GET['dang_ky'] === '1'): ?>
            <div class="thong-bao thong-bao-thanh-cong">Đăng ký thành công! Vui lòng đăng nhập.</div>
        <?php endif; ?>

        <?php if ($loi !== ''): ?>
            <div class="thong-bao thong-bao-loi"><?php echo e($loi); ?></div>
        <?php endif; ?>

        <form action="dang-nhap.php" method="POST">
            <div class="nhom-input">
                <label>Tên đăng nhập</label>
                <input type="text" name="ten_dang_nhap" required value="<?php echo e($_POST['ten_dang_nhap'] ?? ''); ?>">
            </div>
            <div class="nhom-input">
                <label>Mật khẩu</label>
                <input type="password" name="mat_khau" required>
            </div>
            <button type="submit" class="nut-chinh" style="width: 100%;">Đăng nhập</button>
        </form>

        <p style="text-align: center; margin-top: 16px; font-size: 13px; color: #666;">
            Chưa có tài khoản? <a href="dang-ky.php" style="color: #e2231a; font-weight: 600;">Đăng ký ngay</a>
        </p>
        <p style="text-align: center; margin-top: 8px; font-size: 12px; color: #888;">
            Tài khoản mẫu: <b>admin / 123456</b> hoặc <b>khachhang / 123456</b>
        </p>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
