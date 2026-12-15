<?php
require_once __DIR__ . '/config/Database.php';
$pageTitle = 'Danh sách học phần | Lab 4'; $courses = []; $error = '';
try { $db = (new Database())->getConnection(); $result = $db->query('SELECT course_code, course_name, credits, tuition_fee FROM courses ORDER BY id'); while ($row = $result->fetch_assoc()) $courses[] = $row; $result->free(); $db->close(); }
catch (Throwable $e) { $error = 'Không truy vấn được bảng courses. Hãy import file SQL trong database/. ' . $e->getMessage(); }
require __DIR__ . '/includes/header.php';
?>
<h1 class="h3 lab4-title mb-3">Danh sách học phần</h1>
<?php if ($error): ?><div class="alert alert-warning"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<section class="card lab4-card"><div class="card-body table-responsive"><table class="table table-bordered table-hover mb-0"><thead class="table-dark"><tr><th>Mã học phần</th><th>Tên học phần</th><th>Số tín chỉ</th><th>Học phí</th></tr></thead><tbody><?php foreach ($courses as $course): ?><tr><td><?= htmlspecialchars($course['course_code'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($course['course_name'], ENT_QUOTES, 'UTF-8') ?></td><td><?= (int)$course['credits'] ?></td><td><?= number_format((float)$course['tuition_fee'], 0, ',', '.') ?> đ</td></tr><?php endforeach; ?><?php if (!$courses): ?><tr><td colspan="4" class="text-center">Chưa có học phần.</td></tr><?php endif; ?></tbody></table></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
