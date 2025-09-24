<?php
require 'config.php';
include 'includes/header.php';
include 'includes/navbar.php';

if (session_status() === PHP_SESSION_NONE) session_start();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        header("Location: index.php");
        exit;
    } else {
        $message = "❌ Sai tên đăng nhập hoặc mật khẩu!";
    }
}
?>
<div class="overlay login-page">
  <div class="container">
    <div class="form-container">
      <h2><i class="fas fa-sign-in-alt"></i> Đăng nhập</h2>

      <?php if (!empty($message)): ?>
        <p class="message"><?= $message ?></p>
      <?php endif; ?>

      <form method="post">
        <!-- Username -->
        <div class="form-group">
          <label for="username"><i class="fas fa-user"></i> Tên đăng nhập:</label>
          <input type="text" id="username" name="username" required>
        </div>

        <!-- Password -->
        <div class="form-group">
          <label for="password"><i class="fas fa-lock"></i> Mật khẩu:</label>
          <div class="form-group password-wrapper">
  <i class="fas fa-lock"></i> <!-- Icon khóa nằm bên trái input -->
  <input type="password" id="password" name="password" required>
  <span class="toggle-password">
    <i class="fas fa-eye"></i>
  </span>
</div>

        </div>

        <button type="submit" class="btn-login">
          <i class="fas fa-sign-in-alt"></i> Đăng nhập
        </button>
      </form>

      <p class="register-link">
        Bạn chưa có tài khoản? <a href="register.php">Đăng ký ngay</a>
      </p>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>

<!-- JS riêng -->
<script src="assets/js/login.js"></script>
