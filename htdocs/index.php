<?php
// Hiện lỗi cụ thể khi debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
$isAdmin = ($_SESSION['user_role'] ?? '') === 'admin';

// Lấy 4 điểm đến nổi bật nhất từ database (xếp theo điểm đánh giá)
require_once 'config/database.php';
$conn = connectDB();

$diemDen = array();
$sql = "SELECT name, image_url, description FROM destinations ORDER BY rating DESC LIMIT 4";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $diemDen[] = $row;
    }
}

$conn->close();
?>
<html>
<head>
    <title>Du Lịch Gia Lai</title>
    <link href="https://fonts.googleapis.com/css2?family=Pinyon+Script&family=Great+Vibes&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    
</head>
<body>
<?php if (isset($_SESSION['msg'])): ?>
    <div class="msg-top success"><?= htmlspecialchars($_SESSION['msg']) ?></div>
    <?php unset($_SESSION['msg']); ?>
<?php endif; ?>
<!-- NAVBAR -->
<nav class="navbar navbar-transparent">
    <a href="index.php">
        <div class="logo">GIA LAI <span>TOURISM</span> <span class ="b">NÈ</span></div>
    </a>

    <ul class="menu">
        <li><a href="index.php" class="active">TRANG CHỦ</a></li>
        <li><a href="map.php">BẢN ĐỒ</a></li>
        <li class="has-dropdown">
            <a href="about.php">GIỚI THIỆU</a>
            <ul class="dropdown-menu">
                <li><a href="about.php#tong-quan">Tổng Quan</a></li>
                <li><a href="about.php#lich-su">Lịch Sử Hình Thành & Phát Triển</a></li>
            </ul>
        </li>
        <li><a href="/dt/destinations.php">ĐIỂM ĐẾN</a></li>
        <li><a href="/tour/tours.php">ĐẶT TOUR</a></li>
        <li><a href="contact.php">LIÊN HỆ</a></li>
    </ul>

    <!-- Thanh tìm kiếm -->
    <!-- <form class="search-bar" action="dt/destinations.php" method="GET" id="searchForm">
        <input type="text" name="q" id="searchInput" class="search-input" placeholder="Tìm địa điểm, sự kiện..." autocomplete="off">
        <button type="submit" class="search-toggle" id="searchToggle">🔍</button>
    </form> -->

    <!-- User -->
    <div class="nav-user">

        <?php if ($isLoggedIn): ?>
            <div class="nav-user">
                    <span class="user-name">Xin chào, <?= htmlspecialchars($userName) ?></span>
                    <?php if ($isAdmin): ?>
                        <a href="admin/index.php" class="btn-admin">Quản Lý</a>
                    <?php endif; ?>
                    <a href="api/auth.php?action=logout" class="btn-logout">Đăng Xuất</a>
            </div>
        <?php else: ?>
            <a href="login.php">Đăng Nhập</a>
            <a href="register.php" class="btn-register">Đăng Ký</a>
        <?php endif; ?>
    </div>
</nav>

<section class="t1">
    <div class="t1-text">
        <h1>Đại Ngàn</h1>
        <h2>chạm</h2>
        <h1 class ="bx">Biển Xanh</h1> 
        <a href="dt/destinations.php" class="btn-t1">Khám Phá Ngay</a>
        
        <a href="about.php" class="btn-t1-outline">Tìm Hiểu Thêm</a>
    </div>
</section>

<!-- GIỚI THIỆU NGẮN -->
<section class="gt">
    <h2 class="gt-title">Gia Lai Có Gì?</h2>
    <p class="gt-text">
        Gia Lai là vùng đất sở hữu cả núi rừng đại ngàn và biển xanh cát trắng.
        Đến đây, bạn có thể khám phá những bãi biển hoang sơ, leo núi ngắm bình minh,
        thưởng thức hải sản tươi ngon và tìm hiểu văn hóa của người dân bản địa.
    </p>
</section>

<!-- ĐIỂM ĐẾN NỔI BẬT -->
<section class="dd">
    <h2 class="dd-title">Điểm Đến Nổi Bật</h2>
    <div class="dd-grid">
        <?php if (count($diemDen) > 0): ?>
            <?php foreach ($diemDen as $dd): ?>
                <div class="dd-card">
                    <img src="<?= htmlspecialchars($dd['image_url']) ?>" alt="<?= htmlspecialchars($dd['name']) ?>">
                    <h3><?= htmlspecialchars($dd['name']) ?></h3>
                    <p><?= htmlspecialchars($dd['description']) ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Chưa có điểm đến nào trong database.</p>
        <?php endif; ?>
    </div>
    <a href="dt/destinations.php" class="btn-dd">Xem Tất Cả Điểm Đến</a>
</section>

<!-- THỐNG KÊ -->
<div class="sl">
    <div class="sl-1">
        <span class="num">Số liệu</span>
        <span class="label">Lượt Khách 2025</span>
    </div>
    <div class="sl-1">
        <span class="num">Top</span>
        <span class="label">Điểm Đến Thế Giới</span>
    </div>
    <div class="sl-1">
        <span class="num">2</span>
        <span class="label">Sân Bay</span>
    </div>
</div>



<!-- GỢI Ý HÀNH TRÌNH -->
<section class="journey">
    <h2 class="journey-title">Một Hành Trình - Hai Trải Nghiệm</h2>
    <p class="journey-sub">Sáng lặn biển, chiều chinh phục đại ngàn - chỉ cách nhau khoảng 3 giờ xe chạy.</p>

    <div class="journey-grid">
        <div class="journey-card sea">
            <span class="journey-time">SÁNG</span>
            <span class="journey-icon"></span>
            <h3>Lặn Biển - Tắm Nắng</h3>
            <p>Eo Gió, Kỳ Co, Hòn Khô - đắm mình trong làn nước trong xanh và cát trắng mịn.</p>
        </div>

        <div class="journey-arrow">→</div>

        <div class="journey-card mountain">
            <span class="journey-time">CHIỀU</span>
            <span class="journey-icon"></span>
            <h3>Trekking Đại Ngàn</h3>
            <p>Chư Đăng Ya, Biển Hồ, thác K50 - chinh phục núi lửa, hít hà không khí cao nguyên.</p>
        </div>

        <div class="journey-arrow">→</div>

        <div class="journey-card culture">
            <span class="journey-time">TỐI</span>
            <span class="journey-icon"></span>
            <h3>Cồng Chiêng - Ẩm Thực</h3>
            <p>Cơm lam, gà nướng, rượu cần cùng điệu cồng chiêng ngân vang giữa buôn làng.</p>
        </div>
    </div>

    <a href="tour/tours.php" class="btn-journey">Đặt Tour Hành Trình Này</a>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-grid">
        <div>
            <div class="brand-name">⛰ GIA LAI TOURISM</div>
            <p>Năm Du Lịch Quốc Gia 2026<br>"Đại Ngàn Chạm Biển Xanh"</p>
        </div>
        <div>
            <h4>Điểm Đến</h4>
            <ul>
                <li><a href="#">Eo Gió - Kỳ Co</a></li>
                <li><a href="#">Ghềnh Ráng Tiên Sa</a></li>
                <li><a href="#">Hòn Khô</a></li>
                <li><a href="#">Cù Lao Xanh</a></li>
            </ul>
        </div>
        <div>
            <h4>Hỗ Trợ</h4>
            <ul>
                <li><a href="#">Đặt Tour</a></li>
                <li><a href="#">Đặt Phòng</a></li>
                <li><a href="#">Thuê Xe</a></li>
                <li><a href="contact.php">Liên Hệ</a></li>
            </ul>
        </div>
        <div>
            <h4>Tài Khoản</h4>
            <ul>
                <li><a href="login.php">Đăng Nhập</a></li>
                <li><a href="register.php">Đăng Ký</a></li>
                <li><a href="profile.php">Hồ Sơ</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>2026 Gia Lai Tourism — Sở Du Lịch tỉnh Gia Lai</p>
    </div>
</footer>

<script src="js/main.js"></script>
</body>

</html>