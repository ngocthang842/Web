<h1>Danh sách đơn hàng</h1>
<table>
    <tr>
        <th>Mã đơn</th>
        <th>Người nhận</th>
        <th>SĐT</th>
        <th>Địa chỉ</th>
        <th>Thanh toán</th>
        <th>Tổng tiền</th>
        <th>Trạng thái</th>
        <th>Ngày đặt</th>
        <th>Chức năng</th>
    </tr>
    <?php
    $res = mysqli_query($conn, "SELECT * FROM don_hang ORDER BY id DESC");
    while ($row = mysqli_fetch_assoc($res)):
    ?>
    <tr>
        <td><b>#<?php echo (int)$row['id']; ?></b></td>
        <td><?php echo e($row['ho_ten_nguoi_nhan']); ?></td>
        <td><?php echo e($row['so_dien_thoai']); ?></td>
        <td><?php echo e($row['dia_chi_giao']); ?></td>
        <td><?php echo e($row['phuong_thuc_thanh_toan']); ?></td>
        <td><b style="color: #e2231a;"><?php echo formatTien($row['tong_tien']); ?></b></td>
        <td><?php echo e(trangThaiDonHangText($row['trang_thai'])); ?></td>
        <td><?php echo date('d/m/Y H:i', strtotime($row['ngay_dat'])); ?></td>
        <td>
            <a class="sua" href="index.php?trang=chitietdonhang&id=<?php echo (int)$row['id']; ?>">Chi tiết / Xử lý</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
