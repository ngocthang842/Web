<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = mysqli_prepare($conn, "SELECT * FROM danh_muc WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$dm = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$dm) {
    header('Location: index.php?trang=danhmuc');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten = trim($_POST['ten_danh_muc'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $moTa = trim($_POST['mo_ta'] ?? '');

    $stmtUp = mysqli_prepare($conn, "UPDATE danh_muc SET ten_danh_muc=?, slug=?, mo_ta=? WHERE id=?");
    mysqli_stmt_bind_param($stmtUp, 'sssi', $ten, $slug, $moTa, $id);
    if (mysqli_stmt_execute($stmtUp)) {
        header('Location: index.php?trang=danhmuc');
        exit;
    }
}
?>
<h1>Cập nhật danh mục</h1>
<form class="admin-form" action="index.php?trang=capnhatdanhmuc&id=<?php echo $id; ?>" method="POST">
    <div class="form-group">
        <label>Tên danh mục *</label>
        <input type="text" name="ten_danh_muc" required value="<?php echo e($dm['ten_danh_muc']); ?>">
    </div>
    <div class="form-group">
        <label>Slug</label>
        <input type="text" name="slug" value="<?php echo e($dm['slug']); ?>">
    </div>
    <div class="form-group">
        <label>Mô tả</label>
        <textarea name="mo_ta" rows="3"><?php echo e($dm['mo_ta']); ?></textarea>
    </div>
    <button type="submit" class="btn">Cập nhật</button>
    <a href="index.php?trang=danhmuc" style="margin-left: 10px;">Quay lại</a>
</form>
