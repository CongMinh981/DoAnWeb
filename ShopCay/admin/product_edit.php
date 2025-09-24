<?php
session_start();
require '../config.php';
include 'includes/header.php';
include 'includes/navbar.php';

// =======================
// Lấy ID sản phẩm cần sửa
// =======================
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: products.php");
    exit;
}
$id = (int)$_GET['id'];

// =======================
// Lấy dữ liệu sản phẩm
// =======================
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>❌ Không tìm thấy sản phẩm.</div></div>";
    include 'includes/footer.php';
    exit;
}

// =======================
// Cập nhật sản phẩm
// =======================
if (isset($_POST['update_product'])) {
    $name        = trim($_POST['name']);
    $price       = (float)$_POST['price'];
    $description = trim($_POST['description']);
    $category_id = (int)$_POST['category_id'];

    // Xử lý ảnh (nếu có tải lên mới)
    $image = $product['image']; 
    if (!empty($_FILES['image']['name'])) {
        $target_dir  = "../uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $file_name   = time() . "_" . basename($_FILES['image']['name']);
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = "uploads/" . $file_name;
        }
    }

    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, description=?, image=?, category_id=? WHERE id=?");
    $stmt->bind_param("sdssii", $name, $price, $description, $image, $category_id, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: products.php");
    exit;
}

// =======================
// Lấy danh sách danh mục
// =======================
$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
?>

<link rel="stylesheet" href="../assets/css/admin.css">
<div class="admin-content">
<div class="container mt-4">
    <div class="product-edit-card shadow-sm p-4">
        <h2 class="product-edit-title mb-3">✏️ Chỉnh sửa sản phẩm</h2>

        <form method="post" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Tên sản phẩm</label>
                <input type="text" name="name" class="form-control" 
                       value="<?= htmlspecialchars($product['name']) ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Giá</label>
                <input type="number" step="0.01" name="price" class="form-control" 
                       value="<?= $product['price'] ?>" required>
            </div>

            <div class="col-md-12">
                <label class="form-label">Mô tả</label>
                <textarea name="description" rows="4" class="form-control"><?= htmlspecialchars($product['description']) ?></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Danh mục</label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Chọn danh mục --</option>
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                        <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $product['category_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-6 d-flex align-items-start">
    <div class="flex-grow-1">
        <label class="form-label">Ảnh sản phẩm</label>
        <input type="file" name="image" class="form-control">
    </div>

    <?php if (!empty($product['image'])): ?>
        <div class="ms-3 text-center">
            <p class="text-muted mb-1">Ảnh hiện tại:</p>
            <img src="../uploads/<?= htmlspecialchars($product['image']) ?>" 
                 alt="Ảnh sản phẩm" 
                 class="product-edit-img img-thumbnail shadow-sm">
        </div>
    <?php endif; ?>
</div>

            <div class="col-12 text-end">
                <button type="submit" name="update_product" class="btn btn-success me-2">💾 Lưu thay đổi</button>
                <a href="products.php" class="btn btn-secondary">⬅ Quay lại</a>
            </div>
        </form>
    </div>
</div>
</div>

<?php include 'includes/footer.php'; ?>
