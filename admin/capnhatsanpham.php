<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = mysqli_prepare($conn, "SELECT * FROM san_pham WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$sp = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$sp) {
    header('Location: index.php?trang=sanpham');
    exit;
}

$loi = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenSp = trim($_POST['ten_san_pham'] ?? '');
    $danhMucId = (int)($_POST['danh_muc_id'] ?? 0);
    $giaMoi = (int)($_POST['gia_moi'] ?? 0);
    $giaCu = (int)($_POST['gia_cu'] ?? 0);
    $giam = (int)($_POST['phan_tram_giam'] ?? 0);
    $mauSac = trim($_POST['mau_sac'] ?? '');
    $dungTich = (int)($_POST['dung_tich'] ?? 0);
    $dungTichHienThi = trim($_POST['dung_tich_hien_thi'] ?? '');
    $chatLieu = trim($_POST['chat_lieu'] ?? 'Inox 304');
    $tonKho = (int)($_POST['so_luong_ton'] ?? 0);
    $moTa = trim($_POST['mo_ta'] ?? '');
    $hinhAnh = $sp['hinh_anh'];

    if (!empty($_FILES['hinh_anh']['name'])) {
        $uploadDir = __DIR__ . '/../upload/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $ext = strtolower(pathinfo($_FILES['hinh_anh']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['hinh_anh']['name']));
            if (move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $uploadDir . $fileName)) {
                $hinhAnh = 'upload/' . $fileName;
            }
        }
    }

    $stmtUp = mysqli_prepare($conn, "UPDATE san_pham SET danh_muc_id=?, ten_san_pham=?, gia_moi=?, gia_cu=?, phan_tram_giam=?, mau_sac=?, dung_tich=?, dung_tich_hien_thi=?, chat_lieu=?, so_luong_ton=?, hinh_anh=?, mo_ta=? WHERE id=?");
    mysqli_stmt_bind_param($stmtUp, 'isiiisississi', $danhMucId, $tenSp, $giaMoi, $giaCu, $giam, $mauSac, $dungTich, $dungTichHienThi, $chatLieu, $tonKho, $hinhAnh, $moTa, $id);
    if (mysqli_stmt_execute($stmtUp)) {
        header('Location: index.php?trang=sanpham');
        exit;
    } else {
        $loi = 'Cập nhật thất bại.';
    }
}

$dsDm = mysqli_query($conn, "SELECT * FROM danh_muc ORDER BY id ASC");
$dsMau = ['Xanh Đậm', 'Xanh Ngọc', 'Hồng', 'Đen', 'Đỏ', 'Vàng'];
?>
<h1>Cập nhật sản phẩm</h1>
<?php if ($loi !== ''): ?><div class="alert"><?php echo e($loi); ?></div><?php endif; ?>

<form class="admin-form" action="index.php?trang=capnhatsanpham&id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label>Tên sản phẩm *</label>
        <input type="text" name="ten_san_pham" required value="<?php echo e($sp['ten_san_pham']); ?>">
    </div>
    <div class="form-group">
        <label>Danh mục *</label>
        <select name="danh_muc_id">
            <?php while ($dm = mysqli_fetch_assoc($dsDm)): ?>
                <option value="<?php echo (int)$dm['id']; ?>" <?php echo $dm['id'] == $sp['danh_muc_id'] ? 'selected' : ''; ?>>
                    <?php echo e($dm['ten_danh_muc']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Giá mới *</label>
        <input type="number" name="gia_moi" required value="<?php echo (int)$sp['gia_moi']; ?>">
    </div>
    <div class="form-group">
        <label>Giá cũ</label>
        <input type="number" name="gia_cu" value="<?php echo (int)$sp['gia_cu']; ?>">
    </div>
    <div class="form-group">
        <label>Phần trăm giảm (%)</label>
        <input type="number" name="phan_tram_giam" value="<?php echo (int)$sp['phan_tram_giam']; ?>">
    </div>
    <div class="form-group">
        <label>Màu sắc</label>
        <select name="mau_sac">
            <?php foreach ($dsMau as $m): ?>
                <option value="<?php echo e($m); ?>" <?php echo $sp['mau_sac'] === $m ? 'selected' : ''; ?>><?php echo e($m); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Dung tích (ml)</label>
        <input type="number" name="dung_tich" value="<?php echo (int)$sp['dung_tich']; ?>">
    </div>
    <div class="form-group">
        <label>Dung tích hiển thị</label>
        <input type="text" name="dung_tich_hien_thi" value="<?php echo e($sp['dung_tich_hien_thi']); ?>">
    </div>
    <div class="form-group">
        <label>Chất liệu</label>
        <input type="text" name="chat_lieu" value="<?php echo e($sp['chat_lieu']); ?>">
    </div>
    <div class="form-group">
        <label>Số lượng tồn</label>
        <input type="number" name="so_luong_ton" value="<?php echo (int)$sp['so_luong_ton']; ?>">
    </div>
    <div class="form-group">
        <label>Ảnh hiện tại</label>
        <img class="thumb" src="../<?php echo e($sp['hinh_anh']); ?>" alt="">
        <input type="file" name="hinh_anh" accept="image/*" style="margin-top: 6px;">
    </div>
    <div class="form-group">
        <label>Mô tả</label>
        <textarea name="mo_ta" rows="4"><?php echo e($sp['mo_ta']); ?></textarea>
    </div>
    <button type="submit" class="btn">Cập nhật</button>
    <a href="index.php?trang=sanpham" style="margin-left: 10px;">Quay lại</a>
</form>
