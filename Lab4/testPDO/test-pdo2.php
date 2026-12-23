<?php
$pdoPageTitle = 'PDO với SQLite | Lab 5'; $drivers = PDO::getAvailableDrivers(); $rows = []; $error = ''; $conn = null; $stmt = null;
try {
    if (!in_array('sqlite', $drivers, true)) throw new RuntimeException('PDO SQLite driver chưa được bật trong php.ini.');
    $conn = new PDO('sqlite:' . __DIR__ . '/data/student_db.sqlite');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->exec("CREATE TABLE IF NOT EXISTS students (id INTEGER PRIMARY KEY AUTOINCREMENT, studentcode TEXT NOT NULL UNIQUE, fullname TEXT NOT NULL, phone TEXT, gender TEXT NOT NULL, created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP)");
    $count = (int)$conn->query('SELECT COUNT(*) FROM students')->fetchColumn();
    if ($count === 0) {
        $seed = $conn->prepare('INSERT INTO students (studentcode, fullname, phone, gender) VALUES (:code, :name, :phone, :gender)');
        foreach ([['SV001','Nguyễn Văn An','0901234561','Nam'],['SV002','Trần Thị Bình','0901234562','Nữ'],['SV003','Lê Văn Minh','0901234563','Nam'],['SV004','Phạm Thị Lan','0901234564','Nữ'],['SV005','Hoàng Văn Nam','0901234565','Nam']] as $student) $seed->execute(['code'=>$student[0],'name'=>$student[1],'phone'=>$student[2],'gender'=>$student[3]]);
    }
    $stmt = $conn->query('SELECT * FROM students ORDER BY id'); $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) { $error = $e->getMessage(); }
finally { $stmt = null; $conn = null; }
require __DIR__ . '/includes/header.php';
?>
<h1 class="h3 mb-2">PDO kết nối SQLite</h1><p>Driver hiện có: <code><?= htmlspecialchars(implode(', ', $drivers), ENT_QUOTES, 'UTF-8') ?></code>. SQLite lưu dữ liệu trong file, không cần bật database server riêng.</p>
<?php if ($error): ?><div class="alert alert-warning">Không thể kết nối/đọc SQLite: <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php else: ?><div class="alert alert-success">Kết nối SQLite thành công · <?= count($rows) ?> sinh viên trong file <code>data/student_db.sqlite</code>.</div><section class="card pdo-card"><div class="card-body table-responsive"><table class="table table-bordered mb-0"><thead class="table-dark"><tr><th>ID</th><th>Mã SV</th><th>Họ tên</th><th>Điện thoại</th><th>Giới tính</th></tr></thead><tbody><?php foreach ($rows as $row): ?><tr><?php foreach (['id','studentcode','fullname','phone','gender'] as $key): ?><td><?= htmlspecialchars((string)($row[$key] ?? ''), ENT_QUOTES, 'UTF-8') ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div></section><?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
