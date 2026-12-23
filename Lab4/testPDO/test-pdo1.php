<?php
require_once __DIR__ . '/../config/DatabasePDO.php';
$pdoPageTitle = 'PDO với MySQL | Lab 5'; $students = []; $error = ''; $conn = null; $stmt = null;
try { $conn = DatabasePDO::getConnection(); $stmt = $conn->query('SELECT * FROM students ORDER BY id DESC'); $students = $stmt->fetchAll(PDO::FETCH_ASSOC); }
catch (Throwable $e) { $error = $e->getMessage(); }
finally { $stmt = null; $conn = null; }
require __DIR__ . '/includes/header.php';
?>
<h1 class="h3 mb-2">PDO kết nối MySQL</h1><p>Kết nối MySQL, truy vấn `students` bằng <code>query()</code> và đọc mảng kết hợp bằng <code>fetchAll(PDO::FETCH_ASSOC)</code>.</p>
<?php if ($error): ?><div class="alert alert-warning">Kết nối/truy vấn thất bại: <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?><br>Hãy bật MySQL và import SQL từ Lab4.</div><?php else: ?><div class="alert alert-success">Kết nối MySQL thành công · <?= count($students) ?> sinh viên.</div><section class="card pdo-card"><div class="card-body table-responsive"><table class="table table-bordered table-hover mb-0"><thead class="table-dark"><tr><th>ID</th><th>Mã SV</th><th>Họ tên</th><th>Điện thoại</th><th>Giới tính</th><th>Ngày tạo</th></tr></thead><tbody><?php foreach ($students as $s): ?><tr><?php foreach (['id','studentcode','fullname','phone','gender','created_at'] as $key): ?><td><?= htmlspecialchars((string)($s[$key] ?? ''), ENT_QUOTES, 'UTF-8') ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div></section><?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
