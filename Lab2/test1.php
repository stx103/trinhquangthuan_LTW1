<?php
$menus = ['Trang chủ', 'Tin tức', 'Liên hệ', 'Giới thiệu'];
$subjects = ['HTML', 'CSS', 'JavaScript', 'PHP', 'MySQL'];
$students = [
    ['id' => 'SV001', 'name' => 'Nguyễn Văn An', 'gender' => 'Nam', 'class' => 'CNTT1'],
    ['id' => 'SV002', 'name' => 'Trần Thị Bình', 'gender' => 'Nữ', 'class' => 'CNTT2'],
    ['id' => 'SV003', 'name' => 'Lê Minh Châu', 'gender' => 'Nữ', 'class' => 'CNTT1'],
    ['id' => 'SV004', 'name' => 'Phạm Quốc Dũng', 'gender' => 'Nam', 'class' => 'CNTT3'],
];
$faculties = ['Công nghệ thông tin', 'Quản trị kinh doanh', 'Kế toán', 'Ngôn ngữ Anh'];
$classes = ['A1' => 'CNTT1', 'A2' => 'CNTT2', 'A3' => 'CNTT3', 'A4' => 'CNTT4'];
$genders = ['Nam', 'Nữ', 'Khác'];
$hobbies = ['LT' => 'Lập trình', 'DS' => 'Đọc sách', 'AN' => 'Âm nhạc', 'DL' => 'Du lịch', 'TT' => 'Thể thao'];

$registration = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $registration = [
        'name' => trim((string) ($_POST['name'] ?? '')),
        'faculty' => (string) ($_POST['faculty'] ?? ''),
        'class' => (string) ($_POST['class'] ?? ''),
        'gender' => (string) ($_POST['gender'] ?? ''),
        'hobbies' => array_map('strval', (array) ($_POST['hobbies'] ?? [])),
    ];
}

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
    <title>Lab 2 - Mảng PHP và biểu mẫu</title>
    <link rel="stylesheet" href="../css/lab2-test1.css">
</head>
<body>
<header class="page-header">
    <div class="container">
        <h1>Lập trình web 1 - PHP &amp; MySQL - Lab 2</h1>
        <p>Thực hành mảng PHP, vòng lặp foreach và kết hợp HTML.</p>
    </div>
</header>

<main class="container">
    <!-- Menu được tạo từ mảng một chiều -->
    <nav class="menu" aria-label="Menu chính">
        <ul>
            <?php foreach ($menus as $menu): ?>
                <li><a href="#"><?= e($menu) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <!-- Danh sách môn học dùng mảng một chiều và count() -->
    <section class="lab-section s1" id="gioi-thieu">
        <h2>Danh sách môn học</h2>
        <p class="section-note">Duyệt mảng bằng foreach và hiển thị kết quả trong danh sách.</p>
        <ul class="subject-list">
            <?php foreach ($subjects as $subject): ?>
                <li><?= e($subject) ?></li>
            <?php endforeach; ?>
        </ul>
        <p class="total">Tổng số môn học: <strong><?= count($subjects) ?></strong></p>
        <p class="tip">Thử đổi thẻ <code>&lt;ul&gt;</code> thành <code>&lt;ol&gt;</code> để hiển thị danh sách có đánh số thứ tự.</p>
    </section>

    <!-- Bảng sinh viên dùng mảng nhiều chiều -->
    <section class="lab-section s2" id="tin-tuc">
        <h2>Danh sách sinh viên</h2>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr><th>STT</th><th>Mã sinh viên</th><th>Họ và tên</th><th>Giới tính</th><th>Lớp</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $index => $student): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= e($student['id']) ?></td>
                            <td><?= e($student['name']) ?></td>
                            <td><?= e($student['gender']) ?></td>
                            <td><?= e($student['class']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Form đăng ký dùng mảng chỉ số và mảng kết hợp -->
    <section class="lab-section s3" id="lien-he">
        <h2>Đăng ký thông tin sinh viên</h2>
        <p class="section-note">Các lựa chọn khoa, lớp, giới tính và sở thích được tạo bằng foreach.</p>

        <?php if ($registration !== null): ?>
            <?php $selectedHobbies = array_values(array_intersect($registration['hobbies'], array_keys($hobbies))); ?>
            <div class="success" role="status">
                <strong>Thông tin đã nhập</strong>
                <p>Họ tên: <?= e($registration['name'] ?: 'Chưa nhập') ?></p>
                <p>Khoa: <?= e($registration['faculty']) ?> · Lớp: <?= e($classes[$registration['class']] ?? '') ?> · Giới tính: <?= e($registration['gender']) ?></p>
                <?php if ($selectedHobbies): ?>
                    <p>Sở thích: <?= e(implode(', ', array_map(fn($key) => $hobbies[$key], $selectedHobbies))) ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form action="#lien-he" method="post">
            <div class="form-grid">
                <div class="field full">
                    <label for="name">Họ và tên</label>
                    <input id="name" name="name" type="text" placeholder="Nhập họ và tên" value="<?= e($registration['name'] ?? '') ?>" required>
                </div>
                <div class="field">
                    <label for="faculty">Khoa</label>
                    <select id="faculty" name="faculty" required>
                        <option value="">Chọn khoa</option>
                        <?php foreach ($faculties as $faculty): ?>
                            <option value="<?= e($faculty) ?>" <?= (($registration['faculty'] ?? '') === $faculty) ? 'selected' : '' ?>><?= e($faculty) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="class">Lớp</label>
                    <select id="class" name="class" required>
                        <option value="">Chọn lớp</option>
                        <?php foreach ($classes as $key => $class): ?>
                            <option value="<?= e($key) ?>" <?= (($registration['class'] ?? '') === $key) ? 'selected' : '' ?>><?= e($class) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <fieldset class="field full">
                    <legend>Giới tính</legend>
                    <div class="choices">
                        <?php foreach ($genders as $gender): ?>
                            <label><input type="radio" name="gender" value="<?= e($gender) ?>" <?= (($registration['gender'] ?? '') === $gender) ? 'checked' : '' ?> required> <?= e($gender) ?></label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <fieldset class="field full">
                    <legend>Sở thích</legend>
                    <div class="choices">
                        <?php foreach ($hobbies as $key => $hobby): ?>
                            <label><input type="checkbox" name="hobbies[]" value="<?= e($key) ?>" <?= in_array($key, $registration['hobbies'] ?? [], true) ? 'checked' : '' ?>> <?= e($hobby) ?></label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
            </div>
            <div class="buttons">
                <button class="button button-primary" type="submit">Đăng ký</button>
                <button class="button button-secondary" type="reset">Làm mới</button>
            </div>
        </form>
    </section>
</main>

<footer class="page-footer">Bài thực hành Lab 2 · PHP &amp; MySQL</footer>
</body>
</html>
