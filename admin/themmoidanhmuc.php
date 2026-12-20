<?php
$loi = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten = trim($_POST['ten_danh_muc'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $moTa = trim($_POST['mo_ta'] ?? '');
    $hinhAnh = 'assets/binh-1.png';

    if ($ten === '') {
        $loi = 'Vui lòng nhập tên danh mục.';
    } else {
        if ($slug === '') {
            $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $ten));
        }
        $stmt = mysqli_prepare($conn, "INSERT INTO danh_muc (ten_danh_muc, slug, hinh_anh, mo_ta) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'ssss', $ten, $slug, $hinhAnh, $moTa);
        if (mysqli_stmt_execute($stmt)) {
            header('Location: index.php?trang=danhmuc');
            exit;
        } else {
            $loi = 'Thêm danh mục thất bại.';
        }
    }
}
?>
<h1>Thêm mới danh mục</h1>
<?php if ($loi !== ''): ?><div class="alert"><?php echo e($loi); ?></div><?php endif; ?>

<form class="admin-form" action="index.php?trang=themmoidanhmuc" method="POST">
    <div class="form-group">
        <label>Tên danh mục *</label>
        <input type="text" name="ten_danh_muc" required>
    </div>
    <div class="form-group">
        <label>Slug</label>
        <input type="text" name="slug" placeholder="vi-du-binh-giu-nhiet">
    </div>
    <div class="form-group">
        <label>Mô tả</label>
        <textarea name="mo_ta" rows="3"></textarea>
    </div>
    <button type="submit" class="btn">Lưu danh mục</button>
    <a href="index.php?trang=danhmuc" style="margin-left: 10px;">Quay lại</a>
</form>
