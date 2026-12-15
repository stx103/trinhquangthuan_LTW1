# Lab 5 — PDO

Chạy Apache và MySQL từ XAMPP. Nạp `Lab4/database/trinhquangthuan_mydb1.sql` qua `http://localhost/phpmyadmin` → Import. Các file Lab 5 dùng chung database, model Student và cấu hình PDO.

## Trang thực hành

- `test-pdo1.php`: kết nối MySQL, truy vấn danh sách bằng `query()`/`fetchAll(PDO::FETCH_ASSOC)` và giải phóng statement/kết nối trong `finally`.
- `test-pdo2.php`: xem `PDO::getAvailableDrivers()`, tạo SQLite DB ở `data/student_db.sqlite`, tạo bảng và 5 bản ghi mẫu, sau đó truy vấn.
- `test-pdo3.php`: tìm theo tên bằng GET, `LIKE` và named parameter; kết quả ánh xạ thành các đối tượng `Student`. Bỏ trống từ khóa để xem toàn bộ.
- `test-pdo4.php`: CRUD sinh viên bằng PDO và named parameters, gồm tìm kiếm, thêm, sửa, xóa và thông báo kết quả.
- `test-pdo5.php`: form cấu hình kết nối SQL Server; kết nối khi PHP đã cài driver `pdo_sqlsrv` và có SQL Server được cấu hình.
- `../config/DatabasePDO.php`, `../dao/StudentDAOPDO.php`: lớp kết nối PDO tĩnh và DAO có `getAll`, `getById`, `search`, `insert`, `update`, `delete`.
- `../Lab4/student_index_pdo.php`: danh sách của cùng project Lab4 dùng DAO PDO thay cho MySQLi.

## MySQL và SQLite với PDO

Hai loại CSDL dùng chung cách tạo đối tượng `PDO`, đặt `PDO::ATTR_ERRMODE` là `PDO::ERRMODE_EXCEPTION`, chuẩn bị/thực thi statement và đọc kết quả bằng `fetch`/`fetchAll`. PDO chuẩn hóa API truy vấn và hỗ trợ placeholder.

Khác nhau chủ yếu ở DSN và cách vận hành: MySQL cần host, port, database, user/password và MySQL Server đang chạy; SQLite trỏ tới một file, không cần server/user/password. Thông tin MySQL nằm trong `DatabasePDO.php`; sửa tại đó nếu máy dùng thiết lập khác.

## PDO drivers và SQL Server

`PDO::getAvailableDrivers()` liệt kê driver đã bật. Trong XAMPP, bật `pdo_mysql` và `pdo_sqlite` trong `php.ini` nếu đang tắt, sau đó restart Apache. SQL Server cần Microsoft Drivers for PHP for SQL Server tương thích với PHP, bật `pdo_sqlsrv`, cấu hình SQL Server/Database và kiểm tra kết nối/quyền đăng nhập. DSN dùng dạng `sqlsrv:Server=localhost;Database=ten_database`.

SQLite được tạo tự động khi mở `test-pdo2.php`; file này nằm trong `data/` và được thêm 5 sinh viên mẫu khi chạy lần đầu.
