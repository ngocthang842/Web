<?php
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
    $tonKho = (int)($_POST['so_luong_ton'] ?? 50);
    $moTa = trim($_POST['mo_ta'] ?? '');
    $hinhAnh = 'assets/binh-1.png';

    if ($tenSp === '' || $danhMucId <= 0 || $giaMoi <= 0) {
        $loi = 'Vui lòng nhập đầy đủ tên sản phẩm, danh mục và giá mới.';
    } else {
        if (!empty($_FILES['hinh_anh']['name'])) {
            $uploadDir = __DIR__ . '/../upload/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $ext = strtolower(pathinfo($_FILES['hinh_anh']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($ext, $allowed, true)) {
                $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['hinh_anh']['name']));
                if (move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $uploadDir . $fileName)) {
                    $hinhAnh = 'upload/' . $fileName;
                }
            } else {
                $loi = 'Chỉ chấp nhận file ảnh JPG, JPEG, PNG, GIF, WEBP.';
            }
        }

        if ($loi === '') {
            $stmt = mysqli_prepare($conn, "INSERT INTO san_pham (danh_muc_id, ten_san_pham, gia_moi, gia_cu, phan_tram_giam, mau_sac, dung_tich, dung_tich_hien_thi, chat_lieu, so_luong_ton, hinh_anh, mo_ta) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'isiiisississ', $danhMucId, $tenSp, $giaMoi, $giaCu, $giam, $mauSac, $dungTich, $dungTichHienThi, $chatLieu, $tonKho, $hinhAnh, $moTa);
            if (mysqli_stmt_execute($stmt)) {
                header('Location: index.php?trang=sanpham');
                exit;
            } else {
                $loi = 'Thêm sản phẩm thất bại.';
            }
        }
    }
}
$dsDm = mysqli_query($conn, "SELECT * FROM danh_muc ORDER BY id ASC");
?>
<h1>Thêm mới sản phẩm</h1>
<?php if ($loi !== ''): ?><div class="alert"><?php echo e($loi); ?></div><?php endif; ?>

<form class="admin-form" action="index.php?trang=themmoisanpham" method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label>Tên sản phẩm *</label>
        <input type="text" name="ten_san_pham" required>
    </div>
    <div class="form-group">
        <label>Danh mục *</label>
        <select name="danh_muc_id" required>
            <?php while ($dm = mysqli_fetch_assoc($dsDm)): ?>
                <option value="<?php echo (int)$dm['id']; ?>"><?php echo e($dm['ten_danh_muc']); ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Giá mới (VNĐ) *</label>
        <input type="number" name="gia_moi" required>
    </div>
    <div class="form-group">
        <label>Giá cũ (VNĐ)</label>
        <input type="number" name="gia_cu" value="0">
    </div>
    <div class="form-group">
        <label>Phần trăm giảm (%)</label>
        <input type="number" name="phan_tram_giam" value="0">
    </div>
    <div class="form-group">
        <label>Màu sắc</label>
        <select name="mau_sac">
            <option value="Xanh Đậm">Xanh Đậm</option>
            <option value="Xanh Ngọc">Xanh Ngọc</option>
            <option value="Hồng">Hồng</option>
            <option value="Đen">Đen</option>
            <option value="Đỏ">Đỏ</option>
            <option value="Vàng">Vàng</option>
        </select>
    </div>
    <div class="form-group">
        <label>Dung tích (ml, ví dụ: 500)</label>
        <input type="number" name="dung_tich" value="500">
    </div>
    <div class="form-group">
        <label>Dung tích hiển thị (ví dụ: 500ml, 1 lít)</label>
        <input type="text" name="dung_tich_hien_thi" value="500ml">
    </div>
    <div class="form-group">
        <label>Chất liệu</label>
        <input type="text" name="chat_lieu" value="Inox 304">
    </div>
    <div class="form-group">
        <label>Số lượng tồn</label>
        <input type="number" name="so_luong_ton" value="50">
    </div>
    <div class="form-group">
        <label>Hình ảnh sản phẩm</label>
        <input type="file" name="hinh_anh" accept="image/*">
    </div>
    <div class="form-group">
        <label>Mô tả</label>
        <textarea name="mo_ta" rows="4"></textarea>
    </div>
    <button type="submit" class="btn">Lưu sản phẩm</button>
    <a href="index.php?trang=sanpham" style="margin-left: 10px;">Quay lại</a>
</form>
