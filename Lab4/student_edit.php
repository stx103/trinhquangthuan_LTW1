<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/dao/StudentDAO.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: (filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0);
$pageTitle = 'Cập nhật sinh viên | Lab 4'; $error = ''; $student = null;
try { $dao = new StudentDAO(); if ($id > 0) $student = $dao->getById($id); }
catch (Throwable $e) { $error = $e->getMessage(); }
if ($student && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $code = is_string($_POST['studentCode'] ?? null) ? trim($_POST['studentCode']) : '';
    $name = is_string($_POST['fullName'] ?? null) ? trim($_POST['fullName']) : '';
    $phone = is_string($_POST['phone'] ?? null) ? trim($_POST['phone']) : '';
    $gender = is_string($_POST['gender'] ?? null) ? $_POST['gender'] : '';
    $student->studentCode = $code; $student->fullName = $name; $student->phone = $phone !== '' ? $phone : null; $student->gender = $gender;
    if ($code === '' || $name === '' || !in_array($gender, ['Nam','Nữ'], true)) $error = 'Mã sinh viên, họ tên và giới tính hợp lệ là bắt buộc.';
    else { try { $dao->update($student); $dao->close(); $_SESSION['lab4_message'] = 'Cập nhật sinh viên thành công.'; header('Location: student_index.php'); exit; } catch (Throwable $e) { $error = str_contains($e->getMessage(), 'Duplicate') ? 'Mã sinh viên đã được sử dụng.' : 'Không thể cập nhật: ' . $e->getMessage(); } }
}
if (isset($dao)) $dao->close();
require __DIR__ . '/includes/header.php';
?>
<h1 class="h3 lab4-title mb-3">Cập nhật sinh viên</h1>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<?php if (!$student): ?><div class="alert alert-warning">Không tìm thấy sinh viên cần sửa.</div><a class="btn btn-secondary" href="student_index.php">Quay lại</a><?php else: ?><form method="post" class="card lab4-card"><div class="card-body"><input type="hidden" name="id" value="<?= $student->id ?>"><div class="mb-3"><label class="form-label" for="studentCode">Mã sinh viên</label><input class="form-control" id="studentCode" name="studentCode" required value="<?= htmlspecialchars($student->studentCode, ENT_QUOTES, 'UTF-8') ?>"></div><div class="mb-3"><label class="form-label" for="fullName">Họ và tên</label><input class="form-control" id="fullName" name="fullName" required value="<?= htmlspecialchars($student->fullName, ENT_QUOTES, 'UTF-8') ?>"></div><div class="mb-3"><label class="form-label" for="phone">Số điện thoại</label><input class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($student->phone ?? '', ENT_QUOTES, 'UTF-8') ?>"></div><fieldset class="mb-3"><legend class="form-label fs-6">Giới tính</legend><?php foreach (['Nam','Nữ'] as $gender): ?><div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="gender" id="gender-<?= $gender === 'Nam' ? 'm' : 'f' ?>" value="<?= $gender ?>" <?= $student->gender === $gender ? 'checked' : '' ?>><label class="form-check-label" for="gender-<?= $gender === 'Nam' ? 'm' : 'f' ?>"><?= $gender ?></label></div><?php endforeach; ?></fieldset><button class="btn btn-primary">Lưu thay đổi</button> <a class="btn btn-secondary" href="student_index.php">Quay lại</a></div></form><?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
