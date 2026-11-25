<?php
$padded = '   PHP giúp xây dựng ứng dụng web hiệu quả   ';
$longText = 'PHP is a popular server-side language used to build flexible web applications.';
$replaceText = 'Học HTML và CSS để tạo giao diện web.';
function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Lab 1 - Câu 3 | Xử lý chuỗi</title>
<link rel="stylesheet" href="../css/lab1-test3.css"></head>
<body><main><div class="eyebrow">Lập trình web 1 · Lab 1</div><h1>Câu 3 · Các hàm xử lý chuỗi</h1><p class="intro">Dùng trim, ltrim, rtrim, substr và str_replace với chuỗi mẫu.</p>
<section class="card"><h2>1 · trim</h2><div class="row"><span class="label">Chuỗi ban đầu</span><code><?= e($padded) ?></code></div><div class="row"><span class="label">Sau trim (bỏ khoảng trắng hai đầu)</span><code><?= e(trim($padded)) ?></code></div></section>
<section class="card"><h2>2 · ltrim và rtrim</h2><div class="row"><span class="label">ltrim (bỏ bên trái)</span><code><?= e(ltrim($padded)) ?></code></div><div class="row"><span class="label">rtrim (bỏ bên phải)</span><code><?= e(rtrim($padded)) ?></code></div></section>
<section class="card"><h2>3 · substr</h2><div class="row"><span class="label">Chuỗi dài hơn 30 ký tự</span><code><?= e($longText) ?></code></div><div class="row"><span class="label">10 byte đầu tiên</span><code><?= e(substr($longText, 0, 10)) ?></code></div><div class="row"><span class="label">Từ vị trí thứ 5 (offset 4) đến hết</span><code><?= e(substr($longText, 4)) ?></code></div><p class="label">substr làm việc theo byte; để cắt Unicode tiếng Việt theo ký tự nên dùng mb_substr.</p></section>
<section class="card"><h2>4 · str_replace</h2><div class="row"><span class="label">Chuỗi ban đầu</span><code><?= e($replaceText) ?></code></div><div class="row"><span class="label">Thay “HTML và CSS” bằng “PHP”</span><code><?= e(str_replace('HTML và CSS', 'PHP', $replaceText)) ?></code></div></section>
<footer><a href="test2.php">← Câu 2</a>　·　<a href="../Lab2/test1.php">Tiếp tục đến Lab 2 →</a></footer></main></body></html>
