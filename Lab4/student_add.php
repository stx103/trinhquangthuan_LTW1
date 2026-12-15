<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/dao/StudentDAO.php';
$pageTitle = 'Thêm sinh viên | Lab 4';
$values = ['studentCode' => '', 'fullName' => '', 'phone' => '', 'gender' => 'Nam']; $error = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    foreach ($values as $key => $_) { $raw = $_POST[$key] ?? ''; $values[$key] = is_string($raw) ? trim($raw) : ''; }
    if ($values['studentCode'] === '' || $values['fullName'] === '' || !in_array($values['gender'], ['Nam', 'Nữ'], true)) $error = 'Vui lòng nhập mã, họ tên và chọn giới tính hợp lệ.';
    else {
        try { $dao = new StudentDAO(); $dao->insert(new Student($values['studentCode'], $values['fullName'], $values['phone'] !== '' ? $values['phone'] : null, $values['gender'])); $dao->close(); $_SESSION['lab4_message'] = 'Thêm sinh viên thành công.'; header('Location: student_index.php'); exit; }
        catch (Throwable $e) { if (isset($dao)) $dao->close(); $error = str_contains($e->getMessage(), 'Duplicate') ? 'Mã sinh viên đã tồn tại.' : 'Không thể thêm sinh viên: ' . $e->getMessage(); }
    }
}
require __DIR__ . '/includes/header.php';
?>
<h1 class="h3 lab4-title mb-3">Thêm sinh viên</h1>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form method="post" class="card lab4-card"><div class="card-body"><div class="mb-3"><label class="form-label" for="studentCode">Mã sinh viên</label><input class="form-control" id="studentCode" name="studentCode" maxlength="20" required value="<?= htmlspecialchars($values['studentCode'], ENT_QUOTES, 'UTF-8') ?>"></div><div class="mb-3"><label class="form-label" for="fullName">Họ và tên</label><input class="form-control" id="fullName" name="fullName" maxlength="100" required value="<?= htmlspecialchars($values['fullName'], ENT_QUOTES, 'UTF-8') ?>"></div><div class="mb-3"><label class="form-label" for="phone">Số điện thoại</label><input class="form-control" id="phone" name="phone" maxlength="20" value="<?= htmlspecialchars($values['phone'], ENT_QUOTES, 'UTF-8') ?>"></div><fieldset class="mb-3"><legend class="form-label fs-6">Giới tính</legend><?php foreach (['Nam','Nữ'] as $gender): ?><div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="gender" id="gender-<?= $gender === 'Nam' ? 'm' : 'f' ?>" value="<?= $gender ?>" <?= $values['gender'] === $gender ? 'checked' : '' ?>><label class="form-check-label" for="gender-<?= $gender === 'Nam' ? 'm' : 'f' ?>"><?= $gender ?></label></div><?php endforeach; ?></fieldset><button class="btn btn-primary">Lưu</button> <a href="student_index.php" class="btn btn-secondary">Quay lại</a></div></form>
<?php require __DIR__ . '/includes/footer.php'; ?>
