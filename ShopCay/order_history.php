<?php
session_start();
require 'config.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Nếu chưa đăng nhập thì chuyển hướng sang login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Lấy danh sách đơn hàng của user
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>

<div class="overlay">
    <div class="container">
        <h2>Lịch sử đơn hàng</h2>
        <?php if ($orders && $orders->num_rows > 0): ?>
            <?php while ($order = $orders->fetch_assoc()): ?>
                <div class="order-box" style="border:1px solid #ccc; padding:10px; margin-bottom:20px;">
                    <h3>Đơn hàng #<?= $order['id'] ?> - <?= htmlspecialchars($order['status'] ?? 'Chưa cập nhật') ?></h3>
                    <p><strong>Ngày đặt:</strong> <?= $order['order_date'] ?></p>

                    <?php
                    // Lấy chi tiết sản phẩm
                    $details_stmt = $conn->prepare("
                        SELECT od.*, p.name, p.price 
                        FROM order_details od 
                        JOIN products p ON od.product_id = p.id 
                        WHERE od.order_id = ?
                    ");
                    $details_stmt->bind_param("i", $order['id']);
                    $details_stmt->execute();
                    $details = $details_stmt->get_result();
                    $total = 0;
                    ?>
                    
                    <table border="1" width="100%" cellpadding="5" cellspacing="0">
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Số lượng</th>
                            <th>Giá</th>
                            <th>Thành tiền</th>
                        </tr>
                        <?php while ($detail = $details->fetch_assoc()):
                            $line_total = $detail['price'] * $detail['quantity'];
                            $total += $line_total;
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($detail['name']) ?></td>
                            <td><?= $detail['quantity'] ?></td>
                            <td><?= number_format($detail['price'], 0, ',', '.') ?> VND</td>
                            <td><?= number_format($line_total, 0, ',', '.') ?> VND</td>
                        </tr>
                        <?php endwhile; ?>
                        <tr>
                            <td colspan="3" style="text-align:right;"><strong>Tổng tiền:</strong></td>
                            <td><strong><?= number_format($total, 0, ',', '.') ?> VND</strong></td>
                        </tr>
                    </table>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Bạn chưa có đơn hàng nào.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>