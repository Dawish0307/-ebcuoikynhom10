<?php
$pageTitle  = 'Quản Lý Tour';
$activePage = 'tours';
include 'layout.php';

$conn = connectDB();
$msg = '';

// Xóa
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM tours WHERE id=$id");
    header('Location: tours.php?msg=deleted');
    exit;
}

// Thêm / Sửa
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = intval($_POST['id'] ?? 0);
    $name        = $conn->real_escape_string(trim($_POST['name'] ?? ''));
    $duration    = $conn->real_escape_string(trim($_POST['duration'] ?? ''));
    $description = $conn->real_escape_string(trim($_POST['description'] ?? ''));
    $image_url   = $conn->real_escape_string(trim($_POST['image_url'] ?? ''));
    $price       = floatval($_POST['price'] ?? 0);
    $max_people  = intval($_POST['max_people'] ?? 20);

    if ($id > 0) {
        $conn->query("UPDATE tours SET name='$name', duration='$duration',
            description='$description', image_url='$image_url', price=$price, max_people=$max_people
            WHERE id=$id");
        header('Location: tours.php?msg=updated');
    } else {
        $conn->query("INSERT INTO tours (name,duration,description,image_url,price,max_people)
            VALUES ('$name','$duration','$description','$image_url',$price,$max_people)");
        header('Location: tours.php?msg=added');
    }
    exit;
}

if (isset($_GET['msg'])) {
    $msgs = ['added'=>'Đã thêm tour mới.','updated'=>'Đã cập nhật tour.','deleted'=>'Đã xóa tour.'];
    $msg = $msgs[$_GET['msg']] ?? '';
}

// Lọc theo tên
$q     = $_GET['q'] ?? '';
$where = $q ? " WHERE name LIKE '%" . $conn->real_escape_string($q) . "%'" : '';
$sql   = "SELECT * FROM tours" . $where . " ORDER BY created_at DESC";
$rows  = $conn->query($sql);

// Lấy 1 tour để sửa
$editTour = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $editTour = $conn->query("SELECT * FROM tours WHERE id=".intval($_GET['edit']))->fetch_assoc();
}
?>

<?php if ($msg): ?><div class="alert alert-success">✓ <?= htmlspecialchars($msg) ?></div><?php endif; ?>

<div class="data-table-wrap">
    <div class="table-head">
        <div class="table-head-title">Danh Sách Tour (<?= $rows->num_rows ?>)</div>
        <div class="table-actions">
            <form method="GET">
                <input class="search-input" name="q" placeholder="Tìm tên tour..." value="<?= htmlspecialchars($q) ?>">
            </form>
            <button class="btn btn-primary" onclick="openModal('addModal')">+ Thêm Tour</button>
        </div>
    </div>
    <table>
        <thead><tr>
            <th>#</th><th>Ảnh</th><th>Tên tour</th><th>Thời gian</th>
            <th>Giá / khách</th><th>Số khách tối đa</th><th>Thao tác</th>
        </tr></thead>
        <tbody>
        <?php if ($rows->num_rows === 0): ?>
        <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--muted)">Không có dữ liệu.</td></tr>
        <?php else: while ($t = $rows->fetch_assoc()): ?>
        <tr>
            <td class="td-mono"><?= $t['id'] ?></td>
            <td><img src="<?= htmlspecialchars($t['image_url']) ?>" style="width:60px;height:42px;object-fit:cover;border-radius:5px;border:1px solid var(--border)"></td>
            <td><strong><?= htmlspecialchars($t['name']) ?></strong></td>
            <td class="td-muted">⏱ <?= htmlspecialchars($t['duration']) ?></td>
            <td><strong style="color:var(--accent)"><?= number_format($t['price'], 0, ',', '.') ?> đ</strong></td>
            <td class="td-mono"><?= $t['max_people'] ?></td>
            <td>
                <div style="display:flex;gap:6px;">
                    <a href="tours.php?edit=<?= $t['id'] ?>" class="btn btn-info btn-sm">Sửa</a>
                    <a href="tours.php?delete=<?= $t['id'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Xóa tour này? Mọi đơn đặt tour liên quan cũng sẽ bị xóa.')">Xóa</a>
                </div>
            </td>
        </tr>
        <?php endwhile; endif; ?>
        </tbody>
    </table>
</div>

<!-- MODAL THÊM MỚI -->
<div class="modal-overlay" id="addModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Thêm Tour Mới</h3>
            <button class="modal-close" onclick="closeModal('addModal')">✕</button>
        </div>
        <form method="POST" action="tours.php">
        <div class="modal-body">
            <div class="form-grid">
                <div class="form-group full"><label>Tên tour</label><input name="name" required placeholder="Tour Biển Đảo Quy Nhơn 1 Ngày"></div>
                <div class="form-group"><label>Thời gian</label><input name="duration" placeholder="1 ngày"></div>
                <div class="form-group"><label>Giá / khách (đ)</label><input name="price" type="number" step="1000" min="0" required placeholder="650000"></div>
                <div class="form-group"><label>Số khách tối đa</label><input name="max_people" type="number" min="1" value="20"></div>
                <div class="form-group full">
                    <label>URL ảnh</label>
                    <input name="image_url" id="add_img_url" placeholder="https://..." oninput="previewImg(this,'add_preview')">
                    <img id="add_preview" class="img-preview">
                </div>
                <div class="form-group full"><label>Mô tả</label><textarea name="description" rows="4" placeholder="Mô tả lịch trình tour..."></textarea></div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('addModal')">Hủy</button>
            <button type="submit" class="btn btn-primary">Thêm Tour</button>
        </div>
        </form>
    </div>
</div>

<!-- MODAL SỬA -->
<?php if ($editTour): ?>
<div class="modal-overlay open" id="editModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Chỉnh Sửa: <?= htmlspecialchars($editTour['name']) ?></h3>
            <button class="modal-close" onclick="window.location='tours.php'">✕</button>
        </div>
        <form method="POST" action="tours.php">
        <input type="hidden" name="id" value="<?= $editTour['id'] ?>">
        <div class="modal-body">
            <div class="form-grid">
                <div class="form-group full"><label>Tên tour</label><input name="name" required value="<?= htmlspecialchars($editTour['name']) ?>"></div>
                <div class="form-group"><label>Thời gian</label><input name="duration" value="<?= htmlspecialchars($editTour['duration']) ?>"></div>
                <div class="form-group"><label>Giá / khách (đ)</label><input name="price" type="number" step="1000" min="0" required value="<?= $editTour['price'] ?>"></div>
                <div class="form-group"><label>Số khách tối đa</label><input name="max_people" type="number" min="1" value="<?= $editTour['max_people'] ?>"></div>
                <div class="form-group full">
                    <label>URL ảnh</label>
                    <input name="image_url" id="edit_img_url" value="<?= htmlspecialchars($editTour['image_url']) ?>" oninput="previewImg(this,'edit_preview')">
                    <img id="edit_preview" class="img-preview" src="<?= htmlspecialchars($editTour['image_url']) ?>" style="display:<?= $editTour['image_url']?'block':'none' ?>">
                </div>
                <div class="form-group full"><label>Mô tả</label><textarea name="description" rows="4"><?= htmlspecialchars($editTour['description']) ?></textarea></div>
            </div>
        </div>
        <div class="modal-footer">
            <a href="tours.php" class="btn btn-outline">Hủy</a>
            <button type="submit" class="btn btn-primary">Lưu Thay Đổi</button>
        </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
function previewImg(input, previewId) {
    var img = document.getElementById(previewId);
    if (input.value) { img.src = input.value; img.style.display = 'block'; }
    else { img.style.display = 'none'; }
}
</script>

<?php $conn->close(); include 'layout_end.php'; ?>