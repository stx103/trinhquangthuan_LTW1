<?php
require_once __DIR__ . '/../dao/StudentDAOPDO.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$pdoPageTitle = 'Quản lý sinh viên bằng PDO | Lab 5';
$conn = null; $dao = null; $error = ''; $message = $_SESSION['pdo_message'] ?? ''; unset($_SESSION['pdo_message']);
$keyword = is_string($_GET['keyword'] ?? null) ? trim($_GET['keyword']) : '';
$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT) ?: 0;
$editing = null;
try {
    $conn = DatabasePDO::getConnection(); $dao = new StudentDAOPDO($conn);
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT) ?: 0;
        if ($action === 'delete') {
            if ($id < 1 || !$dao->delete($id)) throw new RuntimeException('Không tìm thấy sinh viên cần xóa.');
            $_SESSION['pdo_message'] = 'Đã xóa sinh viên.';
            header('Location: test-pdo4.php'); exit;
        }
        $code = is_string($_POST['studentCode'] ?? null) ? trim($_POST['studentCode']) : '';
        $name = is_string($_POST['fullName'] ?? null) ? trim($_POST['fullName']) : '';
        $phone = is_string($_POST['phone'] ?? null) ? trim($_POST['phone']) : '';
        $gender = is_string($_POST['gender'] ?? null) ? $_POST['gender'] : '';
        if ($code === '' || $name === '' || !in_array($gender, ['Nam','Nữ'], true)) throw new InvalidArgumentException('Mã sinh viên, họ tên và giới tính hợp lệ là bắt buộc.');
        $student = new Student($code, $name, $phone !== '' ? $phone : null, $gender);
        if ($action === 'update') {
            if ($id < 1 || !$dao->getById($id)) throw new RuntimeException('Không tìm thấy sinh viên cần cập nhật.');
            $student->id = $id; $dao->update($student); $_SESSION['pdo_message'] = 'Cập nhật sinh viên thành công.';
        } elseif ($action === 'create') {
            $dao->insert($student); $_SESSION['pdo_message'] = 'Thêm sinh viên thành công.';
        } else throw new InvalidArgumentException('Thao tác không hợp lệ.');
        header('Location: test-pdo4.php'); exit;
    }
    if ($editId > 0) $editing = $dao->getById($editId);
    $students = $keyword === '' ? $dao->getAll() : $dao->search($keyword);
} catch (Throwable $e) { $error = $e->getMessage(); $students = $students ?? []; }
finally { $conn = null; }
require __DIR__ . '/includes/header.php';
?>
<h1 class="h3 mb-2">Quản lý sinh viên bằng PDO</h1><p>Hiển thị/tìm kiếm, thêm, cập nhật và xóa bằng Prepared Statement với Named Parameter.</p>
<?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<section class="card pdo-card mb-4"><div class="card-body"><h2 class="h5"><?= $editing ? 'Sửa sinh viên' : 'Thêm sinh viên' ?></h2><form method="post"><input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>"><?php if ($editing): ?><input type="hidden" name="id" value="<?= $editing->id ?>"><?php endif; ?><div class="row g-3"><div class="col-md-3"><label class="form-label" for="studentCode">Mã sinh viên</label><input class="form-control" id="studentCode" name="studentCode" required value="<?= htmlspecialchars($editing?->studentCode ?? '', ENT_QUOTES, 'UTF-8') ?>"></div><div class="col-md-4"><label class="form-label" for="fullName">Họ tên</label><input class="form-control" id="fullName" name="fullName" required value="<?= htmlspecialchars($editing?->fullName ?? '', ENT_QUOTES, 'UTF-8') ?>"></div><div class="col-md-3"><label class="form-label" for="phone">Điện thoại</label><input class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($editing?->phone ?? '', ENT_QUOTES, 'UTF-8') ?>"></div><div class="col-md-2"><label class="form-label" for="gender">Giới tính</label><select class="form-select" id="gender" name="gender"><option <?= ($editing?->gender ?? 'Nam') === 'Nam' ? 'selected' : '' ?>>Nam</option><option <?= ($editing?->gender ?? '') === 'Nữ' ? 'selected' : '' ?>>Nữ</option></select></div></div><div class="mt-3"><button class="btn btn-primary"><?= $editing ? 'Lưu cập nhật' : 'Thêm sinh viên' ?></button><?php if ($editing): ?> <a class="btn btn-secondary" href="test-pdo4.php">Hủy</a><?php endif; ?></div></form></div></section>
<form method="get" class="mb-3"><div class="input-group"><input class="form-control" name="keyword" value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>" placeholder="Tìm theo họ tên"><button class="btn btn-outline-primary">Tìm</button><a class="btn btn-outline-secondary" href="test-pdo4.php">Hiển thị tất cả</a></div></form>
<section class="card pdo-card"><div class="card-body table-responsive"><table class="table table-bordered table-hover align-middle mb-0"><thead class="table-dark"><tr><th>ID</th><th>Mã SV</th><th>Họ tên</th><th>Điện thoại</th><th>Giới tính</th><th>Thao tác</th></tr></thead><tbody><?php foreach ($students as $student): ?><tr><td><?= $student->id ?></td><td><?= htmlspecialchars($student->studentCode, ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->fullName, ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->phone ?? '', ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($student->gender, ENT_QUOTES, 'UTF-8') ?></td><td><a class="btn btn-warning btn-sm" href="?edit=<?= $student->id ?>">Sửa</a> <form class="d-inline" method="post" onsubmit="return confirm('Xác nhận xóa sinh viên này?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $student->id ?>"><button class="btn btn-danger btn-sm">Xóa</button></form></td></tr><?php endforeach; ?><?php if (!$students): ?><tr><td colspan="6" class="text-center">Không có dữ liệu phù hợp.</td></tr><?php endif; ?></tbody></table></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
