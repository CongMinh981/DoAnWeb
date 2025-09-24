<?php
session_start();
require '../config.php'; // file kết nối CSDL

// Nếu có thay đổi trạng thái đơn hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $order_id = (int) $_POST['order_id'];
    $status = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE orders SET status='$status' WHERE id=$order_id");
}

// Lấy danh sách đơn hàng
$sql = "SELECT o.id, o.order_date, o.total, o.status, u.fullname
        FROM orders o 
        JOIN users u ON o.user_id = u.id
        ORDER BY o.id DESC";
$orders = $conn->query($sql);
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<!-- Nội dung chính -->
<div class="admin-content">
    <div class="card p-4 shadow-sm">
        <h2 class="mb-4">📦 Quản lý đơn hàng</h2>

        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Khách hàng</th>
                    <th>Ngày đặt</th>
                    <th>Tổng</th>
                    <th>Trạng thái</th>
                    <th>Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($orders && $orders->num_rows > 0): ?>
                    <?php while ($order = $orders->fetch_assoc()): ?>
                        <tr>
                            <td><?= $order['id'] ?></td>
                            <td><?= htmlspecialchars($order['fullname']) ?></td>
                            <td><?= $order['order_date'] ?></td>
                            <td class="text-success fw-bold">
                                <?= number_format($order['total'], 0, ',', '.') ?> đ
                            </td>
                            <td>
                                <form method="post" class="d-inline">
                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="pending"   <?= ($order['status']=='pending')?'selected':'' ?>>⏳ Chờ xử lý</option>
                                        <option value="shipping" <?= ($order['status']=='shipping')?'selected':'' ?>>🚚 Đang giao</option>
                                        <option value="completed"<?= ($order['status']=='completed')?'selected':'' ?>>✅ Hoàn thành</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <a class="btn btn-info btn-sm" href="order_detail.php?id=<?= $order['id'] ?>">🔍 Xem</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">❌ Chưa có đơn hàng nào</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
