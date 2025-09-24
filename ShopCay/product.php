<?php
include 'config.php';
include 'includes/header.php';
include 'includes/navbar.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sql = "SELECT * FROM products WHERE id = $id";
$result = $conn->query($sql);
?>

<div class="overlay">
    <div class="container">
        <?php if ($row = $result->fetch_assoc()): ?>
            <div class="product-detail">
                <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                <h2><?php echo $row['name']; ?></h2>
                <p class="price"><b>Giá:</b> <?php echo number_format($row['price'], 0, ',', '.'); ?> VND</p>
                <p><?php echo $row['description']; ?></p>
                
                <form method="post" action="cart.php">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <input type="number" name="quantity" value="1" min="1" class="qty-input">
                    <button type="submit" name="add_to_cart" class="btn-cart">🛒 Thêm vào giỏ</button>
                </form>
            </div>
        <?php else: ?>
            <p style="text-align:center;">Không tìm thấy sản phẩm.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
