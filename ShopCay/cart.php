<?php
session_start();
include 'config.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Khởi tạo giỏ hàng
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Thêm sản phẩm vào giỏ
if (isset($_POST['add_to_cart'])) {
    $id = intval($_POST['id']);
    $quantity = max(1, intval($_POST['quantity']));

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $quantity;
    } else {
        $_SESSION['cart'][$id] = $quantity;
    }

    $_SESSION['toast'] = "✅ Đã thêm sản phẩm vào giỏ hàng!";
    header("Location: cart.php");
    exit;
}

// Xóa sản phẩm
if (isset($_POST['remove_id'])) {
    $remove_id = intval($_POST['remove_id']);
    unset($_SESSION['cart'][$remove_id]);
    $_SESSION['toast'] = "🗑️ Đã xóa sản phẩm khỏi giỏ hàng!";
    header("Location: cart.php");
    exit;
}

// Cập nhật số lượng
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $id => $qty) {
        $_SESSION['cart'][$id] = max(1, intval($qty));
    }
    $_SESSION['toast'] = "🔄 Giỏ hàng đã được cập nhật!";
    header("Location: cart.php");
    exit;
}
?>

<div class="overlay">
    <div class="container">
        <h2 style="text-align:center;">🛒 Giỏ hàng</h2>

        <?php if (isset($_SESSION['toast'])): ?>
            <div id="toast"><?php echo $_SESSION['toast']; ?></div>
            <script>
                setTimeout(() => {
                    document.getElementById("toast").style.opacity = "0";
                }, 3000);
            </script>
            <?php unset($_SESSION['toast']); ?>
        <?php endif; ?>

        <?php
        if (!empty($_SESSION['cart'])) {
            echo "<form method='post' action='cart.php'>";
            echo "<table class='cart-table'>";
            echo "<tr><th>Sản phẩm</th><th>Giá</th><th>Số lượng</th><th>Thành tiền</th><th>Thao tác</th></tr>";
            $total = 0;

            foreach ($_SESSION['cart'] as $id => $qty) {
                $sql = "SELECT * FROM products WHERE id = $id";
                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $subtotal = $row['price'] * $qty;
                    $total += $subtotal;

                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                    echo "<td>" . number_format($row['price'], 0, ',', '.') . " VND</td>";
                    echo "<td><input type='number' name='quantities[$id]' value='$qty' min='1' style='width:60px;text-align:center;'></td>";
                    echo "<td>" . number_format($subtotal, 0, ',', '.') . " VND</td>";
                    echo "<td>
                            <button type='submit' name='remove_id' value='$id' style='background:#e53935;color:white;border:none;padding:5px 10px;border-radius:5px;cursor:pointer;'>❌ Xóa</button>
                          </td>";
                    echo "</tr>";
                }
            }

            echo "<tr><td colspan='3'><b>Tổng cộng</b></td><td colspan='2'><b>" . number_format($total, 0, ',', '.') . " VND</b></td></tr>";
            echo "</table>";
            echo "<div style='text-align:center; margin:20px;'>
        <button type='submit' name='update_cart' style='padding:8px 15px; background:#43a047; color:white; border:none; border-radius:5px; cursor:pointer;'>🔄 Cập nhật giỏ hàng</button>
        <a href='checkout.php' style='margin-left:15px; padding:8px 15px; background:#1e88e5; color:white; text-decoration:none; border-radius:5px;'>💳 Thanh toán</a>
        <a href='index.php' style='margin-left:15px; padding:8px 15px; background:#757575; color:white; text-decoration:none; border-radius:5px;'>⬅️ Tiếp tục mua sắm</a>
      </div>";
        } else {
            echo "<p style='text-align:center;'>Giỏ hàng trống.</p>";
        }
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
