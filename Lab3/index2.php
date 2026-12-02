<?php
require_once __DIR__ . '/functions/common.php';
require_once __DIR__ . '/classes/Student.php';
$lab3PageTitle = 'Sinh viên | Lab 3';
require __DIR__ . '/includes/header.php';
$students = [
 new Student('SV01','Nguyễn Minh Anh','Nam',2004,9.2,8.8,9.5),new Student('SV02','Trần Ngọc Hà','Nữ',2005,8.5,8.2,8.7),new Student('SV03','Lê Quốc Bảo','Nam',2004,7.0,7.8,6.9),new Student('SV04','Phạm Thu Trang','Nữ',2005,9.5,9.2,9.0),new Student('SV05','Võ Đức Long','Nam',2003,5.5,6.0,5.2),new Student('SV06','Đặng Khánh Linh','Nữ',2004,8.0,7.5,8.2),new Student('SV07','Bùi Hoàng Nam','Nam',2005,6.5,6.8,7.0),new Student('SV08','Hồ Gia Hân','Nữ',2004,4.0,4.8,4.5),new Student('SV09','Đỗ Thành Đạt','Nam',2003,7.8,8.1,8.0),new Student('SV10','Mai Phương Vy','Nữ',2005,6.0,5.5,6.2)
];
?>
<section class="intro-panel mb-4"><h1 class="page-title">Danh sách sinh viên</h1><p class="mb-0">Mỗi đối tượng sinh viên tự tính tuổi, điểm trung bình, xếp loại và điều kiện học bổng.</p></section>
<div class="content-card"><div class="table-responsive"><table class="table table-striped table-hover align-middle"><thead><tr><th>Mã SV</th><th>Họ tên</th><th>Giới tính</th><th>Năm sinh</th><th>Tuổi</th><th>HTML</th><th>CSS</th><th>PHP</th><th>Tổng</th><th>ĐTB</th><th>Xếp loại</th><th>Học bổng</th></tr></thead><tbody><?php foreach ($students as $student) { $student->showInfo(); } ?></tbody></table></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
