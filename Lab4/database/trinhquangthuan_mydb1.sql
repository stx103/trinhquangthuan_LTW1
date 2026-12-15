CREATE DATABASE IF NOT EXISTS trinhquangthuan_mydb1 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE trinhquangthuan_mydb1;

CREATE TABLE IF NOT EXISTS students (
    id INT(11) NOT NULL AUTO_INCREMENT,
    studentcode VARCHAR(20) NOT NULL UNIQUE,
    fullname VARCHAR(100) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    gender VARCHAR(10) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO students (studentcode, fullname, phone, gender) VALUES
('SV001', 'Nguyễn Văn An', '0901234561', 'Nam'),
('SV002', 'Trần Thị Bình', '0901234562', 'Nữ'),
('SV003', 'Lê Văn Minh', '0901234563', 'Nam'),
('SV004', 'Phạm Thị Lan', '0901234564', 'Nữ'),
('SV005', 'Hoàng Văn Nam', '0901234565', 'Nam');

CREATE TABLE IF NOT EXISTS courses (
    id INT NOT NULL AUTO_INCREMENT,
    course_code VARCHAR(20) NOT NULL UNIQUE,
    course_name VARCHAR(100) NOT NULL,
    credits INT NOT NULL,
    tuition_fee DECIMAL(10,0) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO courses (course_code, course_name, credits, tuition_fee) VALUES
('PHP101', 'PHP MySQL', 3, 2700000),
('WEB201', 'Thiết kế Web', 2, 1800000),
('DB301', 'Cơ sở dữ liệu', 3, 2200000),
('JAVA101', 'Lập trình Java', 4, 3000000),
('NET201', '.NET C#', 3, 2800000);
