# Website Bán Sản Phẩm Giữ Nhiệt Elmich (BTL Nhóm 2)

Bài tập lớn môn Phát triển ứng dụng Web xây dựng bằng **HTML / CSS / JS thuần + PHP (`mysqli`) + MySQL (Laragon)**.

## Chức năng chính
- **Trang khách hàng**
  - Xem danh sách sản phẩm giữ nhiệt, lọc theo màu sắc, danh mục, dung tích, khoảng giá, sắp xếp, tìm kiếm từ khóa và phân trang (`index.php`).
  - Xem chi tiết sản phẩm (`chi-tiet-san-pham.php`).
  - Đăng ký, đăng nhập, đăng xuất và xem lịch sử đơn hàng (`dang-ky.php`, `dang-nhap.php`, `dang-xuat.php`, `tai-khoan.php`).
  - Giỏ hàng và đặt hàng (`gio-hang.php`, `thanh-toan.php`).
  - Thanh toán **COD** hoặc **Chuyển khoản ngân hàng (mã QR)**: khi khách chọn chuyển khoản sẽ hiện mã QR; sau khi đặt hàng, trang tự động kiểm tra trạng thái đơn mỗi 3 giây qua `check-don.php` — khi Admin duyệt đơn (`Đang giao` / `Hoàn thành`), màn hình khách tự đổi sang **`Bạn đã thanh toán thành công!`**.
  - Trang giới thiệu & gửi liên hệ (`gioi-thieu.php`, `lien-he.php`).
- **Trang quản trị (`admin/`)**
  - Tổng quan thống kê (`tongquan.php`).
  - Quản lý danh mục (`danhmuc.php`), sản phẩm (`sanpham.php`), tài khoản (`taikhoan.php`), đơn hàng (`donhang.php`, `chitietdonhang.php`), liên hệ (`lienhe.php`).

## Cấu trúc thư mục
- `index.php`: trang chủ danh sách sản phẩm & bộ lọc.
- `connect.php`: kết nối MySQL (`elmich_db`).
- `database.sql`: cấu trúc 6 bảng và dữ liệu mẫu (kèm 12 ảnh sản phẩm thật).
- `check-don.php`: trả về trạng thái đơn hàng từ MySQL cho trang thanh toán.
- `thanh-toan.php`: đặt hàng, hiển thị mã QR chuyển khoản và tự cập nhật khi Admin xác nhận.
- `includes/`: `header.php`, `footer.php`, `functions.php`.
- `admin/`: các trang quản trị.
- `assets/`: logo, 12 ảnh sản phẩm thật và `qr-thanh-toan.png`.
- `style.css`, `script.js`: giao diện và tương tác cơ bản.

## Cách cài đặt và chạy bằng Laragon
1. **Lấy code** về thư mục `C:\laragon\www\`:
   ```bash
   git clone https://github.com/ngocthang842/Web.git
   ```
   *(nếu đã clone sẵn thì vào thư mục `Web` chạy `git pull origin main`)*
2. **Bật Laragon** (Start All: Apache + MySQL).
3. **Import database**:
   - Mở `http://localhost/phpmyadmin/` (Username: `root`, Password: để trống).
   - Chọn **Import** → chọn file `Web/database.sql` → bấm **Import**.
4. **Cấu hình kết nối** (mặc định đã khớp với Laragon):
   - File `connect.php`: `localhost` / `root` / mật khẩu rỗng / database `elmich_db`.
5. **Mở trên trình duyệt**:
   - Trang khách: `http://localhost/Web/index.php`
   - Trang Admin: `http://localhost/Web/admin/index.php`

## Tài khoản mẫu
- **Admin**: `admin` / `123456`
- **Khách hàng**: `khachhang` / `123456`

## Cách demo thanh toán QR
1. Mở trang khách, thêm sản phẩm vào giỏ → vào **Thanh toán** → chọn **Chuyển khoản ngân hàng** → bấm **Xác nhận đặt hàng**.
2. Mở trang **Admin → Đơn hàng**, đổi trạng thái đơn vừa đặt sang **Đang giao** hoặc **Hoàn thành** rồi lưu.
3. Quay lại trang khách (không cần F5), sau tối đa 3 giây dòng trạng thái sẽ tự đổi sang **`Bạn đã thanh toán thành công!`**.
