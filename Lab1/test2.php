<?php
$a = 17;
$b = 5;
$integer = 7;
$numericString = '7';
$x = 4;
$leftText = 'Lập trình';
$rightText = ' PHP';
$joinedWithDot = $leftText . $rightText;
$joinedWithDotEquals = $leftText;
$joinedWithDotEquals .= $rightText;
$plainText = 'PHP string length';
$vietnameseText = 'Lập trình PHP';
$mixedCase = 'Hoc PHP Moi Ngay';
$intValue = 42;
$floatValue = 3.14;
$stringValue = 'Xin chào';
$boolValue = true;

function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function dumpValue(mixed $value): string
{
    ob_start();
    var_dump($value);
    return trim((string) ob_get_clean());
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lab 1 - Câu 2 | Toán tử và chuỗi</title>
    <link rel="stylesheet" href="../css/lab1-test2.css">
</head>
<body><main>
<div class="eyebrow">Lập trình web 1 · Lab 1</div><h1>Câu 2 · Toán tử và kiểu dữ liệu</h1><p class="intro">Các kết quả được tính bằng PHP và trình bày theo từng nhóm phép thử.</p>
<section class="card"><h2>1 · Phép toán số nguyên</h2>
    <div class="row"><span><?= $a ?> + <?= $b ?></span><strong><?= $a + $b ?></strong></div><div class="row"><span><?= $a ?> − <?= $b ?></span><strong><?= $a - $b ?></strong></div>
    <div class="row"><span><?= $a ?> × <?= $b ?></span><strong><?= $a * $b ?></strong></div><div class="row"><span><?= $a ?> ÷ <?= $b ?></span><strong><?= $a / $b ?></strong></div><div class="row"><span><?= $a ?> chia dư <?= $b ?></span><strong><?= $a % $b ?></strong></div>
</section>
<section class="card"><h2>2 · So sánh lỏng và chặt</h2>
    <?php foreach (['==' => $integer == $numericString, '===' => $integer === $numericString, '!=' => $integer != $numericString, '<>' => $integer <> $numericString, '!==' => $integer !== $numericString] as $operator => $result): ?>
        <div class="row"><span><code><?= $integer ?></code> <?= e($operator) ?> <code><?= e($numericString) ?></code></span><strong><?= $result ? 'true' : 'false' ?></strong></div>
    <?php endforeach; ?>
    <p class="note"><code>==</code> và các phép so sánh tương đương so giá trị sau chuyển đổi kiểu khi cần; <code>===</code> và <code>!==</code> so cả giá trị lẫn kiểu.</p>
</section>
<section class="card"><h2>3 · Tăng trước và tăng sau</h2>
    <?php $pre = $x; $preResult = ++$pre; $post = $x; $postResult = $post++; ?>
    <div class="row"><span>Ban đầu: x = <?= $x ?></span><strong></strong></div><div class="row"><span>++x trả về</span><strong><?= $preResult ?> (sau phép toán: <?= $pre ?>)</strong></div><div class="row"><span>x++ trả về</span><strong><?= $postResult ?> (sau phép toán: <?= $post ?>)</strong></div>
    <p class="note">Tăng trước trả về giá trị sau khi tăng; tăng sau trả về giá trị cũ rồi mới tăng biến.</p>
</section>
<section class="card"><h2>4 · Nối chuỗi</h2><div class="row"><span>Dùng toán tử <code>.</code></span><strong><?= e($joinedWithDot) ?></strong></div><div class="row"><span>Dùng toán tử <code>.=</code></span><strong><?= e($joinedWithDotEquals) ?></strong></div><p class="note"><code>.</code> tạo chuỗi nối mới; <code>.=</code> nối thêm và gán kết quả trở lại biến bên trái.</p></section>
<section class="card"><h2>5 · Đếm ký tự</h2><div class="row"><span>strlen chuỗi ASCII</span><strong><?= strlen($plainText) ?> byte</strong></div><div class="row"><span>mb_strlen chuỗi tiếng Việt</span><strong><?= function_exists('mb_strlen') ? mb_strlen($vietnameseText, 'UTF-8') . ' ký tự' : 'Cần bật extension mbstring' ?></strong></div><p class="note">strlen đếm byte; mb_strlen với UTF-8 đếm ký tự theo bảng mã.</p></section>
<section class="card"><h2>6 · Chuyển chữ hoa và chữ thường</h2><div class="row"><span>strtoupper</span><strong><?= e(strtoupper($mixedCase)) ?></strong></div><div class="row"><span>strtolower</span><strong><?= e(strtolower($mixedCase)) ?></strong></div><div class="row"><span>mb_strtoupper</span><strong><?= function_exists('mb_strtoupper') ? e(mb_strtoupper($vietnameseText, 'UTF-8')) : 'Cần bật extension mbstring' ?></strong></div><div class="row"><span>mb_strtolower</span><strong><?= function_exists('mb_strtolower') ? e(mb_strtolower($vietnameseText, 'UTF-8')) : 'Cần bật extension mbstring' ?></strong></div><p class="note">strtoupper/strtolower xử lý chữ ASCII; mb_strtoupper/mb_strtolower hỗ trợ chữ Unicode, ví dụ tiếng Việt.</p></section>
<section class="card"><h2>7 · Ép chuỗi sang số nguyên</h2><div class="row"><span>Chuỗi “123 abc”</span><code><?= e(dumpValue((int) '123 abc')) ?></code></div><div class="row"><span>Chuỗi “abc 123”</span><code><?= e(dumpValue((int) 'abc 123')) ?></code></div></section>
<section class="card"><h2>8 · var_dump các kiểu dữ liệu</h2><?php foreach (['int' => $intValue, 'float' => $floatValue, 'string' => $stringValue, 'bool' => $boolValue] as $type => $value): ?><div class="row"><span><?= e($type) ?></span><code><?= e(dumpValue($value)) ?></code></div><?php endforeach; ?></section>
<footer><a href="test1.php">← Câu 1</a>　·　<a href="test3.php">Câu 3 →</a></footer>
</main></body></html>
