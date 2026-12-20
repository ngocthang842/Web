<?php
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = mysqli_prepare($conn, "SELECT sp.*, dm.ten_danh_muc FROM san_pham sp LEFT JOIN danh_muc dm ON sp.danh_muc_id = dm.id WHERE sp.id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$sanPham = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$sanPham) {
    header('Location: index.php');
    exit;
}

$tieuDeTrang = $sanPham['ten_san_pham'];
include __DIR__ . '/includes/header.php';

// Lấy sản phẩm liên quan cùng danh mục
$stmtLq = mysqli_prepare($conn, "SELECT * FROM san_pham WHERE danh_muc_id = ? AND id != ? LIMIT 4");
mysqli_stmt_bind_param($stmtLq, 'ii', $sanPham['danh_muc_id'], $id);
mysqli_stmt_execute($stmtLq);
$resLq = mysqli_stmt_get_result($stmtLq);
?>

<div class="duong-dan">
    <a href="index.php">Trang chủ</a> /
    <a href="index.php?danh_muc[]=<?php echo (int)$sanPham['danh_muc_id']; ?>"><?php echo e($sanPham['ten_danh_muc']); ?></a> /
    <b><?php echo e($sanPham['ten_san_pham']); ?></b>
</div>

<div class="khung-trang-con">
    <div class="hop-trang">
        <div class="chi-tiet-sp">
            <div class="chi-tiet-anh">
                <img src="<?php echo e($sanPham['hinh_anh']); ?>" alt="<?php echo e($sanPham['ten_san_pham']); ?>">
            </div>

            <div class="chi-tiet-thong-tin">
                <?php if ((int)$sanPham['phan_tram_giam'] > 0): ?>
                    <span class="nhan-giam" style="margin-bottom: 10px;">Giảm <?php echo (int)$sanPham['phan_tram_giam']; ?>%</span>
                <?php endif; ?>

                <h1><?php echo e($sanPham['ten_san_pham']); ?></h1>

                <div class="gia" style="margin: 14px 0;">
                    <b class="gia-moi" style="font-size: 24px;"><?php echo formatTien($sanPham['gia_moi']); ?></b>
                    <?php if ((int)$sanPham['gia_cu'] > (int)$sanPham['gia_moi']): ?>
                        <i class="gia-cu" style="font-size: 15px;"><?php echo formatTien($sanPham['gia_cu']); ?></i>
                    <?php endif; ?>
                </div>

                <p style="color: #555555;"><?php echo nl2br(e($sanPham['mo_ta'])); ?></p>

                <table class="bang-thong-so">
                    <tr>
                        <td>Danh mục</td>
                        <td><b><?php echo e($sanPham['ten_danh_muc']); ?></b></td>
                    </tr>
                    <tr>
                        <td>Màu sắc</td>
                        <td><?php echo e($sanPham['mau_sac']); ?></td>
                    </tr>
                    <tr>
                        <td>Dung tích</td>
                        <td><?php echo e($sanPham['dung_tich_hien_thi']); ?></td>
                    </tr>
                    <tr>
                        <td>Chất liệu</td>
                        <td><?php echo e($sanPham['chat_lieu']); ?></td>
                    </tr>
                    <tr>
                        <td>Tình trạng</td>
                        <td>
                            <?php if ((int)$sanPham['so_luong_ton'] > 0): ?>
                                <span style="color: #1f6f3c; font-weight: 600;">Còn hàng (<?php echo (int)$sanPham['so_luong_ton']; ?> sản phẩm)</span>
                            <?php else: ?>
                                <span style="color: #cf1322; font-weight: 600;">Tạm hết hàng</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>

                <?php if ((int)$sanPham['so_luong_ton'] > 0): ?>
                    <form action="gio-hang.php" method="POST">
                        <input type="hidden" name="hanh_dong" value="them">
                        <input type="hidden" name="id" value="<?php echo (int)$sanPham['id']; ?>">
                        <div class="chon-so-luong">
                            <label for="so_luong">Số lượng:</label>
                            <input type="number" id="so_luong" name="so_luong" value="1" min="1" max="<?php echo (int)$sanPham['so_luong_ton']; ?>">
                        </div>
                        <div class="nhom-nut-mua">
                            <button type="submit" class="nut-chinh">Thêm vào giỏ hàng</button>
                            <button type="submit" name="mua_ngay" value="1" class="nut-phu">Mua ngay</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (mysqli_num_rows($resLq) > 0): ?>
        <div style="margin-top: 32px;">
            <h2 style="font-size: 18px; margin-bottom: 16px;">Sản phẩm liên quan</h2>
            <div class="danh-sach-san-pham">
                <?php while ($lq = mysqli_fetch_assoc($resLq)): ?>
                    <div class="san-pham">
                        <?php if ((int)$lq['phan_tram_giam'] > 0): ?>
                            <div class="hang-nhan"><span class="nhan-giam">-<?php echo (int)$lq['phan_tram_giam']; ?>%</span></div>
                        <?php endif; ?>
                        <a class="anh-san-pham" href="chi-tiet-san-pham.php?id=<?php echo (int)$lq['id']; ?>">
                            <img src="<?php echo e($lq['hinh_anh']); ?>" alt="<?php echo e($lq['ten_san_pham']); ?>">
                        </a>
                        <div class="thong-tin">
                            <h3 class="ten-san-pham">
                                <a href="chi-tiet-san-pham.php?id=<?php echo (int)$lq['id']; ?>"><?php echo e($lq['ten_san_pham']); ?></a>
                            </h3>
                            <div class="gia">
                                <b class="gia-moi"><?php echo formatTien($lq['gia_moi']); ?></b>
                                <?php if ((int)$lq['gia_cu'] > (int)$lq['gia_moi']): ?>
                                    <i class="gia-cu"><?php echo formatTien($lq['gia_cu']); ?></i>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
