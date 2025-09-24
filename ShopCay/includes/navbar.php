<div class="navbar">
    <a href="index.php">🏠 GreenCM</a>
    <a href="category.php">🌳 Danh mục</a>
    <a href="cart.php">
        🛒 Giỏ hàng 
        <?php if (!empty($_SESSION['cart'])): ?>
            (<?= array_sum($_SESSION['cart']) ?>)
        <?php endif; ?>
    </a>
    <a href="order_history.php">📦 Đơn hàng</a>
    <a href="contact.php">📞 Liên hệ</a>

    <div style="margin-left:auto; display:flex; align-items:center; gap:12px;">
        <?php
        if (isset($_SESSION['user_id'])) {
            // Lấy fullname và username từ DB nếu chưa có trong session
            if (!isset($_SESSION['fullname']) || !isset($_SESSION['username'])) {
                $stmt = $conn->prepare("SELECT fullname, username FROM users WHERE id = ?");
                $stmt->bind_param("i", $_SESSION['user_id']);
                $stmt->execute();
                $result = $stmt->get_result();
                $user = $result->fetch_assoc();
                if ($user) {
                    $_SESSION['fullname'] = $user['fullname'];
                    $_SESSION['username'] = $user['username'];
                }
            }

            $displayName = htmlspecialchars($_SESSION['fullname'] ?? $_SESSION['username'] ?? 'Người dùng');
            echo '<span>👤 Xin chào, <b>' . $displayName . '</b></span>';

            // Nếu là admin thì hiện nút quản trị
            if (isset($_SESSION['username']) && $_SESSION['username'] === 'admin') {
                echo '<a href="admin/index.php" class="btn btn-warning btn-sm">⚙️ Quản trị</a>';
            }

            echo '<a href="logout.php" class="btn btn-outline-danger btn-sm">🚪 Đăng xuất</a>';
        } else {
            echo '<a href="login.php">🔑 Đăng nhập</a> | <a href="register.php">✍️ Đăng ký</a>';
        }
        ?>
    </div>
</div>
