<?php
// admin/order_detail.php
if (session_status() === PHP_SESSION_NONE) session_start();
require '../config.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Lấy ID đơn hàng
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>❌ ID đơn hàng không hợp lệ.</div></div>";
    include 'includes/footer.php';
    exit;
}
$order_id = intval($_GET['id']);

// Lấy thông tin đơn hàng + tổng tiền
$sql = "SELECT o.id, o.user_id, o.order_date, o.status,
               u.username, u.fullname, u.email,
               SUM(od.quantity * od.price) AS total_price
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        LEFT JOIN order_details od ON o.id = od.order_id
        WHERE o.id = ?
        GROUP BY o.id";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    echo "<div class='container mt-4'><div class='alert alert-warning'>⚠️ Không tìm thấy đơn hàng.</div></div>";
    include 'includes/footer.php';
    exit;
}

// Lấy chi tiết sản phẩm
$sql_items = "SELECT od.product_id, od.quantity, od.price, 
                     p.name, p.image
              FROM order_details od
              LEFT JOIN products p ON od.product_id = p.id
              WHERE od.order_id = ?";
$stmt_items = $conn->prepare($sql_items);
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$result_items = $stmt_items->get_result();
?>

<link rel="stylesheet" href="../assets/css/admin.css">

<div class="container mt-4">
  <div class="admin-content">
  <div class="order-card">
    <h2 class="order-title">📦 Chi tiết đơn hàng #<?= $order['id'] ?></h2>

    <!-- Thông tin khách -->
    <div class="order-info mb-4">
      <h5>👤 Thông tin khách hàng</h5>
      <ul class="list-group">
        <li class="list-group-item"><b>Tài khoản:</b> <?= htmlspecialchars($order['username']) ?></li>
        <li class="list-group-item"><b>Họ tên:</b> <?= htmlspecialchars($order['fullname']) ?></li>
        <li class="list-group-item"><b>Email:</b> <?= htmlspecialchars($order['email']) ?></li>
      </ul>
    </div>

    <!-- Thông tin đơn -->
    <div class="order-info mb-4">
      <h5>📝 Thông tin đơn hàng</h5>
      <ul class="list-group">
        <li class="list-group-item"><b>Ngày đặt:</b> <?= $order['order_date'] ?></li>
        <li class="list-group-item">
          <b>Trạng thái:</b> 
          <span class="status-badge <?= $order['status'] ?>">
            <?= $order['status']=='pending'?'⏳ Chờ xử lý':($order['status']=='shipping'?'🚚 Đang giao':'✅ Hoàn thành') ?>
          </span>
        </li>
        <li class="list-group-item">
          <b>Tổng tiền:</b> 
          <span class="text-danger fw-bold">
            <?= number_format($order['total_price'], 0, ',', '.') ?>₫
          </span>
        </li>
      </ul>
    </div>

    <!-- Danh sách sản phẩm -->
    <div>
      <h5>🛒 Sản phẩm trong đơn</h5>
      <table class="table table-bordered table-order text-center align-middle mt-2">
        <thead>
          <tr>
            <th>Ảnh</th>
            <th>Sản phẩm</th>
            <th>Số lượng</th>
            <th>Giá</th>
            <th>Tổng</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $grand_total = 0;
          while ($item = $result_items->fetch_assoc()): 
              $total = $item['quantity'] * $item['price'];
              $grand_total += $total;
          ?>
            <tr>
              <td><img src="../uploads/<?= htmlspecialchars($item['image']) ?>" width="60" class="rounded"></td>
              <td><?= htmlspecialchars($item['name']) ?></td>
              <td><?= $item['quantity'] ?></td>
              <td><?= number_format($item['price'], 0, ',', '.') ?>₫</td>
              <td class="fw-bold"><?= number_format($total, 0, ',', '.') ?>₫</td>
            </tr>
          <?php endwhile; ?>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="4" class="text-end fw-bold">Tổng cộng:</td>
            <td class="fw-bold text-danger"><?= number_format($grand_total, 0, ',', '.') ?>₫</td>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- Nút quay lại -->
    <div class="mt-3">
      <a href="orders.php" class="btn btn-secondary back-btn">⬅ Quay lại</a>
    </div>
  </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
