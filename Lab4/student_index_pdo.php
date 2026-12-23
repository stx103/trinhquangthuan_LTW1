<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/dao/StudentDAOPDO.php';
$pageTitle = 'Danh sách sinh viên | Lab 5 PDO';
$keyword = is_string($_GET['keyword'] ?? null) ? trim($_GET['keyword']) : '';
$students = [];
$error = '';
$dao = null;
try {
    $dao = new StudentDAOPDO();
    $students = $keyword === '' ? $dao->getAll() : $dao->search($keyword);
} catch (PDOException $e) {
    $error = 'Không thể truy vấn cơ sở dữ liệu. Hãy kiểm tra MySQL và dữ liệu Lab 4.';
} finally {
    $dao = null;
}
$message = $_SESSION['lab4_message'] ?? '';
unset($_SESSION['lab4_message']);
require __DIR__ . '/includes/header.php';
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
  <div><h1 class="h3 lab4-title mb-1">Danh sách sinh viên</h1><p class="text-secondary mb-0">PDO · <?= count($students) ?> bản ghi</p></div>
  <a href="student_add_pdo.php" class="btn btn-primary">+ Thêm sinh viên</a>
</div>
<?php if ($message): ?><div class="alert alert-info"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-warning"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form method="get" class="mb-3">
  <label for="keyword" class="form-label">Tìm theo họ tên</label>
  <div class="input-group">
    <input id="keyword" class="form-control" name="keyword" value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>" placeholder="Nhập họ tên">
    <button class="btn btn-primary">Tìm kiếm</button>
    <a class="btn btn-outline-secondary" href="student_index_pdo.php">Xem tất cả</a>
  </div>
</form>
<section class="card lab4-card"><div class="card-body"><div class="table-responsive">
<table class="table table-bordered table-hover align-middle mb-0">
<thead class="table-dark"><tr><th>STT</th><th>Mã SV</th><th>Họ và tên</th><th>Điện thoại</th><th>Giới tính</th><th>Ngày tạo</th><th class="student-actions">Thao tác</th></tr></thead>
<tbody>
<?php foreach ($students as $key => $student): ?>
<tr><td><?= $key + 1 ?></td><td><?= htmlspecialchars($student->studentCode, ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->fullName, ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->phone ?? '', ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->gender, ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->createdAt ?? '', ENT_QUOTES, 'UTF-8') ?></td>
<td><div class="d-flex flex-wrap gap-1">
<a class="btn btn-info btn-sm" href="student_detail_pdo.php?id=<?= $student->id ?>">Chi tiết</a>
<a class="btn btn-warning btn-sm" href="student_edit_pdo.php?id=<?= $student->id ?>">Sửa</a>
<form method="post" action="student_delete_pdo.php" onsubmit="return confirm('Bạn chắc chắn muốn xóa sinh viên này?')"><input type="hidden" name="id" value="<?= $student->id ?>"><button class="btn btn-danger btn-sm">Xóa</button></form>
</div></td></tr>
<?php endforeach; ?>
<?php if (!$students): ?><tr><td colspan="7" class="text-center text-secondary py-4">Không có dữ liệu sinh viên phù hợp.</td></tr><?php endif; ?>
</tbody></table></div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
