<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1>Danh sách tài khoản</h1>
    <a class="btn" href="index.php?trang=themmoitaikhoan">+ Thêm mới tài khoản</a>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Tên đăng nhập</th>
        <th>Họ tên</th>
        <th>Email</th>
        <th>SĐT</th>
        <th>Vai trò</th>
        <th>Chức năng</th>
    </tr>
    <?php
    $res = mysqli_query($conn, "SELECT * FROM nguoi_dung ORDER BY id DESC");
    while ($row = mysqli_fetch_assoc($res)):
    ?>
    <tr>
        <td><?php echo (int)$row['id']; ?></td>
        <td><b><?php echo e($row['ten_dang_nhap']); ?></b></td>
        <td><?php echo e($row['ho_ten']); ?></td>
        <td><?php echo e($row['email']); ?></td>
        <td><?php echo e($row['so_dien_thoai']); ?></td>
        <td><?php echo $row['vai_tro'] === 'admin' ? 'Quản trị viên' : 'Khách hàng'; ?></td>
        <td>
            <a class="sua" href="index.php?trang=capnhattaikhoan&id=<?php echo (int)$row['id']; ?>">Sửa</a>
            <?php if ((int)$row['id'] !== (int)$_SESSION['nguoi_dung']['id']): ?>
                <a class="xoa" href="index.php?trang=xoataikhoan&id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Xóa tài khoản này?')">Xóa</a>
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
