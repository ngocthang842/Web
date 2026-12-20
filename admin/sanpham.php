<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1>Danh sách sản phẩm</h1>
    <a class="btn" href="index.php?trang=themmoisanpham">+ Thêm mới sản phẩm</a>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Ảnh</th>
        <th>Tên sản phẩm</th>
        <th>Danh mục</th>
        <th>Giá mới</th>
        <th>Màu sắc</th>
        <th>Dung tích</th>
        <th>Tồn kho</th>
        <th>Chức năng</th>
    </tr>
    <?php
    $sql = "SELECT sp.*, dm.ten_danh_muc FROM san_pham sp LEFT JOIN danh_muc dm ON sp.danh_muc_id = dm.id ORDER BY sp.id DESC";
    $res = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($res)):
    ?>
    <tr>
        <td><?php echo (int)$row['id']; ?></td>
        <td><img class="thumb" src="../<?php echo e($row['hinh_anh']); ?>" alt=""></td>
        <td><?php echo e($row['ten_san_pham']); ?></td>
        <td><?php echo e($row['ten_danh_muc']); ?></td>
        <td><b><?php echo formatTien($row['gia_moi']); ?></b></td>
        <td><?php echo e($row['mau_sac']); ?></td>
        <td><?php echo e($row['dung_tich_hien_thi']); ?></td>
        <td><?php echo (int)$row['so_luong_ton']; ?></td>
        <td>
            <a class="sua" href="index.php?trang=capnhatsanpham&id=<?php echo (int)$row['id']; ?>">Cập nhật</a>
            <a class="xoa" href="index.php?trang=xoasanpham&id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Xóa sản phẩm này?')">Xóa</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
