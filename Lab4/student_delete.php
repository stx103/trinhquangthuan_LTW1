<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/dao/StudentDAO.php';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') { header('Location: student_index.php'); exit; }
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
try {
    $dao = new StudentDAO();
    if ($id <= 0 || !$dao->getById($id)) $_SESSION['lab4_message'] = 'Không tìm thấy sinh viên cần xóa.';
    elseif ($dao->delete($id)) $_SESSION['lab4_message'] = 'Đã xóa sinh viên.';
    else $_SESSION['lab4_message'] = 'Xóa sinh viên thất bại.';
    $dao->close();
} catch (Throwable $e) { if (isset($dao)) $dao->close(); $_SESSION['lab4_message'] = 'Lỗi xóa sinh viên: ' . $e->getMessage(); }
header('Location: student_index.php'); exit;
