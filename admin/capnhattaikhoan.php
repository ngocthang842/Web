<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = mysqli_prepare($conn, "SELECT * FROM nguoi_dung WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$nd = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$nd) {
    header('Location: index.php?trang=taikhoan');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hoTen = trim($_POST['ho_ten'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sdt = trim($_POST['so_dien_thoai'] ?? '');
    $vaiTro = $_POST['vai_tro'] === 'admin' ? 'admin' : 'khach_hang';
    $mkMoi = $_POST['mat_khau'] ?? '';

    if ($mkMoi !== '') {
        $mkHash = password_hash($mkMoi, PASSWORD_DEFAULT);
        $stmtUp = mysqli_prepare($conn, "UPDATE nguoi_dung SET ho_ten=?, email=?, so_dien_thoai=?, vai_tro=?, mat_khau=? WHERE id=?");
        mysqli_stmt_bind_param($stmtUp, 'sssssi', $hoTen, $email, $sdt, $vaiTro, $mkHash, $id);
    } else {
        $stmtUp = mysqli_prepare($conn, "UPDATE nguoi_dung SET ho_ten=?, email=?, so_dien_thoai=?, vai_tro=? WHERE id=?");
        mysqli_stmt_bind_param($stmtUp, 'ssssi', $hoTen, $email, $sdt, $vaiTro, $id);
    }

    if (mysqli_stmt_execute($stmtUp)) {
        header('Location: index.php?trang=taikhoan');
        exit;
    }
}
?>
<h1>Cập nhật tài khoản</h1>
<form class="admin-form" action="index.php?trang=capnhattaikhoan&id=<?php echo $id; ?>" method="POST">
    <div class="form-group">
        <label>Tên đăng nhập</label>
        <input type="text" value="<?php echo e($nd['ten_dang_nhap']); ?>" disabled>
    </div>
    <div class="form-group">
        <label>Họ tên *</label>
        <input type="text" name="ho_ten" required value="<?php echo e($nd['ho_ten']); ?>">
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?php echo e($nd['email']); ?>">
    </div>
    <div class="form-group">
        <label>Số điện thoại</label>
        <input type="text" name="so_dien_thoai" value="<?php echo e($nd['so_dien_thoai']); ?>">
    </div>
    <div class="form-group">
        <label>Vai trò</label>
        <select name="vai_tro">
            <option value="khach_hang" <?php echo $nd['vai_tro'] === 'khach_hang' ? 'selected' : ''; ?>>Khách hàng</option>
            <option value="admin" <?php echo $nd['vai_tro'] === 'admin' ? 'selected' : ''; ?>>Quản trị viên</option>
        </select>
    </div>
    <div class="form-group">
        <label>Mật khẩu mới (để trống nếu không đổi)</label>
        <input type="password" name="mat_khau">
    </div>
    <button type="submit" class="btn">Cập nhật</button>
    <a href="index.php?trang=taikhoan" style="margin-left: 10px;">Quay lại</a>
</form>
