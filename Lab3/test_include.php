<?php
require_once __DIR__ . '/functions/common.php';
$lab3PageTitle = 'Include và Require | Lab 3';
require __DIR__ . '/includes/header.php';
$demo = __DIR__ . '/includes/demo-content.php';
$missing = __DIR__ . '/includes/file-khong-ton-tai.php';
$runExample = static function (string $label, callable $callback): void {
    echo '<section class="content-card mb-3"><h2 class="h5 page-title">' . lab3Escape($label) . '</h2><div class="small text-secondary mb-2">Kết quả chạy:</div><div>';
    ob_start();
    set_error_handler(static function (int $severity, string $message): never { throw new ErrorException($message, 0, $severity); });
    try { $callback(); echo '</div><div class="small text-success mt-2">Hoàn tất.</div>'; }
    catch (Throwable $error) { echo '</div><div class="small text-danger mt-2">' . lab3Escape(get_class($error) . ': ' . $error->getMessage()) . '</div>'; }
    finally { restore_error_handler(); $captured = ob_get_clean(); }
    echo $captured . '</section>';
};
?>
<section class="intro-panel mb-4"><h1 class="page-title">Thử nghiệm include và require</h1><p class="mb-0">Mỗi thao tác được chạy riêng để có thể quan sát kết quả khi file tồn tại, bị thiếu hoặc được nạp lặp.</p></section>
<?php
$runExample('include: file tồn tại', static function () use ($demo): void { include $demo; });
$runExample('require: file tồn tại', static function () use ($demo): void { require $demo; });
$runExample('include: nạp lặp hai lần', static function () use ($demo): void { include $demo; include $demo; });
$runExample('include_once: nạp lặp hai lần', static function () use ($demo): void { include_once $demo; include_once $demo; });
$runExample('require_once: nạp lặp hai lần', static function () use ($demo): void { require_once $demo; require_once $demo; });
$runExample('include: file không tồn tại', static function () use ($missing): void { include $missing; });
$runExample('require: file không tồn tại', static function () use ($missing): void { require $missing; });
require __DIR__ . '/includes/footer.php';
