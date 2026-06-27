<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userName   = $_SESSION['user_name'] ?? '';
$userId     = $_SESSION['user_id'] ?? null;

require_once '../config/database.php';
$conn = connectDB();

// Phòng trường hợp session cũ còn user_id nhưng tài khoản đã không còn trong database
// (ví dụ sau khi chạy lại database.sql) -> tránh lỗi khóa ngoại khi đặt tour
if ($userId) {
    $checkUser = $conn->prepare("SELECT id FROM users WHERE id = ?");
    $checkUser->bind_param("i", $userId);
    $checkUser->execute();
    if ($checkUser->get_result()->num_rows === 0) {
        $userId = null;
    }
}

// Lấy id tour từ URL
$tourId = intval($_GET['tour_id'] ?? 0);
if ($tourId === 0) {
    header('Location: tours.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM tours WHERE id = ?");
$stmt->bind_param("i", $tourId);
$stmt->execute();
$tour = $stmt->get_result()->fetch_assoc();

if (!$tour) {
    header('Location: tours.php');
    exit;
}

$errorMsg = '';
$bookingDone = false;
$booking = null;

// Xử lý khi người dùng bấm "Xác Nhận Đặt Tour"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $numPeople = intval($_POST['num_people'] ?? 1);
    $paymentMethod = $_POST['payment_method'] ?? 'cod';

    if (empty($fullName) || empty($phone)) {
        $errorMsg = 'Vui lòng nhập đầy đủ họ tên và số điện thoại.';
    } elseif ($numPeople < 1 || $numPeople > $tour['max_people']) {
        $errorMsg = 'Số lượng khách phải từ 1 đến ' . $tour['max_people'] . ' người.';
    } elseif (!in_array($paymentMethod, ['cod', 'banking'])) {
        $errorMsg = 'Phương thức thanh toán không hợp lệ.';
    } else {
        $totalPrice = $tour['price'] * $numPeople;

        $ins = $conn->prepare("INSERT INTO bookings (tour_id, user_id, full_name, phone, email, num_people, total_price, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $ins->bind_param("iisssids", $tourId, $userId, $fullName, $phone, $email, $numPeople, $totalPrice, $paymentMethod);

        if ($ins->execute()) {
            $bookingDone = true;
            $booking = [
                'id' => $ins->insert_id,
                'full_name' => $fullName,
                'num_people' => $numPeople,
                'total_price' => $totalPrice,
                'payment_method' => $paymentMethod
            ];
        } else {
            $errorMsg = 'Đặt tour thất bại, vui lòng thử lại.';
        }
    }
}

$conn->close();
?>
<html>
<head>
    <title>Đặt Tour: <?= htmlspecialchars($tour['name']) ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/destinations.css">
    <link rel="stylesheet" href="../css/tours.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="../index.php">
        <div class="logo">GIA LAI <span>TOURISM</span> <span class ="b">NÈ</span></div>
    </a>
    <ul class="menu">
        <li><a href="../index.php">TRANG CHỦ</a></li>
        <li><a href="../map.php">BẢN ĐỒ</a></li>
        <li><a href="../about.php">GIỚI THIỆU</a></li>
        <li><a href="destinations.php">ĐIỂM ĐẾN</a></li>
        <li><a href="tours.php" class="active">ĐẶT TOUR</a></li>
        <?php if ($isLoggedIn): ?>
        <li><a href="my-bookings.php">TOUR CỦA TÔI</a></li>
        <?php endif; ?>
        <li><a href="../contact.php">LIÊN HỆ</a></li>
    </ul>
    <div class="nav-user">
        <?php if ($isLoggedIn): ?>
            <span class="user-name">Xin chào, <?= htmlspecialchars($userName) ?></span>
            <a href="../index.php?action=logout" class="btn-logout">Đăng Xuất</a>
        <?php else: ?>
            <a href="../login.php">Đăng Nhập</a>
            <a href="../register.php" class="btn-register">Đăng Ký</a>
        <?php endif; ?>
    </div>
</nav>

<div class="dest-container booking-wrap">

    <?php if ($bookingDone): ?>

        <!-- KẾT QUẢ ĐẶT TOUR THÀNH CÔNG -->
        <div class="booking-box booking-success">
            <h2>🎉 Đặt Tour Thành Công!</h2>
            <p>Mã đặt tour của bạn là: <strong>#<?= $booking['id'] ?></strong></p>
            <p>Khách hàng: <strong><?= htmlspecialchars($booking['full_name']) ?></strong></p>
            <p>Số khách: <strong><?= $booking['num_people'] ?></strong></p>
            <p>Tổng tiền: <strong><?= number_format($booking['total_price'], 0, ',', '.') ?> đ</strong></p>

            <?php if ($booking['payment_method'] === 'banking'): ?>
                <div class="booking-bank-info">
                    <h3>Thông Tin Chuyển Khoản</h3>
                    <p>Ngân hàng: <strong>Vietcombank</strong></p>
                    <p>Số tài khoản: <strong>1799492559</strong></p>
                    <p>Chủ tài khoản: <strong>TRAN TAN DAT</strong></p>
                    <p>Nội dung chuyển khoản: <strong>DATTOUR <?= $booking['id'] ?></strong></p>
                    <p style="color:#888; font-size:13px; margin-top:10px;">
                        Sau khi chuyển khoản, nhân viên sẽ xác nhận đơn của bạn trong vòng 24h.
                    </p>
                </div>
            <?php else: ?>
                <p style="color:#888; font-size:13px;">
                    Bạn đã chọn thanh toán khi tour khởi hành (COD). Nhân viên sẽ liên hệ xác nhận lịch trình sớm nhất.
                </p>
            <?php endif; ?>

            <a href="tours.php" class="dest-btn" style="display:inline-block; margin-top:16px;">Xem Thêm Tour Khác</a>
        </div>

    <?php else: ?>

        <!-- THÔNG TIN TOUR -->
        <div class="booking-box">
            <h2><?= htmlspecialchars($tour['name']) ?></h2>
            <img src="<?= htmlspecialchars($tour['image_url']) ?>" alt="<?= htmlspecialchars($tour['name']) ?>" class="booking-img">
            <p><?= nl2br(htmlspecialchars($tour['description'])) ?></p>
            <p>⏱ Thời gian: <strong><?= htmlspecialchars($tour['duration']) ?></strong></p>
            <p>💰 Giá: <strong><?= number_format($tour['price'], 0, ',', '.') ?> đ / khách</strong></p>
        </div>

        <!-- FORM ĐẶT TOUR -->
        <div class="booking-box">
            <h2>Thông Tin Đặt Tour</h2>

            <?php if ($errorMsg): ?>
                <p style="color:red; margin-bottom:14px;"><?= htmlspecialchars($errorMsg) ?></p>
            <?php endif; ?>

            <form method="POST" action="booking.php?tour_id=<?= $tourId ?>">
                <div class="form-group">
                    <label>Họ và tên</label>
                    <input type="text" name="full_name" value="<?= htmlspecialchars($userName) ?>" required>
                </div>
                <div class="form-group">
                    <label>Số điện thoại</label>
                    <input type="text" name="phone" required>
                </div>
                <div class="form-group">
                    <label>Email (không bắt buộc)</label>
                    <input type="email" name="email">
                </div>
                <div class="form-group">
                    <label>Số lượng khách</label>
                    <input type="number" name="num_people" value="1" min="1" max="<?= $tour['max_people'] ?>" required>
                </div>
                <div class="form-group">
                    <label>Phương thức thanh toán</label>
                    <label class="pay-option">
                        <input type="radio" name="payment_method" value="cod" checked>
                        Thanh toán khi tour khởi hành (COD)
                    </label>
                    <label class="pay-option">
                        <input type="radio" name="payment_method" value="banking">
                        Chuyển khoản ngân hàng
                    </label>
                </div>
                <button type="submit" class="dest-btn">Xác Nhận Đặt Tour</button>
            </form>
        </div>

    <?php endif; ?>

</div>

<!-- FOOTER -->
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