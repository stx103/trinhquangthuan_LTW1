<?php
require_once __DIR__ . '/functions/common.php';
$lab3PageTitle = 'Trang chủ | Lab 3';
require __DIR__ . '/includes/header.php';
$productsA = [
 ['id'=>'SP01','proname'=>'Bàn phím cơ','quantity'=>5,'price'=>850000],['id'=>'SP02','proname'=>'Chuột không dây','quantity'=>8,'price'=>420000],['id'=>'SP03','proname'=>'Màn hình 24 inch','quantity'=>3,'price'=>3250000],['id'=>'SP04','proname'=>'Tai nghe chụp tai','quantity'=>6,'price'=>690000],['id'=>'SP05','proname'=>'Webcam HD','quantity'=>4,'price'=>550000],['id'=>'SP06','proname'=>'USB 64GB','quantity'=>12,'price'=>180000],['id'=>'SP07','proname'=>'Ổ cứng SSD 1TB','quantity'=>2,'price'=>1890000],['id'=>'SP08','proname'=>'Loa Bluetooth','quantity'=>5,'price'=>740000],['id'=>'SP09','proname'=>'Miếng lót chuột','quantity'=>10,'price'=>95000],['id'=>'SP10','proname'=>'Giá đỡ laptop','quantity'=>7,'price'=>260000]
];
$productsB = [
 ['id'=>'PK01','proname'=>'Cáp USB-C','quantity'=>9,'price'=>125000.5],['id'=>'PK02','proname'=>'Bộ sạc 65W','quantity'=>4,'price'=>590000.25],['id'=>'PK03','proname'=>'Hub chuyển đổi','quantity'=>3,'price'=>780000.75],['id'=>'PK04','proname'=>'Túi chống sốc','quantity'=>6,'price'=>310000.2],['id'=>'PK05','proname'=>'Đèn bàn LED','quantity'=>5,'price'=>440000.8],['id'=>'PK06','proname'=>'Micro USB','quantity'=>2,'price'=>825000.4],['id'=>'PK07','proname'=>'Thẻ nhớ 128GB','quantity'=>8,'price'=>275000.9],['id'=>'PK08','proname'=>'Pin dự phòng','quantity'=>4,'price'=>650000.35],['id'=>'PK09','proname'=>'Kê tay bàn phím','quantity'=>7,'price'=>195000.6],['id'=>'PK10','proname'=>'Bút trình chiếu','quantity'=>3,'price'=>490000.1]
];
?>
<section class="intro-panel mb-4"><p class="text-uppercase text-primary fw-bold mb-2">Lập trình Web 1 · PHP &amp; MySQL</p><h1 class="page-title">Bài thực hành Lab 3</h1><p class="mb-0">Thực hành cấu trúc trang dùng chung, hàm PHP, lớp và đối tượng, cùng biểu mẫu gửi dữ liệu bằng GET.</p></section>
<div class="row g-3 mb-4"><div class="col-md-4"><div class="stat-card"><div class="text-secondary">Danh mục sản phẩm</div><div class="stat-value">2 danh sách</div></div></div><div class="col-md-4"><div class="stat-card"><div class="text-secondary">Mặt hàng</div><div class="stat-value">20 sản phẩm</div></div></div><div class="col-md-4"><div class="stat-card"><div class="text-secondary">Nội dung</div><div class="stat-value">Phần A–D</div></div></div></div>
<?php showProductTable($productsA, 'Danh sách sản phẩm 1'); showProductTable($productsB, 'Danh sách sản phẩm 2', 'VNĐ', 2); require __DIR__ . '/includes/footer.php'; ?>
