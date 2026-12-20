<?php
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/includes/functions.php';

if (!daDangNhap()) {
    header('Location: dang-nhap.php');
    exit;
}

$userId = (int)$_SESSION['nguoi_dung']['id'];
$thongBao = '';
$loi = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hoTen = trim($_POST['ho_ten'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sdt = trim($_POST['so_dien_thoai'] ?? '');
    $diaChi = trim($_POST['dia_chi'] ?? '');

    if ($hoTen === '') {
        $loi = 'Họ tên không được để trống.';
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE nguoi_dung SET ho_ten = ?, email = ?, so_dien_thoai = ?, dia_chi = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'ssssi', $hoTen, $email, $sdt, $diaChi, $userId);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['nguoi_dung']['ho_ten'] = $hoTen;
            $_SESSION['nguoi_dung']['email'] = $email;
            $_SESSION['nguoi_dung']['so_dien_thoai'] = $sdt;
            $_SESSION['nguoi_dung']['dia_chi'] = $diaChi;
            $thongBao = 'Đã cập nhật thông tin tài khoản.';
        } else {
            $loi = 'Không thể cập nhật thông tin.';
        }
    }
}

$stmtDh = mysqli_prepare($conn, "SELECT * FROM don_hang WHERE nguoi_dung_id = ? ORDER BY id DESC");
mysqli_stmt_bind_param($stmtDh, 'i', $userId);
mysqli_stmt_execute($stmtDh);
$resDh = mysqli_stmt_get_result($stmtDh);

$tieuDeTrang = 'Tài khoản của tôi';
include __DIR__ . '/includes/header.php';
$user = $_SESSION['nguoi_dung'];
?>

<div class="duong-dan">
    <a href="index.php">Trang chủ</a> / <b>Tài khoản</b>
</div>

<div class="khung-trang-con">
    <div class="hop-trang">
        <h1 style="font-size: 22px; margin-bottom: 18px;">Thông tin tài khoản</h1>

        <?php if ($thongBao !== ''): ?>
            <div class="thong-bao thong-bao-thanh-cong"><?php echo e($thongBao); ?></div>
        <?php endif; ?>
        <?php if ($loi !== ''): ?>
            <div class="thong-bao thong-bao-loi"><?php echo e($loi); ?></div>
        <?php endif; ?>

        <div class="luoi-2-cot">
            <div>
                <h3 style="margin-bottom: 12px;">Cập nhật hồ sơ</h3>
                <form action="tai-khoan.php" method="POST">
                    <div class="nhom-input">
                        <label>Tên đăng nhập</label>
                        <input type="text" value="<?php echo e($user['ten_dang_nhap']); ?>" disabled>
                    </div>
                    <div class="nhom-input">
                        <label>Họ và tên *</label>
                        <input type="text" name="ho_ten" required value="<?php echo e($user['ho_ten']); ?>">
                    </div>
                    <div class="nhom-input">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo e($user['email']); ?>">
                    </div>
                    <div class="nhom-input">
                        <label>Số điện thoại</label>
                        <input type="text" name="so_dien_thoai" value="<?php echo e($user['so_dien_thoai']); ?>">
                    </div>
                    <div class="nhom-input">
                        <label>Địa chỉ</label>
                        <textarea name="dia_chi" rows="2"><?php echo e($user['dia_chi']); ?></textarea>
                    </div>
                    <button type="submit" class="nut-chinh">Lưu thay đổi</button>
                </form>
            </div>

            <div>
                <h3 style="margin-bottom: 12px;">Lịch sử đơn hàng</h3>
                <?php if (mysqli_num_rows($resDh) === 0): ?>
                    <p style="color: #777;">Bạn chưa có đơn hàng nào.</p>
                <?php else: ?>
                    <table class="bang-du-lieu">
                        <thead>
                            <tr>
                                <th>Mã đơn</th>
                                <th>Ngày đặt</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($dh = mysqli_fetch_assoc($resDh)): ?>
                                <tr>
                                    <td><b>#<?php echo (int)$dh['id']; ?></b></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($dh['ngay_dat'])); ?></td>
                                    <td><b style="color: #e2231a;"><?php echo formatTien($dh['tong_tien']); ?></b></td>
                                    <td><?php echo e(trangThaiDonHangText($dh['trang_thai'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
