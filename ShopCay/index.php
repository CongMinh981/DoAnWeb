<?php
session_start();
require 'config.php'; 
include 'includes/header.php';
include 'includes/navbar.php';

// --- LẤY DANH MỤC CHO SELECT ---
$categories = [];
$catResult = $conn->query("SELECT * FROM categories ORDER BY name ASC");
if ($catResult) {
    $categories = $catResult->fetch_all(MYSQLI_ASSOC);
    $catResult->free();
}

// --- XỬ LÝ TÌM KIẾM + LỌC DANH MỤC ---
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$where = "WHERE 1=1";
$params = [];
$types = "";

// Nếu có từ khóa tìm kiếm
if ($search !== '') {
    $where .= " AND p.name LIKE ?";
    $params[] = "%" . $search . "%";
    $types .= "s";
}

// Nếu có chọn danh mục
if ($category > 0) {
    $where .= " AND p.category_id = ?";
    $params[] = $category;
    $types .= "i";
}

// Câu SQL chính
$sql = "SELECT p.*, c.name as category_name
        FROM products p
        JOIN categories c ON p.category_id = c.id
        $where
        ORDER BY p.id DESC";

$products = [];
$dbError = "";

// Thực thi query
if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param($types, ...$params);
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            $products = $result->fetch_all(MYSQLI_ASSOC);
            $result->free();
        } else {
            $dbError = $stmt->error;
        }
        $stmt->close();
    } else {
        $dbError = $conn->error;
    }
} else {
    $result = $conn->query($sql);
    if ($result) {
        $products = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
    } else {
        $dbError = $conn->error;
    }
}
?>

<div class="overlay">
    <div class="container">
        <h2 style="text-align:center; margin-top:20px;">🌱 Sản phẩm nổi bật</h2>

        <!-- FORM TÌM KIẾM + LỌC -->
        <form method="get" action="index.php" 
              style="max-width:700px; margin:20px auto; display:flex; gap:10px;">

            <input type="text" name="q" class="form-control" 
                   placeholder="🔍 Tìm sản phẩm..."
                   value="<?= htmlspecialchars($search) ?>">

            <select name="category" class="form-select">
                <option value="0">-- Tất cả danh mục --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>" 
                        <?= ($cat['id'] == $category) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn btn-primary">Tìm</button>
            <?php if ($search || $category): ?>
                <a href="index.php" class="btn btn-secondary">❌</a>
            <?php endif; ?>
        </form>

        <!-- KẾT QUẢ -->
        <?php if ($dbError): ?>
            <div class="alert alert-danger">Lỗi truy vấn DB: <?= htmlspecialchars($dbError) ?></div>
        <?php endif; ?>

        <?php if (empty($products)): ?>
            <div class="alert alert-info text-center">❌ Không tìm thấy sản phẩm nào.</div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $row): ?>
                    <div class="product animate">
                        <img src="uploads/<?= htmlspecialchars($row['image']) ?>" 
                             alt="<?= htmlspecialchars($row['name']) ?>">
                        <h3><?= htmlspecialchars($row['name']) ?></h3>
                        <p>
                            <?= number_format((float)$row['price'], 0, ',', '.') ?> VND
                            <br><small>Danh mục: <?= htmlspecialchars($row['category_name']) ?></small>
                        </p>
                        <a href="product.php?id=<?= (int)$row['id'] ?>">Xem chi tiết</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
include 'includes/footer.php';
?>
