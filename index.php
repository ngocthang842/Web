<?php
$tieuDeTrang = 'Sản phẩm giữ nhiệt';
include __DIR__ . '/includes/header.php';

// Lấy danh sách danh mục
$dsDanhMuc = [];
$resDm = mysqli_query($conn, "SELECT * FROM danh_muc ORDER BY id ASC");
while ($row = mysqli_fetch_assoc($resDm)) {
    $dsDanhMuc[] = $row;
}

// Nhận tham số lọc & sắp xếp
$chonMau = isset($_GET['mau_sac']) && is_array($_GET['mau_sac']) ? $_GET['mau_sac'] : [];
$chonDungTich = isset($_GET['dung_tich']) && is_array($_GET['dung_tich']) ? $_GET['dung_tich'] : [];
$chonDanhMuc = isset($_GET['danh_muc']) && is_array($_GET['danh_muc']) ? array_map('intval', $_GET['danh_muc']) : [];
$chonGia = isset($_GET['gia']) && is_array($_GET['gia']) ? $_GET['gia'] : [];
$sapXep = isset($_GET['sap_xep']) ? $_GET['sap_xep'] : 'moi_nhat';
$trang = isset($_GET['trang']) ? max(1, (int)$_GET['trang']) : 1;
$gioiHan = 8;
$viTri = ($trang - 1) * $gioiHan;

// Xây dựng câu điều kiện WHERE
$dieuKien = [];
$params = [];
$types = '';

if ($tuKhoaTim !== '') {
    $dieuKien[] = "(sp.ten_san_pham LIKE ? OR sp.mo_ta LIKE ? OR sp.mau_sac LIKE ?)";
    $like = '%' . $tuKhoaTim . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $types .= 'sss';
}

if (!empty($chonMau)) {
    $placeholders = implode(',', array_fill(0, count($chonMau), '?'));
    $dieuKien[] = "sp.mau_sac IN ($placeholders)";
    foreach ($chonMau as $m) {
        $params[] = $m;
        $types .= 's';
    }
}

if (!empty($chonDanhMuc)) {
    $placeholders = implode(',', array_fill(0, count($chonDanhMuc), '?'));
    $dieuKien[] = "sp.danh_muc_id IN ($placeholders)";
    foreach ($chonDanhMuc as $dmId) {
        $params[] = $dmId;
        $types .= 'i';
    }
}

if (!empty($chonDungTich)) {
    $dtSql = [];
    foreach ($chonDungTich as $dt) {
        if ($dt === 'duoi_500') $dtSql[] = "sp.dung_tich < 500";
        elseif ($dt === '500_800') $dtSql[] = "(sp.dung_tich >= 500 AND sp.dung_tich <= 800)";
        elseif ($dt === '800_1000') $dtSql[] = "(sp.dung_tich > 800 AND sp.dung_tich <= 1000)";
        elseif ($dt === 'tren_1000') $dtSql[] = "sp.dung_tich > 1000";
    }
    if (!empty($dtSql)) {
        $dieuKien[] = '(' . implode(' OR ', $dtSql) . ')';
    }
}

if (!empty($chonGia)) {
    $giaSql = [];
    foreach ($chonGia as $g) {
        if ($g === 'duoi_500k') $giaSql[] = "sp.gia_moi < 500000";
        elseif ($g === '500k_1m') $giaSql[] = "(sp.gia_moi >= 500000 AND sp.gia_moi <= 1000000)";
        elseif ($g === 'tren_1m') $giaSql[] = "sp.gia_moi > 1000000";
    }
    if (!empty($giaSql)) {
        $dieuKien[] = '(' . implode(' OR ', $giaSql) . ')';
    }
}

$whereClause = !empty($dieuKien) ? 'WHERE ' . implode(' AND ', $dieuKien) : '';

// Sắp xếp
$orderBy = 'sp.id DESC';
if ($sapXep === 'gia_tang') $orderBy = 'sp.gia_moi ASC';
elseif ($sapXep === 'gia_giam') $orderBy = 'sp.gia_moi DESC';
elseif ($sapXep === 'ten_az') $orderBy = 'sp.ten_san_pham ASC';

// Đếm tổng số sản phẩm
$sqlDem = "SELECT COUNT(*) AS tong FROM san_pham sp $whereClause";
$stmtDem = mysqli_prepare($conn, $sqlDem);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmtDem, $types, ...$params);
}
mysqli_stmt_execute($stmtDem);
$tongSanPham = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($stmtDem))['tong'];
$tongTrang = max(1, (int)ceil($tongSanPham / $gioiHan));
if ($trang > $tongTrang) {
    $trang = $tongTrang;
    $viTri = ($trang - 1) * $gioiHan;
}

// Lấy danh sách sản phẩm theo trang
$sqlSp = "SELECT sp.*, dm.ten_danh_muc
          FROM san_pham sp
          LEFT JOIN danh_muc dm ON sp.danh_muc_id = dm.id
          $whereClause
          ORDER BY $orderBy
          LIMIT ? OFFSET ?";
$stmtSp = mysqli_prepare($conn, $sqlSp);
$paramsSp = $params;
$paramsSp[] = $gioiHan;
$paramsSp[] = $viTri;
$typesSp = $types . 'ii';
mysqli_stmt_bind_param($stmtSp, $typesSp, ...$paramsSp);
mysqli_stmt_execute($stmtSp);
$resSp = mysqli_stmt_get_result($stmtSp);

$dsSanPham = [];
while ($row = mysqli_fetch_assoc($resSp)) {
    $dsSanPham[] = $row;
}

$dsMau = [
    ['ten' => 'Xanh Đậm', 'class' => 'mau-xanh-dam'],
    ['ten' => 'Xanh Ngọc', 'class' => 'mau-xanh-ngoc'],
    ['ten' => 'Hồng', 'class' => 'mau-hong'],
    ['ten' => 'Đen', 'class' => 'mau-den'],
    ['ten' => 'Đỏ', 'class' => 'mau-do'],
    ['ten' => 'Vàng', 'class' => 'mau-vang'],
];

// Hàm tạo URL giữ nguyên bộ lọc khi chuyển trang
function taoUrlTrang($soTrang) {
    $query = $_GET;
    $query['trang'] = $soTrang;
    return 'index.php?' . http_build_query($query);
}
?>

    <!-- ===== ĐƯỜNG DẪN ===== -->
    <div class="duong-dan">
        <a href="index.php">Trang chủ</a> /
        <a href="index.php">Sản phẩm</a> /
        <b>Sản phẩm giữ nhiệt</b>
    </div>

    <!-- ===== TIÊU ĐỀ + DANH MỤC CON ===== -->
    <div class="tieu-de-trang">
        <h1>SẢN PHẨM GIỮ NHIỆT</h1>

        <div class="danh-muc-con">
            <?php foreach ($dsDanhMuc as $dm): ?>
                <?php if ($dm['id'] <= 4): ?>
                    <a class="o-danh-muc <?php echo in_array((int)$dm['id'], $chonDanhMuc, true) ? 'dang-chon-dm' : ''; ?>"
                       href="index.php?danh_muc[]=<?php echo (int)$dm['id']; ?>">
                        <img src="<?php echo e($dm['hinh_anh']); ?>" alt="<?php echo e($dm['ten_danh_muc']); ?>">
                        <span><?php echo e($dm['ten_danh_muc']); ?></span>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ===== NỘI DUNG CHÍNH ===== -->
    <main>
        <div class="noi-dung">

            <!-- Khối trái: bộ lọc -->
            <div class="khoi-trai" id="khoi-trai">
                <form id="form-bo-loc" action="index.php" method="GET">
                    <?php if ($tuKhoaTim !== ''): ?>
                        <input type="hidden" name="tu_khoa" value="<?php echo e($tuKhoaTim); ?>">
                    <?php endif; ?>
                    <input type="hidden" name="sap_xep" id="input-sap-xep" value="<?php echo e($sapXep); ?>">

                    <div class="bo-loc">
                        <h3 class="tieu-de-loc">Màu sắc <span>(Thuộc tính)</span></h3>
                        <ul class="danh-sach-loc">
                            <?php foreach ($dsMau as $mau): ?>
                                <li>
                                    <label class="nhan-loc">
                                        <input type="checkbox" name="mau_sac[]" value="<?php echo e($mau['ten']); ?>"
                                               onchange="guiBoLoc()"
                                               <?php echo in_array($mau['ten'], $chonMau, true) ? 'checked' : ''; ?>>
                                        <span class="mau-sac <?php echo e($mau['class']); ?>"></span>
                                        <?php echo e($mau['ten']); ?>
                                    </label>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="bo-loc">
                        <h3 class="tieu-de-loc">Dung tích <span>(Thuộc tính)</span></h3>
                        <ul class="danh-sach-loc">
                            <li><label class="nhan-loc"><input type="checkbox" name="dung_tich[]" value="duoi_500" onchange="guiBoLoc()" <?php echo in_array('duoi_500', $chonDungTich, true) ? 'checked' : ''; ?>> Dưới 500ml</label></li>
                            <li><label class="nhan-loc"><input type="checkbox" name="dung_tich[]" value="500_800" onchange="guiBoLoc()" <?php echo in_array('500_800', $chonDungTich, true) ? 'checked' : ''; ?>> 500ml - 800ml</label></li>
                            <li><label class="nhan-loc"><input type="checkbox" name="dung_tich[]" value="800_1000" onchange="guiBoLoc()" <?php echo in_array('800_1000', $chonDungTich, true) ? 'checked' : ''; ?>> 800ml - 1 lít</label></li>
                            <li><label class="nhan-loc"><input type="checkbox" name="dung_tich[]" value="tren_1000" onchange="guiBoLoc()" <?php echo in_array('tren_1000', $chonDungTich, true) ? 'checked' : ''; ?>> Trên 1 lít</label></li>
                        </ul>
                    </div>

                    <div class="bo-loc">
                        <h3 class="tieu-de-loc">Danh mục</h3>
                        <ul class="danh-sach-loc">
                            <?php foreach ($dsDanhMuc as $dm): ?>
                                <li>
                                    <label class="nhan-loc">
                                        <input type="checkbox" name="danh_muc[]" value="<?php echo (int)$dm['id']; ?>"
                                               onchange="guiBoLoc()"
                                               <?php echo in_array((int)$dm['id'], $chonDanhMuc, true) ? 'checked' : ''; ?>>
                                        <?php echo e($dm['ten_danh_muc']); ?>
                                    </label>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="bo-loc">
                        <h3 class="tieu-de-loc">Giá</h3>
                        <ul class="danh-sach-loc">
                            <li><label class="nhan-loc"><input type="checkbox" name="gia[]" value="duoi_500k" onchange="guiBoLoc()" <?php echo in_array('duoi_500k', $chonGia, true) ? 'checked' : ''; ?>> Dưới 500.000đ</label></li>
                            <li><label class="nhan-loc"><input type="checkbox" name="gia[]" value="500k_1m" onchange="guiBoLoc()" <?php echo in_array('500k_1m', $chonGia, true) ? 'checked' : ''; ?>> 500.000đ - 1.000.000đ</label></li>
                            <li><label class="nhan-loc"><input type="checkbox" name="gia[]" value="tren_1m" onchange="guiBoLoc()" <?php echo in_array('tren_1m', $chonGia, true) ? 'checked' : ''; ?>> Trên 1.000.000đ</label></li>
                        </ul>
                    </div>

                    <button type="submit" class="nut-loc-ap-dung">Áp dụng bộ lọc</button>
                    <a href="index.php" class="nut-xoa-loc">Xóa tất cả bộ lọc</a>
                </form>
            </div>

            <!-- Khối phải: danh sách sản phẩm -->
            <div class="khoi-phai">

                <div class="thanh-cong-cu">
                    <div class="so-luong">
                        <b><?php echo $tongSanPham; ?></b> sản phẩm
                        <?php if ($tuKhoaTim !== ''): ?>
                            cho từ khóa "<b><?php echo e($tuKhoaTim); ?></b>"
                        <?php endif; ?>
                    </div>

                    <div class="cong-cu-phai">
                        <button type="button" class="nut-an-loc" id="nut-an-loc" onclick="anBoLoc()">Ẩn bộ lọc</button>
                        <span class="chu-thich">Sắp xếp:</span>
                        <button type="button" class="nut-sap-xep <?php echo $sapXep === 'moi_nhat' ? 'dang-chon-sx' : ''; ?>" onclick="sapXepTheo('moi_nhat')">Mới nhất</button>
                        <button type="button" class="nut-sap-xep <?php echo $sapXep === 'gia_tang' ? 'dang-chon-sx' : ''; ?>" onclick="sapXepTheo('gia_tang')">Giá tăng</button>
                        <button type="button" class="nut-sap-xep <?php echo $sapXep === 'gia_giam' ? 'dang-chon-sx' : ''; ?>" onclick="sapXepTheo('gia_giam')">Giá giảm</button>
                        <button type="button" class="nut-sap-xep <?php echo $sapXep === 'ten_az' ? 'dang-chon-sx' : ''; ?>" onclick="sapXepTheo('ten_az')">Tên A-Z</button>
                    </div>
                </div>

                <!-- Danh sách sản phẩm -->
                <div class="danh-sach-san-pham" id="danh-sach-san-pham">
                    <?php if (empty($dsSanPham)): ?>
                        <div class="khong-co-san-pham">
                            <p>Không tìm thấy sản phẩm nào phù hợp với bộ lọc của bạn.</p>
                            <a href="index.php" class="nut-chinh" style="margin-top: 10px;">Xem tất cả sản phẩm</a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($dsSanPham as $sp): ?>
                            <div class="san-pham">
                                <?php if ((int)$sp['phan_tram_giam'] > 0): ?>
                                    <div class="hang-nhan"><span class="nhan-giam">-<?php echo (int)$sp['phan_tram_giam']; ?>%</span></div>
                                <?php endif; ?>
                                <a class="anh-san-pham" href="chi-tiet-san-pham.php?id=<?php echo (int)$sp['id']; ?>">
                                    <img src="<?php echo e($sp['hinh_anh']); ?>" alt="<?php echo e($sp['ten_san_pham']); ?>">
                                </a>
                                <div class="thong-tin">
                                    <h3 class="ten-san-pham">
                                        <a href="chi-tiet-san-pham.php?id=<?php echo (int)$sp['id']; ?>">
                                            <?php echo e($sp['ten_san_pham']); ?>
                                        </a>
                                    </h3>
                                    <div class="gia">
                                        <b class="gia-moi"><?php echo formatTien($sp['gia_moi']); ?></b>
                                        <?php if ((int)$sp['gia_cu'] > (int)$sp['gia_moi']): ?>
                                            <i class="gia-cu"><?php echo formatTien($sp['gia_cu']); ?></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="uudai">
                                        <div class="uudai-o"><span class="nho">Giảm thêm</span><span class="lon">10%</span></div>
                                        <div class="uudai-o"><span class="nho">Ưu đãi</span><span class="lon">50%+</span></div>
                                        <div class="uudai-o"><span class="nho">Freeship</span><span class="lon">500K</span></div>
                                    </div>
                                    <a class="nut-them-gio-nhanh" href="gio-hang.php?hanh_dong=them&id=<?php echo (int)$sp['id']; ?>">
                                        + Thêm vào giỏ
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Phân trang -->
                <?php if ($tongTrang > 1): ?>
                    <div class="phan-trang">
                        <?php if ($trang > 1): ?>
                            <a class="trang" href="<?php echo e(taoUrlTrang($trang - 1)); ?>">&lt;</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $tongTrang; $i++): ?>
                            <a class="trang <?php echo $i === $trang ? 'trang-dang-chon' : ''; ?>"
                               href="<?php echo e(taoUrlTrang($i)); ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($trang < $tongTrang): ?>
                            <a class="trang" href="<?php echo e(taoUrlTrang($trang + 1)); ?>">&gt;</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>

        <!-- ===== MÔ TẢ CUỐI TRANG ===== -->
        <div class="mo-ta-danh-muc">
            <h2>Về sản phẩm giữ nhiệt Elmich</h2>
            <p>
                Elmich cung cấp bình giữ nhiệt, cốc giữ nhiệt và hộp cơm giữ nhiệt chính hãng với chất liệu
                inox 304 và inox 316 an toàn cho sức khỏe. Sản phẩm giữ nóng - lạnh từ 12 đến 24 giờ, phù hợp
                cho dân văn phòng, học sinh, sinh viên và người đi du lịch.
            </p>
            <p>
                Thiết kế nắp khóa chống rò rỉ, quai xách tiện lợi, dung tích từ 350ml đến 1.5 lít giúp bạn
                dễ dàng chọn được sản phẩm phù hợp với nhu cầu sử dụng hằng ngày.
            </p>
        </div>
    </main>

<?php include __DIR__ . '/includes/footer.php'; ?>
