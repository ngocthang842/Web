<?php
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/includes/functions.php';

$thongBao = '';
$loi = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hoTen = trim($_POST['ho_ten'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sdt = trim($_POST['so_dien_thoai'] ?? '');
    $noiDung = trim($_POST['noi_dung'] ?? '');

    if ($hoTen === '' || $email === '' || $noiDung === '') {
        $loi = 'Vui lòng điền đầy đủ họ tên, email và nội dung liên hệ.';
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO lien_he (ho_ten, email, so_dien_thoai, noi_dung) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'ssss', $hoTen, $email, $sdt, $noiDung);
        if (mysqli_stmt_execute($stmt)) {
            $thongBao = 'Cảm ơn bạn đã liên hệ! Chúng tôi đã ghi nhận phản hồi của bạn.';
        } else {
            $loi = 'Không thể gửi liên hệ lúc này, vui lòng thử lại.';
        }
    }
}

$tieuDeTrang = 'Liên hệ';
include __DIR__ . '/includes/header.php';
?>

<div class="duong-dan">
    <a href="index.php">Trang chủ</a> / <b>Liên hệ</b>
</div>

<div class="khung-trang-con">
    <div class="hop-trang">
        <h1 style="font-size: 24px; margin-bottom: 18px;">Liên hệ với Elmich</h1>

        <?php if ($thongBao !== ''): ?>
            <div class="thong-bao thong-bao-thanh-cong"><?php echo e($thongBao); ?></div>
        <?php endif; ?>
        <?php if ($loi !== ''): ?>
            <div class="thong-bao thong-bao-loi"><?php echo e($loi); ?></div>
        <?php endif; ?>

        <div class="luoi-2-cot">
            <div>
                <form action="lien-he.php" method="POST">
                    <div class="nhom-input">
                        <label>Họ và tên *</label>
                        <input type="text" name="ho_ten" required>
                    </div>
                    <div class="nhom-input">
                        <label>Email *</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="nhom-input">
                        <label>Số điện thoại</label>
                        <input type="text" name="so_dien_thoai">
                    </div>
                    <div class="nhom-input">
                        <label>Nội dung *</label>
                        <textarea name="noi_dung" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="nut-chinh">Gửi liên hệ</button>
                </form>
            </div>

            <div style="background: #f9f9f7; padding: 20px; border-radius: 10px;">
                <h3 style="margin-bottom: 12px;">Thông tin showroom</h3>
                <p><b>Địa chỉ:</b> Tòa nhà Elmich, Hà Nội</p>
                <p><b>Hotline:</b> 1900 6422</p>
                <p><b>Email:</b> info@elmich.vn</p>
                <p><b>Giờ làm việc:</b> 8:00 - 21:00 (Thứ 2 - Chủ nhật)</p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
