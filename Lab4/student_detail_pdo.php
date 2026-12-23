<?php
require_once __DIR__ . '/dao/StudentDAOPDO.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$student = null; $error = '';
try { $dao = new StudentDAOPDO(); if ($id > 0) $student = $dao->getById($id);  }
catch (Throwable $e) { $error = $e->getMessage(); }
$pageTitle = 'Chi tiết sinh viên | Lab 5 PDO'; require __DIR__ . '/includes/header.php';
?>
<h1 class="h3 lab4-title mb-3">Chi tiết sinh viên</h1>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php elseif (!$student): ?><div class="alert alert-warning">Không tìm thấy thông tin sinh viên.</div><?php else: ?><section class="card lab4-card"><div class="card-body"><table class="table table-bordered mb-0"><tbody><tr><th>Mã sinh viên</th><td><?= htmlspecialchars($student->studentCode, ENT_QUOTES, 'UTF-8') ?></td></tr><tr><th>Họ và tên</th><td><?= htmlspecialchars($student->fullName, ENT_QUOTES, 'UTF-8') ?></td></tr><tr><th>Số điện thoại</th><td><?= htmlspecialchars($student->phone ?? '', ENT_QUOTES, 'UTF-8') ?></td></tr><tr><th>Giới tính</th><td><?= htmlspecialchars($student->gender, ENT_QUOTES, 'UTF-8') ?></td></tr><tr><th>Ngày tạo</th><td><?= htmlspecialchars($student->createdAt ?? '', ENT_QUOTES, 'UTF-8') ?></td></tr></tbody></table></div></section><?php endif; ?>
<a href="student_index_pdo.php" class="btn btn-secondary mt-3">Quay lại</a>
<?php require __DIR__ . '/includes/footer.php'; ?>
