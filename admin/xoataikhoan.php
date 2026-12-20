<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0 && $id !== (int)$_SESSION['nguoi_dung']['id']) {
    $stmt = mysqli_prepare($conn, "DELETE FROM nguoi_dung WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
}
header('Location: index.php?trang=taikhoan');
exit;
?>
