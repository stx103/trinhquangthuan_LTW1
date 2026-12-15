<?php
require_once __DIR__ . '/../dao/StudentDAOPDO.php';
$pdoPageTitle = 'Tìm kiếm sinh viên | Lab 5';
$keyword = is_string($_GET['keyword'] ?? null) ? trim($_GET['keyword']) : '';
$students = []; $error = ''; $conn = null;
try { $conn = DatabasePDO::getConnection(); $dao = new StudentDAOPDO($conn); $students = $keyword === '' ? $dao->getAll() : $dao->search($keyword); }
catch (Throwable $e) { $error = $e->getMessage(); }
finally { $conn = null; }
require __DIR__ . '/includes/header.php';
?>
<h1 class="h3 mb-2">Tìm kiếm sinh viên bằng PDO</h1><p>Prepared Statement với named parameter <code>:keyword</code> và toán tử LIKE.</p>
<form method="get" class="card pdo-card mb-4"><div class="card-body"><label for="keyword" class="form-label">Họ và tên sinh viên</label><div class="input-group"><input class="form-control" id="keyword" name="keyword" value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>" placeholder="Nhập từ khóa hoặc để trống xem tất cả"><button class="btn btn-primary">Tìm kiếm</button><a class="btn btn-outline-secondary" href="test-pdo3.php">Xóa lọc</a></div></div></form>
<?php if ($error): ?><div class="alert alert-warning">Truy vấn chưa thành công: <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>. Kiểm tra MySQL đang chạy và đã import database Lab4.</div><?php else: ?><p>Tìm thấy <?= count($students) ?> sinh viên.</p><section class="card pdo-card"><div class="card-body table-responsive"><table class="table table-bordered table-hover mb-0"><thead class="table-dark"><tr><th>ID</th><th>Mã SV</th><th>Họ tên</th><th>Điện thoại</th><th>Giới tính</th><th>Ngày tạo</th></tr></thead><tbody><?php foreach ($students as $student): ?><tr><td><?= $student->id ?></td><td><?= htmlspecialchars($student->studentCode, ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->fullName, ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->phone ?? '', ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->gender, ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->createdAt ?? '', ENT_QUOTES, 'UTF-8') ?></td></tr><?php endforeach; ?><?php if (!$students): ?><tr><td colspan="6" class="text-center">Không có kết quả phù hợp.</td></tr><?php endif; ?></tbody></table></div></section><?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
