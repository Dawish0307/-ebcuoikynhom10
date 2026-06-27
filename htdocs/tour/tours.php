<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';

require_once '../config/database.php';
$conn = connectDB();

// 1. Lấy từ khóa tìm kiếm từ URL (nếu có)
$search = $_GET['search'] ?? '';

// 2. Thay đổi câu lệnh SQL để hỗ trợ tìm kiếm
if ($search != "") {
    // Nếu có nhập từ khóa, tìm kiếm theo tên hoặc mô tả tour
    $sql = "SELECT * FROM tours WHERE name LIKE '%$search%' OR description LIKE '%$search%' ORDER BY price ASC";
} else {
    // Nếu không nhập gì, lấy toàn bộ tour
    $sql = "SELECT * FROM tours ORDER BY price ASC";
}

$result = $conn->query($sql);
$tours = [];
while ($row = $result->fetch_assoc()) {
    $tours[] = $row;
}
$conn->close();
?>
<html>
<head>
    <title>Đặt Tour - Du Lịch Gia Lai</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/destinations.css">
    <link rel="stylesheet" href="../css/tours.css">
</head>
<body>

<nav class="navbar">
    <a href="../index.php">
        <div class="logo">GIA LAI <span>TOURISM</span> <span class ="b">NÈ</span></div>
    </a>
    <ul class="menu">
        <li><a href="/index.php">TRANG CHỦ</a></li>
        <li><a href="/map.php">BẢN ĐỒ</a></li>
        <li class="has-dropdown">
            <a href="/about.php">GIỚI THIỆU</a>
            <ul class="dropdown-menu">
                <li><a href="/about.php#tong-quan">Tổng Quan</a></li>
                <li><a href="/about.php#lich-su">Lịch Sử Hình Thành & Phát Triển</a></li>
            </ul>
        </li>
        <li><a href="/dt/destinations.php">ĐIỂM ĐẾN</a></li>
        <li><a href="tour/tours.php"class="active">ĐẶT TOUR</a></li>
        <?php if ($isLoggedIn): ?>
        <li><a href="my-bookings.php">TOUR CỦA TÔI</a></li>
        <?php endif; ?>
        <li><a href="/contact.php">LIÊN HỆ</a></li>
    </ul>
    <div class="nav-user">
        <?php if ($isLoggedIn): ?>
            <span class="user-name">Xin chào, <?= htmlspecialchars($userName) ?></span>
            <a href="../api/auth.php?action=logout" class="btn-logout">Đăng Xuất</a>
        <?php else: ?>
            <a href="../login.php">Đăng Nhập</a>
            <a href="../register.php" class="btn-register">Đăng Ký</a>
        <?php endif; ?>
    </div>
</nav>

<div class="dest-header">
    <h1>Đặt Tour Du Lịch</h1>
    <p>Chọn tour phù hợp và đặt chỗ ngay hôm nay</p>
</div>

<div class="tour-search-container">
    <form action="tours.php" method="GET" class="tour-search-form">
        <input type="text" name="search" placeholder="Nhập tên tour hoặc địa điểm cần tìm..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Tìm Kiếm</button>
        
    </form>
</div>

<div class="dest-container" style="padding: 30px 20px 60px;">

    <?php if (count($tours) === 0): ?>
        <div style="text-align:center; padding:60px 0; color:#888;">
            <p style="font-size:16px;">Không tìm thấy tour nào phù hợp với từ khóa "<strong><?= htmlspecialchars($search) ?></strong>".</p>
        </div>
    <?php else: ?>

    <div class="dest-grid">
        <?php foreach ($tours as $t): ?>
        <div class="dest-card">
            <div class="dest-card-img">
                <img src="<?= htmlspecialchars($t['image_url']) ?>" alt="<?= htmlspecialchars($t['name']) ?>" loading="lazy">
                <span class="dest-region-tag">⏱ <?= htmlspecialchars($t['duration']) ?></span>
            </div>
            <div class="dest-card-body">
                <h3><?= htmlspecialchars($t['name']) ?></h3>
                <p class="dest-desc"><?= htmlspecialchars($t['description']) ?></p>
                <p class="tour-price"><?= number_format($t['price'], 0, ',', '.') ?> đ / khách</p>
                <a href="booking.php?tour_id=<?= $t['id'] ?>" class="dest-btn">Đặt Tour Ngay</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php endif; ?>
</div>

<footer class="footer">
    <div class="footer-grid">
        <div>
            <div class="brand-name">⛰ GIA LAI TOURISM</div>
            <p>Năm Du Lịch Quốc Gia 2026<br>"Đại Ngàn Chạm Biển Xanh"</p>
        </div>
        <div>
            <h4>Khám Phá</h4>
            <ul>
                <li><a href="../about.php">Giới Thiệu</a></li>
                <li><a href="destinations.php">Điểm Đến</a></li>
                <li><a href="tours.php">Đặt Tour</a></li>
                <li><a href="../contact.php">Liên Hệ</a></li>
            </ul>
        </div>
        <div>
            <h4>Tài Khoản</h4>
            <ul>
                <li><a href="../login.php">Đăng Nhập</a></li>
                <li><a href="../register.php">Đăng Ký</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© 2026 Gia Lai Tourism — Sở Du Lịch tỉnh Gia Lai</p>
    </div>
</footer>

</body>
</html>