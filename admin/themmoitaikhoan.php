<?php
$loi = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenDn = trim($_POST['ten_dang_nhap'] ?? '');
    $mk = $_POST['mat_khau'] ?? '';
    $hoTen = trim($_POST['ho_ten'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sdt = trim($_POST['so_dien_thoai'] ?? '');
    $vaiTro = $_POST['vai_tro'] === 'admin' ? 'admin' : 'khach_hang';

    if ($tenDn === '' || $mk === '' || $hoTen === '') {
        $loi = 'Vui lòng nhập đầy đủ tên đăng nhập, mật khẩu và họ tên.';
    } else {
        $mkHash = password_hash($mk, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, ho_ten, email, so_dien_thoai, vai_tro) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'ssssss', $tenDn, $mkHash, $hoTen, $email, $sdt, $vaiTro);
        if (mysqli_stmt_execute($stmt)) {
            header('Location: index.php?trang=taikhoan');
            exit;
        } else {
            $loi = 'Tên đăng nhập đã tồn tại hoặc dữ liệu không hợp lệ.';
        }
    }
}
?>
<h1>Thêm mới tài khoản</h1>
<?php if ($loi !== ''): ?><div class="alert"><?php echo e($loi); ?></div><?php endif; ?>

<form class="admin-form" action="index.php?trang=themmoitaikhoan" method="POST">
    <div class="form-group">
        <label>Tên đăng nhập *</label>
        <input type="text" name="ten_dang_nhap" required>
    </div>
    <div class="form-group">
        <label>Mật khẩu *</label>
        <input type="password" name="mat_khau" required>
    </div>
    <div class="form-group">
        <label>Họ tên *</label>
        <input type="text" name="ho_ten" required>
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email">
    </div>
    <div class="form-group">
        <label>Số điện thoại</label>
        <input type="text" name="so_dien_thoai">
    </div>
    <div class="form-group">
        <label>Vai trò</label>
        <select name="vai_tro">
            <option value="khach_hang">Khách hàng</option>
            <option value="admin">Quản trị viên</option>
        </select>
    </div>
    <button type="submit" class="btn">Lưu tài khoản</button>
    <a href="index.php?trang=taikhoan" style="margin-left: 10px;">Quay lại</a>
</form>
