ENGLISH HUB - Website bán khóa học tiếng Anh
PHP thuần + MySQL (PDO), HTML/CSS, không Bootstrap, không framework.

YÊU CẦU
- WampServer đã bật Apache và MySQL; PHP 7.4 trở lên, bật pdo_mysql.
- MySQL/MariaDB.

CÀI ĐẶT
1. Giải nén thư mục ENGLISH_COURSE vào C:\wamp64\www\
   Đường dẫn dự án: C:\wamp64\www\ENGLISH_COURSE
2. Mở http://localhost/phpmyadmin, chọn Import rồi chọn file database.sql
   (file SQL tự tạo database english_course, 5 bảng và dữ liệu mẫu).
3. Nếu MySQL không dùng root hoặc có mật khẩu, sửa database.php.
4. Truy cập http://localhost/ENGLISH_COURSE/
5. Trang quản trị: http://localhost/ENGLISH_COURSE/admin/

TÀI KHOẢN DEMO
Quản trị: admin@english.vn / Admin@123
Học viên: student@english.vn / Hocvien@123

KIỂM TRA
- Đăng nhập học viên, tìm khóa học, xem chi tiết, thêm/xóa giỏ hàng,
  đăng ký khóa học, xem đơn hàng đang chờ xác nhận.
- Đăng nhập quản trị, vào Đơn hàng, mở chi tiết, cập nhật Đã xác nhận.
- Học viên đăng nhập lại, xem trạng thái đơn hàng mới.
- Kiểm tra thêm/sửa/xóa danh mục, khóa học và học viên.
- Nếu có đơn hàng tham chiếu, không xóa học viên/khóa học; ẩn khóa học
  thay cho xóa. Không xóa danh mục còn khóa học.
- Chỉ xử lý đơn đang chờ xác nhận; đơn đã hủy mới được xóa.

DATABASE (5 bảng)
categories (1) --- (n) courses
users (1) --- (n) orders
orders (1) --- (n) order_details
courses (1) --- (n) order_details
Học phí và tên khóa học được lưu tại thời điểm đặt đơn.

LƯU Ý
- Dự án mô phỏng bán khóa học, không tích hợp cổng thanh toán thực tế
  hoặc chức năng học video/bài kiểm tra. Quản trị xác nhận đơn thủ công.
- File database.sql không xóa dữ liệu cũ; mẫu được thêm bằng INSERT IGNORE.
  Nên cài vào database mới để trải nghiệm đủ dữ liệu demo.
- Đây là dự án học tập chạy local: đổi tài khoản demo và cấu hình DB
  nếu triển khai ra Internet; kiểm tra thêm bảo mật trước khi triển khai.
