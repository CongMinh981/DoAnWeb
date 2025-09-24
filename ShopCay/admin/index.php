<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<!-- Nội dung chính -->
<div class="admin-content">
  <div class="card text-center p-5">
    <h2 class="mb-3">🌿 Chào mừng đến với GreenCM Admin</h2>
    <p class="lead">Quản lý sản phẩm, đơn hàng, danh mục và người dùng dễ dàng.</p>
    <div class="row mt-4">
      <div class="col-md-3 col-sm-6 mb-3">
        <div class="card shadow-sm p-3">
          <h4>🛒 Sản phẩm</h4>
          <a href="products.php" class="btn btn-success btn-sm mt-2">Quản lý</a>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 mb-3">
        <div class="card shadow-sm p-3">
          <h4>🌳 Danh mục</h4>
          <a href="categories.php" class="btn btn-success btn-sm mt-2">Quản lý</a>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 mb-3">
        <div class="card shadow-sm p-3">
          <h4>📦 Đơn hàng</h4>
          <a href="orders.php" class="btn btn-success btn-sm mt-2">Quản lý</a>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 mb-3">
        <div class="card shadow-sm p-3">
          <h4>👥 Người dùng</h4>
          <a href="users.php" class="btn btn-success btn-sm mt-2">Quản lý</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
