<?php
include 'connect.php';
require_once 'includes/functions.php';

if (empty($_SESSION['gio_hang']) && !isset($_GET['thanh_cong'])) {
    header('Location: gio-hang.php');
    exit;
}

$loi = '';
$donHangIdMoi = isset($_GET['thanh_cong']) ? (int)$_GET['thanh_cong'] : 0;

// Tính tổng giỏ hàng
$dsGioHang = [];
$tongTien = 0;
if (!empty($_SESSION['gio_hang'])) {
    $ids = array_map('intval', array_keys($_SESSION['gio_hang']));
    $idList = implode(',', $ids);
    $res = mysqli_query($conn, "SELECT * FROM san_pham WHERE id IN ($idList)");
    while ($row = mysqli_fetch_assoc($res)) {
        $sl = (int)$_SESSION['gio_hang'][$row['id']];
        $thanhTien = (int)$row['gia_moi'] * $sl;
        $tongTien += $thanhTien;
        $row['so_luong_mua'] = $sl;
        $row['thanh_tien'] = $thanhTien;
        $dsGioHang[] = $row;
    }
}
$phiVanChuyen = ($tongTien > 0 && $tongTien < 500000) ? 30000 : 0;
$tongThanhToan = $tongTien + $phiVanChuyen;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($dsGioHang)) {
    $hoTen = trim($_POST['ho_ten'] ?? '');
    $sdt = trim($_POST['so_dien_thoai'] ?? '');
    $diaChi = trim($_POST['dia_chi'] ?? '');
    $ghiChu = trim($_POST['ghi_chu'] ?? '');
    $phuongThuc = $_POST['phuong_thuc'] ?? 'COD';

    if ($hoTen === '' || $sdt === '' || $diaChi === '') {
        $loi = 'Vui lòng nhập đầy đủ họ tên, số điện thoại và địa chỉ giao hàng.';
    } else {
        $nguoiDungId = daDangNhap() ? (int)$_SESSION['nguoi_dung']['id'] : 'NULL';
        $hoTenEsc = mysqli_real_escape_string($conn, $hoTen);
        $sdtEsc = mysqli_real_escape_string($conn, $sdt);
        $diaChiEsc = mysqli_real_escape_string($conn, $diaChi);
        $ghiChuEsc = mysqli_real_escape_string($conn, $ghiChu);
        $ptEsc = mysqli_real_escape_string($conn, $phuongThuc);

        $sql = "INSERT INTO don_hang (nguoi_dung_id, ho_ten_nguoi_nhan, so_dien_thoai, dia_chi_giao, ghi_chu, phuong_thuc_thanh_toan, tong_tien)
                VALUES ($nguoiDungId, '$hoTenEsc', '$sdtEsc', '$diaChiEsc', '$ghiChuEsc', '$ptEsc', $tongThanhToan)";

        if (mysqli_query($conn, $sql)) {
            $donHangId = mysqli_insert_id($conn);

            foreach ($dsGioHang as $item) {
                $spId = (int)$item['id'];
                $slMua = (int)$item['so_luong_mua'];
                $donGia = (int)$item['gia_moi'];
                mysqli_query($conn, "INSERT INTO chi_tiet_don_hang (don_hang_id, san_pham_id, so_luong, don_gia) VALUES ($donHangId, $spId, $slMua, $donGia)");
                mysqli_query($conn, "UPDATE san_pham SET so_luong_ton = GREATEST(0, so_luong_ton - $slMua) WHERE id = $spId");
            }

            $_SESSION['gio_hang'] = [];
            header('Location: thanh-toan.php?thanh_cong=' . $donHangId);
            exit;
        } else {
            $loi = 'Có lỗi xảy ra khi tạo đơn hàng. Vui lòng thử lại.';
        }
    }
}

$tieuDeTrang = 'Thanh toán';
include __DIR__ . '/includes/header.php';
$user = $_SESSION['nguoi_dung'] ?? [];
?>

<div class="duong-dan">
    <a href="index.php">Trang chủ</a> / <a href="gio-hang.php">Giỏ hàng</a> / <b>Thanh toán</b>
</div>

<div class="khung-trang-con">
    <div class="hop-trang">
        <?php if ($donHangIdMoi > 0): ?>
            <div class="thong-bao thong-bao-thanh-cong">
                <b>Đặt hàng thành công!</b> Mã đơn hàng của bạn là <b>#<?php echo $donHangIdMoi; ?></b>.
                Chúng tôi sẽ sớm liên hệ xác nhận và giao hàng.
            </div>
            <h3 id="tt">⏳ Đang chờ xác nhận thanh toán...</h3>
            <script>
            async function kiemTraDon() {
                var res = await fetch('check-don.php?id=<?php echo $donHangIdMoi; ?>');
                var trangThai = await res.text();
                if (trangThai == 'hoan_thanh' || trangThai == 'dang_giao') {
                    document.getElementById('tt').innerText = '✅ Bạn đã thanh toán thành công!';
                }
            }
            setInterval(kiemTraDon, 3000);
            </script>
            <a href="index.php" class="nut-chinh">Tiếp tục mua sắm</a>
            <?php if (daDangNhap()): ?>
                <a href="tai-khoan.php" class="nut-phu" style="margin-left: 8px;">Xem lịch sử đơn hàng</a>
            <?php endif; ?>
        <?php else: ?>
            <h1 style="font-size: 22px; margin-bottom: 18px;">Thông tin thanh toán</h1>

            <?php if ($loi !== ''): ?>
                <div class="thong-bao thong-bao-loi"><?php echo e($loi); ?></div>
            <?php endif; ?>

            <div class="luoi-2-cot">
                <div>
                    <form action="thanh-toan.php" method="POST">
                        <div class="nhom-input">
                            <label>Họ và tên người nhận *</label>
                            <input type="text" name="ho_ten" required value="<?php echo e($_POST['ho_ten'] ?? ($user['ho_ten'] ?? '')); ?>">
                        </div>
                        <div class="nhom-input">
                            <label>Số điện thoại *</label>
                            <input type="text" name="so_dien_thoai" required value="<?php echo e($_POST['so_dien_thoai'] ?? ($user['so_dien_thoai'] ?? '')); ?>">
                        </div>
                        <div class="nhom-input">
                            <label>Địa chỉ nhận hàng *</label>
                            <textarea name="dia_chi" rows="3" required><?php echo e($_POST['dia_chi'] ?? ($user['dia_chi'] ?? '')); ?></textarea>
                        </div>
                        <div class="nhom-input">
                            <label>Phương thức thanh toán</label>
                            <select name="phuong_thuc">
                                <option value="COD">Thanh toán khi nhận hàng (COD)</option>
                                <option value="Chuyển khoản">Chuyển khoản ngân hàng</option>
                            </select>
                        </div>
                        <div id="qr" style="display:none; text-align:center; margin-bottom:14px;">
                            <img src="assets/qr-thanh-toan.png" alt="Mã QR thanh toán" style="width:240px; max-width:100%; margin:0 auto; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.12);">
                            <p style="margin-top:8px;">Quét mã để chuyển <b><?php echo formatTien($tongThanhToan); ?></b></p>
                        </div>
                        <script>
                        var chonThanhToan = document.querySelector('select[name="phuong_thuc"]');
                        chonThanhToan.onchange = function() {
                            if (chonThanhToan.value == 'Chuyển khoản') {
                                document.getElementById('qr').style.display = 'block';
                            } else {
                                document.getElementById('qr').style.display = 'none';
                            }
                        };
                        </script>
                        <div class="nhom-input">
                            <label>Ghi chú đơn hàng</label>
                            <textarea name="ghi_chu" rows="2" placeholder="Ví dụ: Giao giờ hành chính..."><?php echo e($_POST['ghi_chu'] ?? ''); ?></textarea>
                        </div>
                        <button type="submit" class="nut-chinh" style="width: 100%;">Xác nhận đặt hàng</button>
                    </form>
                </div>

                <div>
                    <div style="background: #f9f9f7; padding: 18px; border-radius: 10px;">
                        <h3 style="margin-bottom: 12px;">Đơn hàng của bạn</h3>
                        <?php foreach ($dsGioHang as $item): ?>
                            <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #ececec; font-size: 13px;">
                                <span><?php echo e($item['ten_san_pham']); ?> × <b><?php echo (int)$item['so_luong_mua']; ?></b></span>
                                <b><?php echo formatTien($item['thanh_tien']); ?></b>
                            </div>
                        <?php endforeach; ?>
                        <div style="display: flex; justify-content: space-between; margin-top: 12px; font-size: 13px;">
                            <span>Phí vận chuyển:</span>
                            <span><?php echo $phiVanChuyen === 0 ? 'Miễn phí' : formatTien($phiVanChuyen); ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-top: 12px; font-size: 17px; border-top: 1px solid #dcdcdc; padding-top: 10px;">
                            <b>Tổng thanh toán:</b>
                            <b style="color: #e2231a;"><?php echo formatTien($tongThanhToan); ?></b>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
