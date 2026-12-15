# Lab 4 — MySQLi hướng đối tượng

## Khởi động và thiết lập CSDL

1. Mở XAMPP Control Panel, Start **Apache** và **MySQL**.
2. Mở `http://localhost/phpmyadmin`, chọn **Import**, nạp `database/trinhquangthuan_mydb1.sql`.
3. Mở `http://localhost/TrinhQuangThuan_2124110106_LTW1/Lab4/student_index.php`.

Tên database đang cấu hình trong `config/Database.php`: `trinhquangthuan_mydb1`; host `localhost`, port `3306`, user `root`, mật khẩu mặc định rỗng. Nếu MySQL của bạn dùng mật khẩu/port khác, sửa các thuộc tính trong lớp `Database`.

## Các phần đã làm

- Database SQL tạo bảng `students`, bảng `courses`, dữ liệu mẫu và thể hiện các lệnh CREATE/INSERT/SELECT/UPDATE/DELETE. Import file này tạo lại cấu trúc và thêm mẫu nếu chưa có các mã đó.
- `config/Database.php`: kết nối MySQLi, đặt charset `utf8mb4`.
- `models/Student.php`: model sinh viên.
- `dao/StudentDAO.php`: `getAll`, `getById`, `insert`, `update`, `delete`; truy vấn có tham số dùng prepared statement.
- `student_index.php`, `student_detail.php`, `student_add.php`, `student_edit.php`, `student_delete.php`: danh sách, chi tiết, thêm, sửa, xóa. Form kiểm tra các trường bắt buộc; thao tác xóa yêu cầu xác nhận JavaScript và gửi POST.
- `student_index_pdo.php`: cùng danh sách được truy vấn bằng DAO PDO để đối chiếu cách thay driver ở Lab 5.
- `courses.php`: truy vấn và hiển thị học phần.

## Câu hỏi README

1. **MySQL và phpMyAdmin:** MySQL là hệ quản trị cơ sở dữ liệu/server lưu trữ và truy vấn dữ liệu; phpMyAdmin là ứng dụng web giao diện đồ họa để quản lý MySQL.
2. **Database, Table, Record, Field:** database chứa các bảng; table tổ chức dữ liệu cùng cấu trúc; record là một hàng/bản ghi; field là một cột/trường.
3. **PRIMARY KEY, AUTO_INCREMENT, UNIQUE:** khóa chính định danh duy nhất một hàng và không rỗng; AUTO_INCREMENT tự tăng số ID; UNIQUE ngăn giá trị trùng trong cột (trừ một số khác biệt theo hệ CSDL với NULL).
4. **MySQLi Procedural và Object-Oriented:** Procedural gọi hàm như `mysqli_query($conn, ...)`; hướng đối tượng gọi phương thức trên kết nối như `$conn->query(...)`. Cả hai hỗ trợ prepared statements.
5. **`fetch_assoc()` và `fetch_all()`:** `fetch_assoc()` đọc một hàng dạng mảng kết hợp mỗi lần gọi; `fetch_all()` đọc toàn bộ hàng còn lại một lượt.
6. **Export/Import:** Export tạo bản sao lưu/di chuyển cấu trúc và dữ liệu ra file SQL; Import phục hồi hoặc dựng lại chúng trong database.

Phần Lab 5 dùng PDO nằm tại thư mục `../TestPDO/`.
