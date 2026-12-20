<?php
$tongSp = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM san_pham"))['c'];
$tongDm = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM danh_muc"))['c'];
$tongDh = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM don_hang"))['c'];
$tongNd = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM nguoi_dung"))['c'];
$doanhThu = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(tong_tien), 0) AS s FROM don_hang WHERE trang_thai != 'da_huy'"))['s'];
?>
<h1>Tổng quan hệ thống Elmich</h1>
<p>Xin chào, <b><?php echo e($_SESSION['nguoi_dung']['ho_ten']); ?></b>.</p>

<div class="stats">
    <div class="stat-card">
        <div>Tổng sản phẩm</div>
        <div class="num"><?php echo $tongSp; ?></div>
    </div>
    <div class="stat-card">
        <div>Danh mục</div>
        <div class="num"><?php echo $tongDm; ?></div>
    </div>
    <div class="stat-card">
        <div>Đơn hàng</div>
        <div class="num"><?php echo $tongDh; ?></div>
    </div>
    <div class="stat-card">
        <div>Tài khoản</div>
        <div class="num"><?php echo $tongNd; ?></div>
    </div>
    <div class="stat-card">
        <div>Doanh thu dự kiến</div>
        <div class="num"><?php echo formatTien($doanhThu); ?></div>
    </div>
</div>
