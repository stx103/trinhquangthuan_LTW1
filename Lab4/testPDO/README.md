# Lab 5 — PDO

Lab 5 sử dụng lại bảng students và lớp Student của Lab 4. Bật Apache và MySQL trong XAMPP. Nếu chưa có dữ liệu, nhập Lab4/database/trinhquangthuan_mydb1.sql bằng phpMyAdmin.

## Trang thực hành

- student_index_pdo.php — quản lý sinh viên bằng PDO, giữ giao diện Lab 4.
- testPDO/test-pdo1.php — kết nối MySQL, query và fetchAll.
- testPDO/test-pdo2.php — kiểm tra driver và truy vấn SQLite tại testPDO/data/student_db.sqlite.
- testPDO/test-pdo3.php — tìm theo họ tên bằng GET và LIKE.
- testPDO/test-pdo4.php — thêm, sửa, xóa và tìm sinh viên.
- testPDO/test-pdo5.php — thử kết nối SQL Server khi có driver pdo_sqlsrv và máy chủ SQL Server.

## Cấu trúc

- config/DatabasePDO.php tạo kết nối MySQL bằng phương thức static.
- dao/StudentDAOPDO.php truy vấn và ánh xạ kết quả vào Student.
- models/Student.php được dùng lại từ Lab 4.

## Nhận xét

MySQL và SQLite đều dùng PDO, statement, fetch và xử lý ngoại lệ. MySQL cần máy chủ, cổng và thông tin đăng nhập. SQLite dùng một tệp dữ liệu. SQL Server dùng DSN sqlsrv và cần driver tương ứng. Tham số vị trí dùng dấu ? theo thứ tự, còn tham số đặt tên dùng dạng :name. Bài sử dụng tham số đặt tên cho tìm kiếm và cập nhật dữ liệu.
