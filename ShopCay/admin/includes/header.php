<!-- admin/includes/header.php -->
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>GreenCM Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/admin.css" rel="stylesheet">
</head>
<body>
  <header class="admin-header navbar navbar-expand-lg navbar-dark bg-success px-3">
    <a class="navbar-brand fw-bold text-white" href="index.php">
      🌿 GreenCM <span class="d-none d-md-inline">Admin</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="adminNavbar">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link text-white" href="../index.php">🏠 Trang chủ</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="../index.php" onclick="return confirm('Bạn có chắc muốn quay về trang chính?')">🚪 Thoát</a>
        </li>
      </ul>
    </div>
  </header>
