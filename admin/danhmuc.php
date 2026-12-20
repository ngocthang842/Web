<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1>Danh sách danh mục</h1>
    <a class="btn" href="index.php?trang=themmoidanhmuc">+ Thêm mới danh mục</a>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Ảnh</th>
        <th>Tên danh mục</th>
        <th>Slug</th>
        <th>Mô tả</th>
        <th>Chức năng</th>
    </tr>
    <?php
    $res = mysqli_query($conn, "SELECT * FROM danh_muc ORDER BY id ASC");
    while ($row = mysqli_fetch_assoc($res)):
    ?>
    <tr>
        <td><?php echo (int)$row['id']; ?></td>
        <td><?php if (!empty($row['hinh_anh'])): ?><img class="thumb" src="../<?php echo e($row['hinh_anh']); ?>" alt=""><?php endif; ?></td>
        <td><b><?php echo e($row['ten_danh_muc']); ?></b></td>
        <td><?php echo e($row['slug']); ?></td>
        <td><?php echo e($row['mo_ta']); ?></td>
        <td>
            <a class="sua" href="index.php?trang=capnhatdanhmuc&id=<?php echo (int)$row['id']; ?>">Sửa</a>
            <a class="xoa" href="index.php?trang=xoadanhmuc&id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Xóa danh mục này sẽ xóa sản phẩm thuộc danh mục. Tiếp tục?')">Xóa</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
