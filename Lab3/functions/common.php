<?php
declare(strict_types=1);

function lab3Escape(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function formatPrice(float|int $amount, string $currency = 'đ', int $decimals = 0): string
{
    return number_format((float)$amount, max(0, $decimals), ',', '.') . ' ' . $currency;
}

function getTotalQuantity(array $products): int
{
    return array_sum(array_map(static fn(array $product): int => (int)($product['quantity'] ?? 0), $products));
}

function getTotalPrice(array $products): float
{
    return array_sum(array_map(static fn(array $product): float => (int)($product['quantity'] ?? 0) * (float)($product['price'] ?? 0), $products));
}

function showProductTable(array $products, string $tableTitle, string $currency = 'đ', int $decimals = 0): void
{
    echo '<section class="content-card mb-4"><h2 class="h4 page-title">' . lab3Escape($tableTitle) . '</h2>';
    echo '<div class="table-responsive"><table class="table table-striped table-hover align-middle"><thead><tr><th>Mã</th><th>Tên sản phẩm</th><th>Số lượng</th><th>Đơn giá</th><th>Thành tiền</th></tr></thead><tbody>';
    foreach ($products as $product) {
        $quantity = (int)($product['quantity'] ?? 0);
        $price = (float)($product['price'] ?? 0);
        echo '<tr><td>' . lab3Escape($product['id'] ?? '') . '</td><td>' . lab3Escape($product['proname'] ?? '') . '</td><td>' . $quantity . '</td><td>' . lab3Escape(formatPrice($price, $currency, $decimals)) . '</td><td>' . lab3Escape(formatPrice($quantity * $price, $currency, $decimals)) . '</td></tr>';
    }
    echo '</tbody></table></div><p class="mb-0 fw-semibold">Tổng số lượng: ' . getTotalQuantity($products) . ' · Tổng giá trị: ' . lab3Escape(formatPrice(getTotalPrice($products), $currency, $decimals)) . '</p></section>';
}
