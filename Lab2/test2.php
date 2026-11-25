<?php
$menus = [
    'Trang chủ' => '#home',
    'Sản phẩm' => '#products',
    'Thương hiệu' => '#brands',
    'Liên hệ' => '#contact',
];
$products = [
    ['name' => 'Laptop Nova Air 14', 'category' => 'Máy tính xách tay', 'price' => 18990000],
    ['name' => 'Màn hình ViewPro 27', 'category' => 'Màn hình', 'price' => 6290000],
    ['name' => 'Bàn phím KeyFlow K2', 'category' => 'Phụ kiện', 'price' => 1490000],
    ['name' => 'Chuột AirClick M5', 'category' => 'Phụ kiện', 'price' => 790000],
    ['name' => 'Tai nghe SoundArc S1', 'category' => 'Âm thanh', 'price' => 2190000],
    ['name' => 'Ổ cứng SwiftDrive 1TB', 'category' => 'Lưu trữ', 'price' => 1790000],
    ['name' => 'Webcam ClearView FHD', 'category' => 'Phụ kiện', 'price' => 990000],
    ['name' => 'Loa DeskSound Mini', 'category' => 'Âm thanh', 'price' => 1290000],
];
$brands = ['NovaTech', 'ViewPro', 'KeyFlow', 'SoundArc', 'SwiftDrive', 'ClearView'];
$categories = ['Máy tính xách tay', 'Màn hình', 'Phụ kiện', 'Âm thanh', 'Lưu trữ'];
$quoteMethods = ['Email', 'Điện thoại', 'Zalo'];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lab 2 - Giới thiệu cửa hàng công nghệ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/lab2-test2.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark site-navbar">
    <div class="container">
        <a class="navbar-brand" href="#home">THUAN TECH</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu" aria-controls="mainMenu" aria-expanded="false" aria-label="Mở menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav ms-auto">
                <?php foreach ($menus as $label => $href): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= e($href) ?>"><?= e($label) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</nav>

<header class="store-banner" id="home">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-7">
                <p class="banner-label">Cửa hàng thiết bị công nghệ</p>
                <h1>Chọn thiết bị phù hợp cho góc làm việc của bạn</h1>
                <p class="banner-description">Laptop, màn hình và phụ kiện chính hãng với thông tin sản phẩm, giá bán rõ ràng.</p>
                <a class="btn btn-primary" href="#products">Xem sản phẩm</a>
            </div>
            <div class="col-md-5 text-center">
                <img class="banner-image" src="../images/default-product.svg" alt="Minh họa thiết bị công nghệ">
            </div>
        </div>
    </div>
</header>

<main>
    <section class="container py-5" id="products">
        <div class="section-heading">
            <h2>Sản phẩm</h2>
            <p>Danh sách hiện có <?= count($products) ?> sản phẩm.</p>
        </div>
        <div class="row g-4">
            <?php foreach ($products as $product): ?>
                <div class="col-12 col-sm-6 col-lg-3">
                    <article class="card product-card h-100">
                        <img class="card-img-top" src="../images/default-product.svg" alt="<?= e($product['name']) ?>">
                        <div class="card-body d-flex flex-column">
                            <p class="product-category"><?= e($product['category']) ?></p>
                            <h3 class="card-title h5"><?= e($product['name']) ?></h3>
                            <p class="product-price mt-auto"><?= number_format($product['price'], 0, ',', '.') ?> ₫</p>
                            <div class="d-flex gap-2">
                                <a class="btn btn-outline-primary btn-sm flex-fill" href="#contact">Xem chi tiết</a>
                                <a class="btn btn-primary btn-sm flex-fill" href="#contact">Mua ngay</a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="brand-section py-5" id="brands">
        <div class="container">
            <div class="section-heading">
                <h2>Thương hiệu nổi bật</h2>
            </div>
            <div class="row g-3">
                <?php foreach ($brands as $brand): ?>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="brand-item"><?= e($brand) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="container py-5" id="contact">
        <div class="form-section">
            <div class="section-heading">
                <h2>Đăng ký nhận báo giá</h2>
                <p>Điền thông tin để cửa hàng liên hệ tư vấn.</p>
            </div>
            <form action="#contact" method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="customerName">Họ và tên</label>
                        <input class="form-control" id="customerName" name="name" type="text" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="customerEmail">Email</label>
                        <input class="form-control" id="customerEmail" name="email" type="email" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="customerPhone">Số điện thoại</label>
                        <input class="form-control" id="customerPhone" name="phone" type="tel">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="category">Danh mục sản phẩm quan tâm</label>
                        <select class="form-select" id="category" name="category">
                            <option value="">Chọn danh mục</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= e($category) ?>"><?= e($category) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <fieldset class="col-12 border-0">
                        <legend class="form-label">Hình thức nhận báo giá</legend>
                        <div class="d-flex flex-wrap gap-4">
                            <?php foreach ($quoteMethods as $method): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="quote_method" id="method-<?= e(strtolower($method)) ?>" value="<?= e($method) ?>" <?= $method === 'Email' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="method-<?= e(strtolower($method)) ?>"><?= e($method) ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>
                    <div class="col-12">
                        <label class="form-label" for="request">Nội dung yêu cầu</label>
                        <textarea class="form-control" id="request" name="request" rows="4"></textarea>
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button class="btn btn-primary" type="submit">Gửi yêu cầu</button>
                        <button class="btn btn-outline-secondary" type="reset">Làm mới</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</main>

<footer class="site-footer py-4">
    <div class="container">
        <div class="row g-3">
            <div class="col-md-6"><strong>THUAN TECH</strong><p class="mb-0">Thiết bị công nghệ cho học tập và công việc.</p></div>
            <div class="col-md-6"><strong>Thông tin liên hệ</strong><p class="mb-0">Email: hello@thuantech.example · Điện thoại: 0900 000 000</p></div>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
