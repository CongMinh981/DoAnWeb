<?php
session_start();
require 'config.php'; 
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div style="max-width:700px; margin:30px auto; padding:20px; border:1px solid #ccc; border-radius:10px; background:#f8fff8;">
    <h2 style="color:green; text-align:center;">📩 Liên hệ với GreenCM</h2>
    <p style="text-align:center;">Nếu bạn có thắc mắc hoặc cần hỗ trợ, vui lòng gửi thông tin cho chúng tôi qua form dưới đây.</p>

    <form method="post" action="contact.php" style="margin-top:20px;">
        <label>Họ và tên:</label><br>
        <input type="text" name="fullname" required style="width:100%; padding:8px; margin-bottom:10px;"><br>

        <label>Email:</label><br>
        <input type="email" name="email" required style="width:100%; padding:8px; margin-bottom:10px;"><br>

        <label>Nội dung:</label><br>
        <textarea name="message" rows="5" required style="width:100%; padding:8px; margin-bottom:10px;"></textarea><br>

        <button type="submit" style="background:green; color:white; padding:10px 20px; border:none; border-radius:5px;">
            Gửi liên hệ
        </button>
    </form>
</div>

<?php
// Xử lý khi người dùng gửi form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Sau này bạn có thể lưu vào CSDL hoặc gửi email
    echo "<p style='text-align:center; color:blue;'>✅ Cảm ơn $fullname, chúng tôi đã nhận được liên hệ của bạn!</p>";
}

include 'includes/footer.php';
?>
