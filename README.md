# LTW1 PHP Lab Project

Project mới cho Lab 1 và Lab 2, lưu trong `D:\xampp\htdocs` trên ổ D. Các trang dùng PHP thuần; trang cửa hàng dùng Bootstrap 5 từ CDN.

## Cấu trúc

```text
TrinhQuangThuan_2124110106_LTW1/
├── index.php
├── Lab1/
│   ├── test1.php
│   ├── test2.php
│   └── test3.php
├── Lab2/
│   ├── test1.php
│   └── test2.php
├── css/
│   ├── lab1-test1.css
│   ├── lab1-test2.css
│   ├── lab1-test3.css
│   ├── lab2-test1.css
│   └── lab2-test2.css
└── images/
    └── default-product.svg
```

## Chạy bài

Khởi động Apache trong XAMPP Control Panel, sau đó mở `http://localhost/TrinhQuangThuan_2124110106_LTW1/` hoặc lần lượt:

- `http://localhost/TrinhQuangThuan_2124110106_LTW1/Lab1/test1.php`
- `http://localhost/TrinhQuangThuan_2124110106_LTW1/Lab1/test2.php`
- `http://localhost/TrinhQuangThuan_2124110106_LTW1/Lab1/test3.php`
- `http://localhost/TrinhQuangThuan_2124110106_LTW1/Lab2/test1.php`
- `http://localhost/TrinhQuangThuan_2124110106_LTW1/Lab2/test2.php`

Trang Lab 2 `test2.php` cần kết nối Internet để tải Bootstrap 5 từ CDN.

## Thông tin sinh viên mẫu

Trang Lab 1 `test1.php` sử dụng tên Trinh Quang Thuan và MSSV 2124110106, lấy từ tài liệu có sẵn trên máy. Hãy sửa các giá trị trong file nếu thông tin cần nộp khác.

## Phần nộp bổ sung theo phiếu bài

Lab 1 yêu cầu tự hoàn thành các bài tập PHP trên W3Schools, chụp màn hình trang xác nhận/điểm số có tên và MSSV rồi chèn vào `HoTenKhongDau_Lab1.docx`. Ảnh xác nhận cần được chụp sau khi bài tập đã hoàn thành trên tài khoản/trình duyệt của sinh viên.

Phiếu Lab 1 và Lab 2 cũng hướng dẫn commit và push lên repository GitHub của sinh viên. Project này chưa được gắn với remote GitHub.
# Các bài thực hành LTW1

Mở `http://localhost/TrinhQuangThuan_2124110106_LTW1/` khi Apache của XAMPP đang chạy để vào trang chọn Lab.

- Lab 1: `Lab1/`
- Lab 2: `Lab2/`
- Lab 3 (A–F): [`Lab3/README.md`](Lab3/README.md)
- Lab 4 MySQLi: [`Lab4/README.md`](Lab4/README.md)
- Lab 5 PDO: [`TestPDO/README.md`](TestPDO/README.md)

## Chuẩn bị database cho Lab 4 và Lab 5

Trong XAMPP Control Panel, Start Apache và MySQL. Mở `http://localhost/phpmyadmin`, chọn Import và nạp `Lab4/database/trinhquangthuan_mydb1.sql`. Cấu hình mặc định trong project là MySQL `localhost:3306`, user `root`, mật khẩu rỗng. Sửa `Lab4/config/Database.php` và `config/DatabasePDO.php` nếu cấu hình máy khác.
