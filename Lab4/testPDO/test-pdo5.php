<?php
$pdoPageTitle = 'PDO với SQL Server | Lab 5';
$drivers = PDO::getAvailableDrivers(); $message = ''; $isError = false; $conn = null;
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $server = is_string($_POST['server'] ?? null) ? trim($_POST['server']) : 'localhost';
    $database = is_string($_POST['database'] ?? null) ? trim($_POST['database']) : '';
    $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if (!in_array('sqlsrv', $drivers, true)) { $isError = true; $message = 'PHP hiện chưa có PDO_SQLSRV. Cài đúng phiên bản Microsoft Drivers for PHP for SQL Server, bật extension=pdo_sqlsrv trong php.ini, cấu hình SQL Server và khởi động lại Apache.'; }
    elseif ($server === '' || $database === '' || $username === '') { $isError = true; $message = 'Nhập Server, Database và Username để thử kết nối.'; }
    else {
        try { $dsn = 'sqlsrv:Server=' . $server . ';Database=' . $database . ';TrustServerCertificate=1'; $conn = new PDO($dsn, $username, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]); $message = 'Kết nối SQL Server thành công.'; }
        catch (Throwable $e) { $isError = true; $message = 'Kết nối thất bại: ' . $e->getMessage(); }
        finally { $conn = null; }
    }
}
require __DIR__ . '/includes/header.php';
?>
<h1 class="h3 mb-2">Kết nối PDO với SQL Server</h1><p>PDO drivers hiện có: <code><?= htmlspecialchars(implode(', ', $drivers), ENT_QUOTES, 'UTF-8') ?></code>.</p>
<?php if ($message): ?><div class="alert <?= $isError ? 'alert-warning' : 'alert-success' ?>"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form method="post" class="card pdo-card mb-4"><div class="card-body"><div class="mb-3"><label class="form-label" for="server">Server / Instance</label><input class="form-control" id="server" name="server" value="<?= htmlspecialchars(is_string($_POST['server'] ?? null) ? $_POST['server'] : 'localhost', ENT_QUOTES, 'UTF-8') ?>" placeholder="localhost hoặc localhost\\SQLEXPRESS"></div><div class="mb-3"><label class="form-label" for="database">Database</label><input class="form-control" id="database" name="database" required value="<?= htmlspecialchars(is_string($_POST['database'] ?? null) ? $_POST['database'] : '', ENT_QUOTES, 'UTF-8') ?>"></div><div class="mb-3"><label class="form-label" for="username">Username</label><input class="form-control" id="username" name="username" required value="<?= htmlspecialchars(is_string($_POST['username'] ?? null) ? $_POST['username'] : '', ENT_QUOTES, 'UTF-8') ?>"></div><div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" name="password" type="password"></div><button class="btn btn-primary">Thử kết nối</button></div></form>
<section class="card pdo-card"><div class="card-body"><h2 class="h5">So sánh DSN</h2><ul class="mb-0"><li>MySQL: <code>mysql:host=localhost;port=3306;dbname=database;charset=utf8mb4</code></li><li>SQLite: <code>sqlite:/path/to/database.sqlite</code></li><li>SQL Server: <code>sqlsrv:Server=localhost;Database=database</code></li></ul></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
