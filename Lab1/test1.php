<?php
$fullName = 'Trinh Quang Thuan';
$studentId = '2124110106';
$phone = '0900000000';
$birthDate = '01/01/2000';

const HOST = 'localhost';
const DATABASE = 'ltw1_demo';
const USERNAME = 'root';
const PASSWORD = '';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lab 1 - Câu 1 | PHP cơ bản</title>
    <link rel="stylesheet" href="../css/lab1-test1.css">
</head>
<body>
<main>
    <div class="eyebrow">Lập trình web 1 · Lab 1</div>
    <h1>Câu 1 · Biến, hằng số và chuỗi</h1>
    <p class="intro">Thông tin được lưu trong biến và hằng số PHP rồi in ra bằng <code>echo</code>.</p>

    <section class="card">
        <h2>Thông tin sinh viên</h2>
        <div class="grid">
            <div class="item"><strong>Họ tên (echo trực tiếp)</strong><?= e($fullName) ?></div>
            <div class="item"><strong>Mã số sinh viên</strong><?= e($studentId) ?></div>
            <div class="item"><strong>Ngày sinh</strong><?= e($birthDate) ?></div>
        </div>
    </section>

    <section class="card">
        <h2>Giá trị của các biến</h2>
        <div class="grid">
            <?php foreach (['Họ tên' => $fullName, 'Mã số sinh viên' => $studentId, 'Số điện thoại' => $phone, 'Ngày sinh' => $birthDate] as $label => $value): ?>
                <div class="item"><strong><?= e($label) ?></strong><?= e($value) ?></div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="card">
        <h2>Hằng số kết nối cơ sở dữ liệu</h2>
        <div class="grid">
            <div class="item"><strong>HOST</strong><?= HOST ?></div>
            <div class="item"><strong>DATABASE</strong><?= DATABASE ?></div>
            <div class="item"><strong>USERNAME</strong><?= USERNAME ?></div>
            <div class="item"><strong>PASSWORD</strong><?= PASSWORD === '' ? '(chuỗi rỗng)' : e(PASSWORD) ?></div>
        </div>
    </section>

    <section class="card">
        <h2>Nháy kép và nháy đơn</h2>
        <?php $greeting = 'Xin chào'; ?>
        <p>Nháy kép nội suy biến: <code><?= e("$greeting, $fullName") ?></code></p>
        <p>Nháy đơn giữ nguyên ký tự <code>$</code>: <code><?= e('$greeting, $fullName') ?></code></p>
    </section>

    <?php // Comment một dòng: ghi chú cho đoạn lệnh bên dưới. ?>
    <?php /* Comment nhiều dòng có thể dùng để mô tả một khối mã dài hơn. */ ?>
    <footer><a href="../Lab2/test1.php">Tiếp tục đến Lab 2 →</a></footer>
</main>
</body>
</html>
