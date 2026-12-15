<?php
require_once __DIR__ . '/../dao/StudentDAOPDO.php';
$pageTitle = 'Danh sách sinh viên bằng PDO | Lab 5'; $students = []; $error = ''; $conn = null;
try { $conn = DatabasePDO::getConnection(); $dao = new StudentDAOPDO($conn); $students = $dao->getAll(); }
catch (Throwable $e) { $error = 'Bật MySQL và import database/trinhquangthuan_mydb1.sql trước. ' . $e->getMessage(); }
finally { $conn = null; }
require __DIR__ . '/includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3"><div><h1 class="h3 lab4-title mb-1">Danh sách sinh viên · PDO</h1><p class="text-secondary mb-0">Cùng model và database Lab 4, đổi DAO sang PDO.</p></div><div><a class="btn btn-primary" href="../TestPDO/test-pdo4.php">Quản lý CRUD bằng PDO</a> <a class="btn btn-outline-secondary" href="student_index.php">Bản MySQLi</a></div></div>
<?php if ($error): ?><div class="alert alert-warning"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<section class="card lab4-card"><div class="card-body table-responsive"><table class="table table-bordered table-hover mb-0"><thead class="table-dark"><tr><th>ID</th><th>Mã SV</th><th>Họ tên</th><th>Điện thoại</th><th>Giới tính</th><th>Ngày tạo</th></tr></thead><tbody><?php foreach ($students as $student): ?><tr><td><?= $student->id ?></td><td><?= htmlspecialchars($student->studentCode, ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->fullName, ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->phone ?? '', ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->gender, ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->createdAt ?? '', ENT_QUOTES, 'UTF-8') ?></td></tr><?php endforeach; ?><?php if (!$students): ?><tr><td colspan="6" class="text-center">Không có dữ liệu sinh viên.</td></tr><?php endif; ?></tbody></table></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
