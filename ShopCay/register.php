<?php 
require 'config.php';
include 'includes/header.php';
include 'includes/navbar.php';

session_start();
$message = "";
$message_type = ""; // success hoặc error

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    // Kiểm tra username đã tồn tại chưa
    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $message = "❌ Tên đăng nhập đã tồn tại!";
        $message_type = "error";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password, fullname, email) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $password, $fullname, $email);
        if ($stmt->execute()) {
            $message = "✅ Đăng ký thành công! Bạn có thể <a href='login.php'>đăng nhập</a>.";
            $message_type = "success";
        } else {
            $message = "❌ Lỗi: " . $conn->error;
            $message_type = "error";
        }
    }
}
?>

<div class="overlay">
   <div class="form-container">
        <h2><i class="fas fa-user-plus"></i> Đăng ký tài khoản</h2>

        <?php if (!empty($message)): ?>
            <div class="alert <?= $message_type ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label><i class="fas fa-user"></i> Tên đăng nhập</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-id-card"></i> Họ và tên</label>
                <input type="text" name="fullname" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Mật khẩu</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit"><i class="fas fa-paper-plane"></i> Đăng ký</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>