<h1>Tin nhắn liên hệ từ khách hàng</h1>
<table>
    <tr>
        <th>ID</th>
        <th>Họ tên</th>
        <th>Email</th>
        <th>SĐT</th>
        <th>Nội dung</th>
        <th>Ngày gửi</th>
    </tr>
    <?php
    $res = mysqli_query($conn, "SELECT * FROM lien_he ORDER BY id DESC");
    while ($row = mysqli_fetch_assoc($res)):
    ?>
    <tr>
        <td><?php echo (int)$row['id']; ?></td>
        <td><b><?php echo e($row['ho_ten']); ?></b></td>
        <td><?php echo e($row['email']); ?></td>
        <td><?php echo e($row['so_dien_thoai']); ?></td>
        <td><?php echo nl2br(e($row['noi_dung'])); ?></td>
        <td><?php echo date('d/m/Y H:i', strtotime($row['ngay_gui'])); ?></td>
    </tr>
    <?php endwhile; ?>
</table>
