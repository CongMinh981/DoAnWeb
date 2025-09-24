<?php
// admin/users.php
if (session_status() === PHP_SESSION_NONE) session_start();
require '../config.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Xử lý xóa user
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: users.php");
    exit;
}

// Kiểm tra cột role
$colRes = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
$hasRole = ($colRes && $colRes->num_rows > 0);

// --- TÌM KIẾM ---
$search = '';
$where = '';
if (isset($_GET['q']) && trim($_GET['q']) !== '') {
    $search = trim($_GET['q']);
    if ($hasRole) {
        $where = "WHERE username LIKE ? OR fullname LIKE ? OR email LIKE ? OR role LIKE ?";
    } else {
        $where = "WHERE username LIKE ? OR fullname LIKE ? OR email LIKE ?";
    }
}

// --- TRUY VẤN USERS ---
if ($hasRole) {
    $sql = "SELECT id, username, fullname, email, role FROM users $where ORDER BY id DESC";
} else {
    $sql = "SELECT id, username, fullname, email FROM users $where ORDER BY id DESC";
}

$users = [];
$dbError = '';

if ($where) {
    $stmt = $conn->prepare($sql);
    $like = "%" . $search . "%";
    if ($hasRole) {
        $stmt->bind_param("ssss", $like, $like, $like, $like);
    } else {
        $stmt->bind_param("sss", $like, $like, $like);
    }
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $users = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
    } else {
        $dbError = $stmt->error;
    }
    $stmt->close();
} else {
    $result = $conn->query($sql);
    if ($result) {
        $users = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
    } else {
        $dbError = $conn->error;
    }
}
?>

<div class="admin-content">
  <div class="card p-4 shadow-sm">
    <h2 class="mb-3">👤 Quản lý người dùng</h2>

    <!-- FORM TÌM KIẾM -->
    <form method="get" action="users.php" class="mb-3 d-flex">
      <input type="text" name="q" class="form-control me-2"
             placeholder="🔍 Tìm theo tài khoản, họ tên, email <?= $hasRole ? ', quyền' : '' ?>..."
             value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="btn btn-primary">Tìm kiếm</button>
      <?php if ($search): ?>
        <a href="users.php" class="btn btn-secondary ms-2">❌ Xóa lọc</a>
      <?php endif; ?>
    </form>

    <?php if ($dbError): ?>
      <div class="alert alert-danger">Lỗi truy vấn DB: <?= htmlspecialchars($dbError) ?></div>
    <?php endif; ?>

    <table class="table table-bordered text-center align-middle mt-3">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Tài khoản</th>
          <th>Họ tên</th>
          <th>Email</th>
          <?php if ($hasRole): ?><th>Quyền</th><?php endif; ?>
          <th>Hành động</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($users)): ?>
          <?php foreach ($users as $row): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['username']) ?></td>
              <td><?= htmlspecialchars($row['fullname']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <?php if ($hasRole): ?>
                <td><?= htmlspecialchars($row['role']) ?></td>
              <?php endif; ?>
              <td>
                <a href="users.php?delete=<?= $row['id'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Xóa người dùng này?')">🗑️</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="<?= $hasRole ? 6 : 5 ?>">❌ Không tìm thấy người dùng nào</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
