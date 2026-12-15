<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$pageTitle = $pageTitle ?? 'Lab 4 | MySQLi';
$pageBase = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/Lab4/')), '/') . '/';
?>
<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="<?= htmlspecialchars($pageBase, ENT_QUOTES, 'UTF-8') ?>assets/style.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-expand-lg navbar-dark lab4-navbar"><div class="container lab4-shell"><a class="navbar-brand fw-semibold" href="<?= $pageBase ?>student_index.php">PHP &amp; MySQLi · Lab 4</a><button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#lab4nav" aria-label="Mở menu"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="lab4nav"><div class="navbar-nav ms-auto"><a class="nav-link" href="<?= $pageBase ?>student_index.php">Sinh viên</a><a class="nav-link" href="<?= $pageBase ?>student_add.php">Thêm sinh viên</a><a class="nav-link" href="<?= $pageBase ?>courses.php">Học phần</a><a class="nav-link" href="<?= $pageBase ?>student_index_pdo.php">PDO</a><a class="nav-link" href="../TestPDO/test-pdo4.php">Lab 5 CRUD</a><a class="nav-link" href="../">Trang bài tập</a></div></div></div></nav>
<main class="container lab4-shell py-4">
