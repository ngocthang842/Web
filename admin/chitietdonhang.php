<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['trang_thai'])) {
    $trangThaiMoi = $_POST['trang_thai'];
    $hopLe = ['cho_xac_nhan', 'dang_giao', 'hoan_thanh', 'da_huy'];
    if (in_array($trangThaiMoi, $hopLe, true)) {
        $stmtUp = mysqli_prepare($conn, "UPDATE don_hang SET trang_thai = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmtUp, 'si', $trangThaiMoi, $id);
        mysqli_stmt_execute($stmtUp);
    }
}

$stmt = mysqli_prepare($conn, "SELECT * FROM don_hang WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$dh = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$dh) {
    header('Location: index.php?trang=donhang');
    exit;
}

$stmtCt = mysqli_prepare($conn, "SELECT ct.*, sp.ten_san_pham, sp.hinh_anh FROM chi_tiet_don_hang ct JOIN san_pham sp ON ct.san_pham_id = sp.id WHERE ct.don_hang_id = ?");
mysqli_stmt_bind_param($stmtCt, 'i', $id);
mysqli_stmt_execute($stmtCt);
$resCt = mysqli_stmt_get_result($stmtCt);
?>
<h1>Chi tiết đơn hàng #<?php echo $id; ?></h1>
<p><b>Người nhận:</b> <?php echo e($dh['ho_ten_nguoi_nhan']); ?> | <b>SĐT:</b> <?php echo e($dh['so_dien_thoai']); ?></p>
<p><b>Địa chỉ:</b> <?php echo e($dh['dia_chi_giao']); ?></p>
<p><b>Ghi chú:</b> <?php echo e($dh['ghi_chu']); ?></p>

<form action="index.php?trang=chitietdonhang&id=<?php echo $id; ?>" method="POST" style="margin: 16px 0; display: flex; gap: 10px; align-items: center;">
    <label><b>Cập nhật trạng thái:</b></label>
    <select name="trang_thai" style="padding: 8px; border-radius: 6px; border: 1px solid #ccc;">
        <option value="cho_xac_nhan" <?php echo $dh['trang_thai'] === 'cho_xac_nhan' ? 'selected' : ''; ?>>Chờ xác nhận</option>
        <option value="dang_giao" <?php echo $dh['trang_thai'] === 'dang_giao' ? 'selected' : ''; ?>>Đang giao hàng</option>
        <option value="hoan_thanh" <?php echo $dh['trang_thai'] === 'hoan_thanh' ? 'selected' : ''; ?>>Hoàn thành</option>
        <option value="da_huy" <?php echo $dh['trang_thai'] === 'da_huy' ? 'selected' : ''; ?>>Đã hủy</option>
    </select>
    <button type="submit" class="btn">Cập nhật</button>
</form>

<table>
    <tr>
        <th>Ảnh</th>
        <th>Sản phẩm</th>
        <th>Đơn giá</th>
        <th>Số lượng</th>
        <th>Thành tiền</th>
    </tr>
    <?php while ($ct = mysqli_fetch_assoc($resCt)): ?>
        <tr>
            <td><img class="thumb" src="../<?php echo e($ct['hinh_anh']); ?>" alt=""></td>
            <td><?php echo e($ct['ten_san_pham']); ?></td>
            <td><?php echo formatTien($ct['don_gia']); ?></td>
            <td><?php echo (int)$ct['so_luong']; ?></td>
            <td><b><?php echo formatTien($ct['don_gia'] * $ct['so_luong']); ?></b></td>
        </tr>
    <?php endwhile; ?>
</table>

<p style="margin-top: 16px; font-size: 16px;">
    <b>Tổng thanh toán:</b> <span style="color: #e2231a; font-weight: bold;"><?php echo formatTien($dh['tong_tien']); ?></span>
</p>
<a href="index.php?trang=donhang">← Quay lại danh sách đơn hàng</a>
