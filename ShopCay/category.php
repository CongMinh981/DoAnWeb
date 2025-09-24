<?php
session_start();
require 'config.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>
<div class="overlay">
    <div class="container">

        <?php
        $category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        // Lấy tên danh mục
        $catName = "";
        $stmtCat = $conn->prepare("SELECT name FROM categories WHERE id = ?");
        $stmtCat->bind_param("i", $category_id);
        $stmtCat->execute();
        $stmtCat->bind_result($catName);
        $stmtCat->fetch();
        $stmtCat->close();

        echo "<h2 style='text-align:center; margin-top:20px;'>🌳 Sản phẩm theo danh mục " . htmlspecialchars($catName) . "</h2>";

        // Lấy sản phẩm theo danh mục
        $stmt = $conn->prepare("SELECT id, name, price, image FROM products WHERE category_id = ?");
        $stmt->bind_param("i", $category_id);
        $stmt->execute();
        $result = $stmt->get_result();

        echo "<div class='product-grid'>";

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='product'>";
                echo "<img src='uploads/" . htmlspecialchars($row['image']) . "' alt='" . htmlspecialchars($row['name']) . "'>";
                echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
                echo "<p>" . number_format($row['price'], 0, ',', '.') . " VND</p>";
                echo "<a href='product.php?id=" . $row['id'] . "'>Xem chi tiết</a>";
                echo "</div>";
            }
        } else {
            echo "<p style='text-align:center;'>❌ Chưa có sản phẩm nào trong danh mục này.</p>";
        }
        echo "</div>";

        $stmt->close();
        ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
