<?php
require_once __DIR__ . '/functions/common.php';
$lab3PageTitle = 'Biểu mẫu GET | Lab 3';
$submitted = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && isset($_GET['fullname']);
$value = static function (string $key): string {
    $raw = $_GET[$key] ?? '';
    return is_string($raw) ? $raw : '';
};
$genders = ['1'=>'Nam','2'=>'Nữ','3'=>'Khác'];
$classes = ['LTW1'=>'Lập trình Web 1','CSDL'=>'Cơ sở dữ liệu','CTDL'=>'Cấu trúc dữ liệu'];
require __DIR__ . '/includes/header.php';
?>
<section class="intro-panel mb-4"><h1 class="page-title">Biểu mẫu GET</h1><p class="mb-0">Nhập thông tin và gửi biểu mẫu để xem dữ liệu nhận được từ URL.</p></section>
<form class="content-card mb-4 shadow-sm p-3 mx-auto" style="max-width: 500px" method="get" action="form-get.php">
    <div class="mb-3"><label class="form-label" for="fullname">Họ và tên <span class="required-mark">*</span></label><input class="form-control" id="fullname" name="fullname" type="text" required value="<?= lab3Escape($value('fullname')) ?>"></div>
    <div class="mb-3"><label class="form-label" for="age">Tuổi <span class="required-mark">*</span></label><input class="form-control" id="age" name="age" type="number" min="1" max="120" required value="<?= lab3Escape($value('age')) ?>"></div>
    <div class="mb-3"><label class="form-label" for="email">Email <span class="required-mark">*</span></label><input class="form-control" id="email" name="email" type="email" required value="<?= lab3Escape($value('email')) ?>"></div>
    <fieldset class="mb-3"><legend class="form-label fs-6">Giới tính <span class="required-mark">*</span></legend><?php foreach ($genders as $code=>$label): ?><div class="form-check form-check-inline"><input class="form-check-input" id="gender-<?= lab3Escape($code) ?>" name="gender" type="radio" value="<?= lab3Escape($code) ?>" required <?= $value('gender') === $code ? 'checked' : '' ?>><label class="form-check-label" for="gender-<?= lab3Escape($code) ?>"><?= lab3Escape($label) ?></label></div><?php endforeach; ?></fieldset>
    <div class="mb-3"><label class="form-label" for="mclass">Lớp học <span class="required-mark">*</span></label><select class="form-select" id="mclass" name="mclass" required><option value="">-- Chọn lớp --</option><?php foreach ($classes as $code=>$label): ?><option value="<?= lab3Escape($code) ?>" <?= $value('mclass') === $code ? 'selected' : '' ?>><?= lab3Escape($label) ?></option><?php endforeach; ?></select></div>
    <button class="btn btn-primary" type="submit">Gửi thông tin</button> <button class="btn btn-outline-secondary" type="reset">Nhập lại</button>
</form>
<?php if ($submitted): $gender = $genders[$value('gender')] ?? 'Chưa chọn'; $class = $classes[$value('mclass')] ?? 'Chưa chọn'; ?>
<section class="card mt-4"><div class="card-header bg-dark text-white">Thông tin đã nhập</div><div class="card-body"><div class="table-responsive"><table class="table table-bordered mb-0"><tbody><tr><th>Họ và tên</th><td><?= lab3Escape($value('fullname')) ?></td></tr><tr><th>Tuổi</th><td><?= lab3Escape($value('age')) ?></td></tr><tr><th>Email</th><td><?= lab3Escape($value('email')) ?></td></tr><tr><th>Giới tính</th><td><?= lab3Escape($gender) ?></td></tr><tr><th>Lớp</th><td><?= lab3Escape($class) ?></td></tr></tbody></table></div></div></section>
<?php endif; require __DIR__ . '/includes/footer.php'; ?>
