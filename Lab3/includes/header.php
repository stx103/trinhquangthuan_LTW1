<?php
$lab3BaseUrl = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/Lab3/')), '/') . '/';
$lab3PageTitle = $lab3PageTitle ?? 'Lab 3 | Lập trình Web 1';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($lab3PageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= htmlspecialchars($lab3BaseUrl, ENT_QUOTES, 'UTF-8') ?>assets/style.css" rel="stylesheet">
</head>
<body>
<header class="site-header">
    <div class="container py-3 d-flex align-items-center gap-3">
        <div class="brand-mark" aria-hidden="true">T</div>
        <div><div class="brand-name">Trinh Quang Thuan</div><div class="brand-caption">Lập trình Web 1 · PHP &amp; MySQL</div></div>
    </div>
</header>
<nav class="navbar navbar-expand-lg navbar-dark site-nav">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#lab3Nav" aria-controls="lab3Nav" aria-expanded="false" aria-label="Mở điều hướng"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="lab3Nav"><div class="navbar-nav">
            <a class="nav-link" href="<?= $lab3BaseUrl ?>index.php">Trang chủ</a>
            <a class="nav-link" href="<?= $lab3BaseUrl ?>about.php">Giới thiệu</a>
            <a class="nav-link" href="<?= $lab3BaseUrl ?>index2.php">Danh sách sinh viên</a>
            <a class="nav-link" href="<?= $lab3BaseUrl ?>form-get.php">Biểu mẫu GET</a>
            <a class="nav-link" href="<?= $lab3BaseUrl ?>test_include.php">Include / Require</a>
        </div></div>
    </div>
</nav>
<main class="container py-4">
