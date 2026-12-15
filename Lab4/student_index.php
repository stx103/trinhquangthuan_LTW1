<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/dao/StudentDAO.php';
$pageTitle = 'Danh sách sinh viên | Lab 4';
$students = []; $error = '';
try { $dao = new StudentDAO(); $students = $dao->getAll(); $dao->close(); }
catch (Throwable $e) { $error = 'Chưa kết nối được cơ sở dữ liệu. Hãy bật MySQL trong XAMPP và import database/trinhquangthuan_mydb1.sql. Chi tiết: ' . $e->getMessage(); }
$message = $_SESSION['lab4_message'] ?? ''; unset($_SESSION['lab4_message']);
require __DIR__ . '/includes/header.php';
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3"><div><h1 class="h3 lab4-title mb-1">Danh sách sinh viên</h1><p class="text-secondary mb-0">MySQLi hướng đối tượng · <?= count($students) ?> bản ghi</p></div><a href="student_add.php" class="btn btn-primary">+ Thêm sinh viên</a></div>
<?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-warning"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<section class="card lab4-card"><div class="card-body"><div class="table-responsive"><table class="table table-bordered table-hover align-middle mb-0"><thead class="table-dark"><tr><th>STT</th><th>Mã SV</th><th>Họ và tên</th><th>Điện thoại</th><th>Giới tính</th><th>Ngày tạo</th><th class="student-actions">Thao tác</th></tr></thead><tbody>
<?php if (!$students): ?><tr><td colspan="7" class="text-center text-secondary py-4">Chưa có dữ liệu sinh viên.</td></tr><?php endif; ?>
<?php foreach ($students as $key => $student): ?><tr><td><?= $key + 1 ?></td><td><?= htmlspecialchars($student->studentCode, ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->fullName, ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->phone ?? '', ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->gender, ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->createdAt ?? '', ENT_QUOTES, 'UTF-8') ?></td><td><div class="d-flex flex-wrap gap-1"><a class="btn btn-info btn-sm" href="student_detail.php?id=<?= $student->id ?>">Chi tiết</a><a class="btn btn-warning btn-sm" href="student_edit.php?id=<?= $student->id ?>">Sửa</a><form method="post" action="student_delete.php" onsubmit="return confirm('Bạn chắc chắn muốn xóa sinh viên này?')"><input type="hidden" name="id" value="<?= $student->id ?>"><button class="btn btn-danger btn-sm" type="submit">Xóa</button></form></div></td></tr><?php endforeach; ?>
</tbody></table></div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
