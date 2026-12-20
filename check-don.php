<?php
include 'connect.php';
$r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT trang_thai FROM don_hang WHERE id=" . (int)$_GET['id']));
echo $r['trang_thai'] ?? '';
?>
