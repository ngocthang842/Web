<?php
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/includes/functions.php';

if (!isset($_SESSION['gio_hang'])) {
    $_SESSION['gio_hang'] = [];
}

$hanhDong = $_REQUEST['hanh_dong'] ?? '';

if ($hanhDong === 'them') {
    $id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
    $soLuong = isset($_REQUEST['so_luong']) ? max(1, (int)$_REQUEST['so_luong']) : 1;

    if ($id > 0) {
        $stmt = mysqli_prepare($conn, "SELECT id, so_luong_ton FROM san_pham WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $sp = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($sp && (int)$sp['so_luong_ton'] > 0) {
            $hienCo = $_SESSION['gio_hang'][$id] ?? 0;
            $_SESSION['gio_hang'][$id] = min((int)$sp['so_luong_ton'], $hienCo + $soLuong);
        }
    }

    if (isset($_POST['mua_ngay'])) {
        header('Location: thanh-toan.php');
        exit;
    }
    header('Location: gio-hang.php');
    exit;
}

if ($hanhDong === 'cap_nhat' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['sl']) && is_array($_POST['sl'])) {
        foreach ($_POST['sl'] as $spId => $slMoi) {
            $spId = (int)$spId;
            $slMoi = (int)$slMoi;
            if ($slMoi <= 0) {
                unset($_SESSION['gio_hang'][$spId]);
            } else {
                $_SESSION['gio_hang'][$spId] = $slMoi;
            }
        }
    }
    header('Location: gio-hang.php?da_cap_nhat=1');
    exit;
}

if ($hanhDong === 'xoa') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    unset($_SESSION['gio_hang'][$id]);
    header('Location: gio-hang.php');
    exit;
}

if ($hanhDong === 'xoa_het') {
    $_SESSION['gio_hang'] = [];
    header('Location: gio-hang.php');
    exit;
}

// Lấy thông tin sản phẩm trong giỏ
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

$tieuDeTrang = 'Giỏ hàng';
include __DIR__ . '/includes/header.php';
?>

<div class="duong-dan">
    <a href="index.php">Trang chủ</a> / <b>Giỏ hàng</b>
</div>

<div class="khung-trang-con">
    <div class="hop-trang">
        <h1 style="font-size: 22px; margin-bottom: 16px;">Giỏ hàng của bạn</h1>

        <?php if (isset($_GET['da_cap_nhat'])): ?>
            <div class="thong-bao thong-bao-thanh-cong">Đã cập nhật số lượng sản phẩm trong giỏ hàng.</div>
        <?php endif; ?>

        <?php if (empty($dsGioHang)): ?>
            <div class="khong-co-san-pham">
                <p>Giỏ hàng của bạn đang trống.</p>
                <a href="index.php" class="nut-chinh" style="margin-top: 12px;">Tiếp tục mua sắm</a>
            </div>
        <?php else: ?>
            <form action="gio-hang.php" method="POST">
                <input type="hidden" name="hanh_dong" value="cap_nhat">
                <table class="bang-du-lieu">
                    <thead>
                        <tr>
                            <th>Ảnh</th>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dsGioHang as $item): ?>
                            <tr>
                                <td><img class="anh-nho-bang" src="<?php echo e($item['hinh_anh']); ?>" alt=""></td>
                                <td>
                                    <a href="chi-tiet-san-pham.php?id=<?php echo (int)$item['id']; ?>" style="font-weight: 600;">
                                        <?php echo e($item['ten_san_pham']); ?>
                                    </a>
                                    <div style="font-size: 12px; color: #777;">
                                        <?php echo e($item['mau_sac']); ?> - <?php echo e($item['dung_tich_hien_thi']); ?>
                                    </div>
                                </td>
                                <td><?php echo formatTien($item['gia_moi']); ?></td>
                                <td>
                                    <input type="number" name="sl[<?php echo (int)$item['id']; ?>]"
                                           value="<?php echo (int)$item['so_luong_mua']; ?>"
                                           min="1" max="<?php echo (int)$item['so_luong_ton']; ?>"
                                           style="width: 65px; padding: 6px; text-align: center; border: 1px solid #dcdcdc; border-radius: 6px;">
                                </td>
                                <td><b style="color: #e2231a;"><?php echo formatTien($item['thanh_tien']); ?></b></td>
                                <td>
                                    <a href="gio-hang.php?hanh_dong=xoa&id=<?php echo (int)$item['id']; ?>"
                                       style="color: #cf1322; font-size: 13px;"
                                       onclick="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')">Xóa</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 20px; margin-top: 20px;">
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="nut-phu">Cập nhật giỏ hàng</button>
                        <a href="gio-hang.php?hanh_dong=xoa_het" class="nut-phu" style="border-color: #999; color: #555;"
                           onclick="return confirm('Xóa toàn bộ giỏ hàng?')">Xóa tất cả</a>
                    </div>

                    <div style="min-width: 280px; background: #f9f9f7; padding: 16px; border-radius: 10px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <span>Tạm tính:</span>
                            <b><?php echo formatTien($tongTien); ?></b>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <span>Phí vận chuyển (Freeship từ 500K):</span>
                            <b><?php echo $phiVanChuyen === 0 ? 'Miễn phí' : formatTien($phiVanChuyen); ?></b>
                        </div>
                        <div style="display: flex; justify-content: space-between; border-top: 1px solid #e0e0e0; padding-top: 10px; margin-top: 10px; font-size: 16px;">
                            <span>Tổng cộng:</span>
                            <b style="color: #e2231a;"><?php echo formatTien($tongThanhToan); ?></b>
                        </div>
                        <a href="thanh-toan.php" class="nut-chinh" style="display: block; text-align: center; margin-top: 14px;">
                            Tiến hành đặt hàng
                        </a>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
