<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userName   = $_SESSION['user_name'] ?? '';
$userId     = $_SESSION['user_id'] ?? null;

// Bắt buộc đăng nhập mới xem được tour đã đặt
if (!$isLoggedIn) {
    header('Location: ../login.php');
    exit;
}

require_once '../config/database.php';
$conn = connectDB();

// Lấy toàn bộ tour mà user này đã đặt, kèm thông tin tour (tên, ảnh, thời gian)
$stmt = $conn->prepare("
    SELECT b.*, t.name AS tour_name, t.image_url, t.duration
    FROM bookings b
    JOIN tours t ON b.tour_id = t.id
    WHERE b.user_id = ?
    ORDER BY b.id DESC
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$conn->close();
$method = $_SERVER['REQUEST_METHOD'];
// Đổi tên phương thức thanh toán sang tiếng Việt cho dễ đọc
function paymentLabel($method) {
    return $method === 'banking' ? 'Chuyển khoản ngân hàng' : 'Thanh toán khi tour khởi hành (COD)';
}
?>
<html>
<head>
    <title>Tour Của Tôi - Du Lịch Gia Lai</title>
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
        <li><a href="tours.php">ĐẶT TOUR</a></li>
        <?php if ($isLoggedIn): ?>
        <li><a href="my-bookings.php"class="active">TOUR CỦA TÔI</a></li>
        <?php endif; ?>
        <li><a href="/contact.php">LIÊN HỆ</a></li>
    </ul>
    <div class="nav-user">
        <span class="user-name">Xin chào, <?= htmlspecialchars($userName) ?></span>
        <a href="../api/auth.php?action=logout" class="btn-logout">Đăng Xuất</a>
    </div>
</nav>

<div class="dest-header">
    <h1>Tour Của Tôi</h1>
    <p>Danh sách các tour bạn đã đặt</p>
</div>

<div class="dest-container" style="padding: 30px 20px 60px; max-width: 800px;">

    <?php if (count($bookings) === 0): ?>
        <div style="text-align:center; padding:60px 0; color:#888;">
            <p style="font-size:16px;">Bạn chưa đặt tour nào.</p>
            <a href="tours.php" class="dest-btn" style="display:inline-block; margin-top:14px;">Khám Phá Tour Ngay</a>
        </div>
    <?php else: ?>

        <?php foreach ($bookings as $b): ?>
        <div class="booking-box booking-history-item">
            <div class="booking-history-head">
                <img src="<?= htmlspecialchars($b['image_url']) ?>" alt="<?= htmlspecialchars($b['tour_name']) ?>" class="booking-history-img">
                <div>
                    <h2><?= htmlspecialchars($b['tour_name']) ?></h2>
                    <p>⏱ <?= htmlspecialchars($b['duration']) ?></p>
                    <p>Mã đặt tour: <strong>#<?= $b['id'] ?></strong></p>
                </div>
            </div>

            <div class="booking-history-detail">
                <p>Số khách: <strong><?= $b['num_people'] ?></strong></p>
                <p>Tổng tiền: <strong><?= number_format($b['total_price'], 0, ',', '.') ?> đ</strong></p>
                <p>Thanh toán: <strong><?= paymentLabel($b['payment_method']) ?></strong></p>
                <p>Người đặt: <strong><?= htmlspecialchars($b['full_name']) ?></strong> - <?= htmlspecialchars($b['phone']) ?></p>
            </div>
        </div>
        <?php endforeach; ?>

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