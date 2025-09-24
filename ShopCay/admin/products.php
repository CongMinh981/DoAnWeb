<?php
// admin/products.php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../config.php';
include 'includes/header.php';
include 'includes/navbar.php';

// --- XỬ LÝ XÓA SẢN PHẨM ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id > 0 && isset($conn)) {
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
        }
    }
    header("Location: products.php");
    exit;
}

// --- KIỂM TRA KẾT NỐI DB ---
if (!isset($conn) || !$conn) {
    echo '<div class="admin-content"><div class="flex-grow-1">';
    echo '<div class="alert alert-danger">Lỗi: Không tìm thấy kết nối cơ sở dữ liệu. Kiểm tra file config.php.</div>';
    echo '</div></div>';
    include 'includes/footer.php';
    exit;
}

// --- XỬ LÝ TÌM KIẾM ---
$search = '';
$where = '';
if (isset($_GET['q']) && trim($_GET['q']) !== '') {
    $search = trim($_GET['q']);
    // dùng prepared statement để tránh SQL injection
    $where = "WHERE p.name LIKE ? OR c.name LIKE ?";
}

// --- TRUY VẤN SẢN PHẨM ---
$sql = "SELECT p.id, p.name, p.price, p.image, c.name AS category
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        $where
        ORDER BY p.id DESC";

$products = [];
$dbError = '';

if ($where) {
    $stmt = $conn->prepare($sql);
    $like = "%" . $search . "%";
    $stmt->bind_param("ss", $like, $like);
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $products = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
    } else {
        $dbError = $stmt->error;
    }
    $stmt->close();
} else {
    $result = $conn->query($sql);
    if ($result === false) {
        $dbError = $conn->error;
    } else {
        $products = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
    }
}
?>

<div class="admin-content">
  <div class="flex-grow-1">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">🌱 Quản lý sản phẩm</h2>
      <a href="product_add.php" class="btn btn-custom">➕ Thêm sản phẩm</a>
    </div>

    <!-- FORM TÌM KIẾM -->
    <form method="get" action="products.php" class="mb-4 d-flex">
      <input type="text" name="q" class="form-control me-2" 
             placeholder="🔍 Tìm theo tên hoặc danh mục..." 
             value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="btn btn-primary">Tìm kiếm</button>
      <?php if ($search): ?>
        <a href="products.php" class="btn btn-secondary ms-2">❌ Xóa lọc</a>
      <?php endif; ?>
    </form>

    <?php if ($dbError): ?>
      <div class="alert alert-danger">
        <strong>Lỗi truy vấn DB:</strong> <?= htmlspecialchars($dbError) ?>
      </div>
    <?php endif; ?>

    <?php if (empty($products)): ?>
      <div class="alert alert-info">Không tìm thấy sản phẩm nào phù hợp. <a href="product_add.php">Thêm sản phẩm</a></div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($products as $row):
            $imgFile = isset($row['image']) && $row['image'] !== '' ? __DIR__ . '/../uploads/' . $row['image'] : '';
            $imgUrl  = (!empty($imgFile) && file_exists($imgFile)) ? ('../uploads/' . $row['image']) : 'assets/img/no-image.png';
        ?>
          <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card product-card h-100 shadow-sm">
              <img src="<?= htmlspecialchars($imgUrl) ?>" 
                   class="card-img-top" 
                   alt="<?= htmlspecialchars($row['name']) ?>">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title text-truncate"><?= htmlspecialchars($row['name']) ?></h5>

                <p class="mb-1">
                  <span class="badge bg-info text-dark"><?= htmlspecialchars($row['category'] ?? 'Chưa có') ?></span>
                </p>

                <p class="text-success fw-bold mb-3">
                  <?= number_format((float)($row['price'] ?? 0), 0, ',', '.') ?> đ
                </p>

                <div class="mt-auto d-flex justify-content-between">
                  <a href="product_edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-primary btn-sm">✏️ Sửa</a>
                  <a href="products.php?delete=<?= (int)$row['id'] ?>" class="btn btn-danger btn-sm"
                     onclick="return confirm('Bạn chắc chắn muốn xóa sản phẩm này?')">🗑️ Xóa</a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
