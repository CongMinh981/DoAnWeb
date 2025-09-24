<?php
// admin/product_add.php
if (session_status() === PHP_SESSION_NONE) session_start();
require '../config.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Xử lý thêm sản phẩm
$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $description = trim($_POST['description']);

    // Upload ảnh
    $image = "";
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $image = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
    }

    $stmt = $conn->prepare("INSERT INTO products (name, price, category_id, description, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sdiss", $name, $price, $category_id, $description, $image);
    if ($stmt->execute()) {
        $message = "<div class='alert alert-success'>✅ Thêm sản phẩm thành công!</div>";
    } else {
        $message = "<div class='alert alert-danger'>❌ Lỗi: " . $stmt->error . "</div>";
    }
}

// Lấy danh mục để hiển thị select box
$categories = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
?>

<div class="admin-content">
  <div class="card p-4 shadow-sm">
    <h2 class="mb-3">➕ Thêm sản phẩm mới</h2>
    <?= $message ?>
    <form method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Tên sản phẩm</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Giá</label>
        <input type="number" step="0.01" name="price" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Danh mục</label>
        <select name="category_id" class="form-select" required>
          <option value="">-- Chọn danh mục --</option>
          <?php while ($cat = $categories->fetch_assoc()): ?>
            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Ảnh sản phẩm</label>
        <input type="file" name="image" class="form-control">
      </div>
      <button type="submit" class="btn btn-success">💾 Lưu sản phẩm</button>
      <a href="products.php" class="btn btn-secondary">↩ Quay lại</a>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
