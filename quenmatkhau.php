<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);

    // Kiểm tra email có tồn tại không
    $check = $conn->prepare("SELECT * FROM KhachHang WHERE Email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows == 0) {
        echo "<script>alert('Email không tồn tại!'); window.history.back();</script>";
        exit();
    }

    // Tạo mã reset
    $token = bin2hex(random_bytes(16));

    // Lưu token vào DB
    $update = $conn->prepare("UPDATE KhachHang SET ResetToken=? WHERE Email=?");
    $update->bind_param("ss", $token, $email);
    $update->execute();

    // Link reset
    $resetLink = "http://localhost/reset.php?token=" . $token;
    // Gửi mail
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'YOUR_GMAIL@gmail.com'; 
        $mail->Password   = 'YOUR_APP_PASSWORD';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;
        $mail->setFrom('YOUR_GMAIL@gmail.com', 'Shop Bán Sách');
        $mail->addAddress($email);   // <= EMAIL NGƯỜI DÙNG NHẬP VÀO
        $mail->isHTML(true);
        $mail->Subject = 'Khôi phục mật khẩu';
        $mail->Body    = "Nhấn vào link để đặt lại mật khẩu:<br><a href='$resetLink'>$resetLink</a>";

        $mail->send();
        echo "<script>alert('Đã gửi link khôi phục mật khẩu!');</script>";

    } catch (Exception $e) {
        echo "Lỗi gửi mail: {$mail->ErrorInfo}";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Quên mật khẩu</title>
</head>

<body>
    <form method="POST" action="">
        <h2>Quên mật khẩu</h2>
        <input type="email" name="email" placeholder="Nhập email đã đăng ký" required>
        <button type="submit">Gửi mã khôi phục</button>
    </form>
</body>

</html>