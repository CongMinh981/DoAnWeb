<?php
session_start();
require '../config.php'; // kết nối CSDL

include 'includes/header.php';
include 'includes/navbar.php';

// =======================
//  Xử lý thêm / sửa / xóa
// =======================

// Thêm danh mục
if (isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    if ($name !== "") {
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: categories.php");
    exit;
}

// Cập nhật danh mục
if (isset($_POST['update_category'])) {
    $id   = (int) $_POST['id'];
    $name = trim($_POST['name']);
    if ($name !== "") {
        $stmt = $conn->prepare("UPDATE categories SET name=? WHERE id=?");
        $stmt->bind_param("si", $name, $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: categories.php");
    exit;
}

// Xóa danh mục
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM categories WHERE id=$id");
    header("Location: categories.php");
    exit;
}

// Lấy danh sách danh mục
$result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<div class="admin-content">
    <div class="card p-4 shadow-sm">
        <h2 class="mb-3">
            🌳 Quản lý danh mục 
            <span class="badge bg-success">
                <?= $result ? $result->num_rows : 0 ?>
            </span>
        </h2>

        <!-- Form thêm danh mục -->
        <form method="post" class="row g-2 mb-3">
            <div class="col-md-8">
                <input type="text" name="name" class="form-control" placeholder="Tên danh mục" required>
            </div>
            <div class="col-md-4">
                <button type="submit" name="add_category" class="btn btn-success w-100">
                    ➕ Thêm
                </button>
            </div>
        </form>

        <!-- Bảng danh mục -->
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th style="width: 5%;">ID</th>
                    <th style="width: 40%;">Tên danh mục</th>
                    <th style="width: 55%;">Hành động</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($row['name']) ?></td>
                            <td>
                                <!-- Form cập nhật -->
                                <form method="post" class="d-flex justify-content-center align-items-center gap-2 flex-wrap">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <input type="text" name="name"
                                           class="form-control form-control-sm w-auto"
                                           style="min-width: 150px;"
                                           value="<?= htmlspecialchars($row['name']) ?>"
                                           required>
                                    <button type="submit" name="update_category" class="btn btn-primary btn-sm">
                                        💾 Lưu
                                    </button>
                                    <a href="categories.php?delete=<?= $row['id'] ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Bạn chắc chắn muốn xóa danh mục này?')">
                                        🗑️ Xóa
                                    </a>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-muted">❌ Chưa có danh mục nào</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
