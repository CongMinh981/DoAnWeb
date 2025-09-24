<?php
session_start();
include 'config.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="overlay">
    <div class="container">
        <?php
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            echo "<p class='message'>Giỏ hàng trống. <a href='index.php'>Mua ngay</a></p>";
        } else {
            $user_id = $_SESSION['user_id'];

            // Hiển thị giỏ hàng
            echo "<h2 class='section-title'>🛒 Giỏ hàng của bạn</h2>";
            echo "<table class='cart-table'>";
            echo "<tr><th>Sản phẩm</th><th>Số lượng</th><th>Giá</th><th>Tổng</th></tr>";
            $total = 0;
            foreach ($_SESSION['cart'] as $product_id => $quantity) {
                $stmt = $conn->prepare("SELECT name, price FROM products WHERE id=?");
                $stmt->bind_param("i", $product_id);
                $stmt->execute();
                $result = $stmt->get_result()->fetch_assoc();
                $subtotal = $result['price'] * $quantity;
                $total += $subtotal;
                echo "<tr>
                        <td>{$result['name']}</td>
                        <td>{$quantity}</td>
                        <td>" . number_format($result['price']) . "</td>
                        <td>" . number_format($subtotal) . "</td>
                      </tr>";
            }
            echo "<tr><td colspan='3'><b>Tổng thanh toán</b></td><td><b>" . number_format($total) . "</b></td></tr>";
            echo "</table>";

            // Form thanh toán
            echo "<h2 class='section-title'>💳 Thanh toán</h2>";
            echo "<form method='post' class='checkout-form'>";
            echo "<label>Họ tên:</label><input type='text' name='fullname' required>";
            echo "<label>Email:</label><input type='email' name='email' required>";
            echo "<label>Địa chỉ:</label><textarea name='address' required></textarea>";
            echo "<button type='submit' name='checkout' class='checkout-btn'>Xác nhận thanh toán <i class='fa fa-credit-card'></i></button>";
            echo "</form>";

            // Xử lý thanh toán
            if (isset($_POST['checkout'])) {
                $fullname = trim($_POST['fullname']);
                $email = trim($_POST['email']);
                $address = trim($_POST['address']);
                $status = 'Chờ xử lý';
                $order_date = date("Y-m-d H:i:s");

                $stmt = $conn->prepare("INSERT INTO orders (user_id, order_date, total, status) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("idsd", $user_id, $order_date, $total, $status);
                if ($stmt->execute()) {
                    $order_id = $stmt->insert_id;
                    foreach ($_SESSION['cart'] as $product_id => $quantity) {
                        $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
                        $stmt_item->bind_param("iii", $order_id, $product_id, $quantity);
                        $stmt_item->execute();
                    }
                    $_SESSION['cart'] = [];
                    echo "<p class='message success'>✅ Thanh toán thành công! Cảm ơn bạn đã mua hàng tại GreenCM 🌿</p>";
                } else {
                    echo "<p class='message error'>❌ Lỗi khi lưu đơn hàng. Vui lòng thử lại.</p>";
                }
            }
        }

        include 'includes/footer.php';
        ?>
    </div>
</div>

<!-- Font Awesome cho icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
