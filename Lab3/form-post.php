<?php
require_once __DIR__ . '/functions/common.php';

$lab3PageTitle = 'Biểu mẫu POST | Lab 3';
$genders = ['1' => 'Nam', '2' => 'Nữ', '3' => 'Khác'];
$classes = ['LTW1' => 'Lập trình Web 1', 'CSDL' => 'Cơ sở dữ liệu', 'CTDL' => 'Cấu trúc dữ liệu'];
$isPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$errors = [];
$data = ['fullname' => '', 'age' => '', 'email' => '', 'gender' => '', 'mclass' => ''];

if ($isPost) {
    foreach ($data as $key => $_) {
        $raw = $_POST[$key] ?? '';
        $data[$key] = is_string($raw) ? trim($raw) : '';
    }

    $nameLength = function_exists('mb_strlen')
        ? mb_strlen($data['fullname'], 'UTF-8')
        : preg_match_all('/./us', $data['fullname']);
    if ($data['fullname'] === '') {
        $errors[] = 'Họ và tên không được để trống.';
    } elseif ($nameLength < 5) {
        $errors[] = 'Họ và tên phải có ít nhất 5 ký tự.';
    }

    $age = filter_var($data['age'], FILTER_VALIDATE_INT);
    if ($data['age'] === '' || $age === false || $age < 18 || $age > 60) {
        $errors[] = 'Tuổi phải là số nguyên từ 18 đến 60.';
    }

    if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ.';
    }
    if (!array_key_exists($data['gender'], $genders)) {
        $errors[] = 'Vui lòng chọn giới tính hợp lệ.';
    }
    if (!array_key_exists($data['mclass'], $classes)) {
        $errors[] = 'Vui lòng chọn lớp hợp lệ.';
    }
}

require __DIR__ . '/includes/header.php';
?>
<section class="intro-panel"><h1 class="page-title">Biểu mẫu POST</h1><p class="mb-0">Dữ liệu được gửi trong Request Body và được kiểm tra lại ở phía máy chủ.</p></section>
<form class="content-card shadow-sm p-3 mx-auto" style="max-width: 500px" method="post" action="form-post.php" novalidate>
    <div class="mb-3"><label class="form-label" for="fullname">Họ và tên <span class="required-mark">*</span></label><input class="form-control" id="fullname" name="fullname" type="text" required value="<?= lab3Escape($data['fullname']) ?>"></div>
    <div class="mb-3"><label class="form-label" for="age">Tuổi <span class="required-mark">*</span></label><input class="form-control" id="age" name="age" type="number" min="18" max="60" required value="<?= lab3Escape($data['age']) ?>"></div>
    <div class="mb-3"><label class="form-label" for="email">Email <span class="required-mark">*</span></label><input class="form-control" id="email" name="email" type="email" required value="<?= lab3Escape($data['email']) ?>"></div>
    <fieldset class="mb-3"><legend class="form-label fs-6">Giới tính <span class="required-mark">*</span></legend><?php foreach ($genders as $code => $label): ?><div class="form-check form-check-inline"><input class="form-check-input" id="gender-<?= lab3Escape($code) ?>" name="gender" type="radio" value="<?= lab3Escape($code) ?>" required <?= $data['gender'] === $code ? 'checked' : '' ?>><label class="form-check-label" for="gender-<?= lab3Escape($code) ?>"><?= lab3Escape($label) ?></label></div><?php endforeach; ?></fieldset>
    <div class="mb-3"><label class="form-label" for="mclass">Lớp <span class="required-mark">*</span></label><select class="form-select" id="mclass" name="mclass" required><option value="">-- Chọn lớp --</option><?php foreach ($classes as $code => $label): ?><option value="<?= lab3Escape($code) ?>" <?= $data['mclass'] === $code ? 'selected' : '' ?>><?= lab3Escape($label) ?></option><?php endforeach; ?></select></div>
    <div class="d-flex justify-content-center gap-3"><button class="btn btn-primary" type="submit">Gửi</button><button class="btn btn-secondary" type="reset">Làm lại</button></div>
</form>
<?php if ($isPost && $errors !== []): ?>
<div class="alert alert-danger mt-4" role="alert"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= lab3Escape($error) ?></li><?php endforeach; ?></ul></div>
<?php elseif ($isPost): ?>
<div class="card mt-4"><div class="card-header bg-dark text-white">Thông tin đã nhập</div><div class="card-body"><div class="table-responsive"><table class="table table-bordered mb-0"><tbody>
    <tr><th>Họ và tên</th><td><?= lab3Escape($data['fullname']) ?></td></tr>
    <tr><th>Tuổi</th><td><?= lab3Escape($data['age']) ?></td></tr>
    <tr><th>Email</th><td><?= lab3Escape($data['email']) ?></td></tr>
    <tr><th>Giới tính</th><td><?= lab3Escape($genders[$data['gender']]) ?></td></tr>
    <tr><th>Lớp</th><td><?= lab3Escape($classes[$data['mclass']]) ?></td></tr>
</tbody></table></div></div></div>
<?php endif; require __DIR__ . '/includes/footer.php'; ?>
