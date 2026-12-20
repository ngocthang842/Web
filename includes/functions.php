<?php
function formatTien($so) {
    return number_format((int)$so, 0, ',', '.') . 'đ';
}

function demGioHang() {
    if (!isset($_SESSION['gio_hang']) || !is_array($_SESSION['gio_hang'])) {
        return 0;
    }
    $tong = 0;
    foreach ($_SESSION['gio_hang'] as $soLuong) {
        $tong += (int)$soLuong;
    }
    return $tong;
}

function daDangNhap() {
    return isset($_SESSION['nguoi_dung']);
}

function laAdmin() {
    return isset($_SESSION['nguoi_dung']) && $_SESSION['nguoi_dung']['vai_tro'] === 'admin';
}

function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function trangThaiDonHangText($trangThai) {
    $map = [
        'cho_xac_nhan' => 'Chờ xác nhận',
        'dang_giao'    => 'Đang giao hàng',
        'hoan_thanh'   => 'Hoàn thành',
        'da_huy'       => 'Đã hủy'
    ];
    return isset($map[$trangThai]) ? $map[$trangThai] : $trangThai;
}
?>
