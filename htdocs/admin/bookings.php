<?php
$pageTitle  = 'Quản Lý Đặt Tour';
$activePage = 'bookings';
include 'layout.php';
$conn = connectDB();
$msg = '';
$pendingBookings = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE status='pending'")->fetch_assoc()['c'] ?? 0;


if (isset($_GET['status']) && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $status = $_GET['status'];
    if (in_array($status, ['pending','paid','cancelled'])) {
        $conn->query("UPDATE bookings SET status='".$conn->real_escape_string($status)."' WHERE id=$id");
        header('Location: bookings.php?msg=updated');
        exit;
    }
}
// Xóa
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $conn->query("DELETE FROM bookings WHERE id=".intval($_GET['delete']));
    header('Location: bookings.php?msg=deleted');
    exit;
}

if (isset($_GET['msg'])) {
    $msgs = ['updated'=>'Đã cập nhật trạng thái đơn.','deleted'=>'Đã xóa đơn đặt tour.'];
    $msg = $msgs[$_GET['msg']] ?? '';
}

// Số liệu tổng quan
$totalBookings = $conn->query("SELECT COUNT(*) as c FROM bookings")->fetch_assoc()['c'];
$paidCount     = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE status='paid'")->fetch_assoc()['c'];
$cancelCount   = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE status='cancelled'")->fetch_assoc()['c'];
$revenue       = $conn->query("SELECT SUM(total_price) as s FROM bookings WHERE status='paid'")->fetch_assoc()['s'] ?? 0;

// Lọc theo trạng thái
$filter = $_GET['filter'] ?? 'all';
$where  = $filter !== 'all' ? " WHERE b.status='".$conn->real_escape_string($filter)."'" : '';
$sql = "SELECT b.*, t.name as tour_name
        FROM bookings b
        JOIN tours t ON b.tour_id = t.id
        $where
        ORDER BY b.created_at DESC";
$rows = $conn->query($sql);

$statusLabel = ['pending'=>'Chờ xử lý','paid'=>'Đã thanh toán','cancelled'=>'Đã hủy'];
$statusBadge = ['pending'=>'badge-yellow','paid'=>'badge-green','cancelled'=>'badge-red'];
$payLabel    = ['cod'=>'COD','banking'=>'Chuyển khoản'];
?>

<?php if ($msg): ?><div class="alert alert-success">✓ <?= htmlspecialchars($msg) ?></div><?php endif; ?>

<!-- STAT CARDS -->
<div class="stat-grid">
    <div class="stat-card green">
        <div class="stat-label">Tổng Đơn</div>
        <div class="stat-value"><?= $totalBookings ?></div>
    </div>
    <div class="stat-card yellow">
        <div class="stat-label">Chờ Xử Lý</div>
        <div class="stat-value"><?= $pendingBookings ?></div>
    </div>
    <div class="stat-card blue">
        <div class="stat-label">Đã Thanh Toán</div>
        <div class="stat-value"><?= $paidCount ?></div>
    </div>
    <div class="stat-card red">
        <div class="stat-label">Doanh Thu (đã thu)</div>
        <div class="stat-value" style="font-size:20px"><?= number_format($revenue, 0, ',', '.') ?> đ</div>
    </div>
</div>

<div class="data-table-wrap">
    <div class="table-head">
        <div class="table-head-title">Danh Sách Đơn Đặt Tour (<?= $rows->num_rows ?>)</div>
        <div class="table-actions">
            <div class="filter-tabs">
                <a href="bookings.php?filter=all"       class="filter-tab <?= $filter==='all'       ?'active':'' ?>">Tất cả</a>
                <a href="bookings.php?filter=pending"    class="filter-tab <?= $filter==='pending'    ?'active':'' ?>">Chờ xử lý</a>
                <a href="bookings.php?filter=paid"       class="filter-tab <?= $filter==='paid'       ?'active':'' ?>">Đã thanh toán</a>
                <a href="bookings.php?filter=cancelled"  class="filter-tab <?= $filter==='cancelled'  ?'active':'' ?>">Đã hủy</a>
            </div>
        </div>
    </div>
    <table>
        <thead><tr>
            <th>#</th><th>Tour</th><th>Khách hàng</th><th>SĐT</th>
            <th>Số khách</th><th>Tổng tiền</th><th>Thanh toán</th><th>Trạng thái</th><th>Thời gian</th><th>Thao tác</th>
        </tr></thead>
        <tbody>
        <?php if ($rows->num_rows === 0): ?>
        <tr><td colspan="10" style="text-align:center;padding:40px;color:var(--muted)">Không có đơn đặt tour nào.</td></tr>
        <?php else: while ($b = $rows->fetch_assoc()): ?>
        <tr>
            <td class="td-mono">#<?= $b['id'] ?></td>
            <td><strong><?= htmlspecialchars($b['tour_name']) ?></strong></td>
            <td><?= htmlspecialchars($b['full_name']) ?><br><span class="td-muted"><?= htmlspecialchars($b['email'] ?: '—') ?></span></td>
            <td class="td-muted"><?= htmlspecialchars($b['phone']) ?></td>
            <td class="td-mono"><?= $b['num_people'] ?></td>
            <td><strong style="color:var(--accent)"><?= number_format($b['total_price'], 0, ',', '.') ?> đ</strong></td>
            <td><span class="badge badge-gray"><?= $payLabel[$b['payment_method']] ?? $b['payment_method'] ?></span></td>
            <td><span class="badge <?= $statusBadge[$b['status']] ?? 'badge-gray' ?>"><?= $statusLabel[$b['status']] ?? $b['status'] ?></span></td>
            <td class="td-muted"><?= date('d/m/Y H:i', strtotime($b['created_at'])) ?></td>
            <td>
                <div style="display:flex;gap:5px;flex-wrap:wrap;">
                    <?php if ($b['status'] !== 'paid'): ?>
                    <a href="bookings.php?status=paid&id=<?= $b['id'] ?>" class="btn btn-info btn-sm" title="Xác nhận đã thanh toán">✓ Đã thu</a>
                    <?php endif; ?>
                    <?php if ($b['status'] !== 'cancelled'): ?>
                    <a href="bookings.php?status=cancelled&id=<?= $b['id'] ?>" class="btn btn-outline btn-sm"
                       onclick="return confirm('Hủy đơn đặt tour này?')">Hủy</a>
                    <?php endif; ?>
                    <a href="bookings.php?delete=<?= $b['id'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Xóa vĩnh viễn đơn này?')">🗑</a>
                </div>
            </td>
        </tr>
        <?php endwhile; endif; ?>
        </tbody>
    </table>
</div>

<?php $conn->close(); include 'layout_end.php'; ?>