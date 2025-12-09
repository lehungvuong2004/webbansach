<?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hoTen = trim($_POST["hoTen"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $noiDung = trim($_POST["noiDung"] ?? "");

    if (!empty($hoTen) && !empty($email) && !empty($noiDung)) {
        $stmt = $conn->prepare("INSERT INTO LienHe (HoTen, Email, NoiDung) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $hoTen, $email, $noiDung);
        if ($stmt->execute()) {
            echo "<script>alert('Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi sớm nhất.');</script>";
        } else {
            echo "<script>alert('Lỗi khi lưu thông tin, vui lòng thử lại.');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Vui lòng nhập đầy đủ thông tin.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name=" viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Liên hệ Books Store</title>
    <link rel="stylesheet" href="style_lienHe.css">
</head>

<body>
    <header class="contact-header">
        <h1>Liên hệ với chúng tôi</h1>
        <p>Rất hân hạnh được lắng nghe ý kiến từ bạn!</p>
        <a href="index.php" class="" style="margin-top: 60px; display: inline-block; text-decoration: none;"> <i
                class="fa-solid fa-backward"></i>Quay Lại Trang Chính</a>
    </header>

    <main class="contact-main">
        <!-- Bên trái: Form -->
        <section class="contact-form">
            <h2>Gửi tin nhắn</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Họ tên</label>
                    <input type="text" name="hoTen" placeholder="Nhập họ tên của bạn" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Nhập email của bạn" required>
                </div>
                <div class="form-group">
                    <label>Nội dung</label>
                    <textarea name="noiDung" rows="5" placeholder="Nhập nội dung liên hệ..." required></textarea>
                </div>
                <button type="submit">Gửi liên hệ</button>
            </form>
        </section>

        <!-- Bên phải: Thông tin -->
        <aside class="contact-info">
            <h2>Thông tin cửa hàng</h2>
            <ul>
                <li><strong>Địa chỉ:</strong> 793/55/18 Trần Xuân Soạn, Quận 7, TP. Hồ Chí Minh</li>
                <li><strong>Email:</strong> support@bookstore.vn</li>
                <li><strong>Hotline:</strong> 0335 348 420</li>
                <li><strong>Giờ làm việc:</strong> Thứ 2 - Chủ Nhật, 8:00 - 21:00</li>
            </ul>

            <div class="contact-map">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.805889623449!2d106.70376847481073!3d10.748872192340079!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f06625cdd37%3A0x1ef540dd4cb5b8d3!2zNz kzLzU1LzE4IFRy4bqnbiB4dcOibiBTb8OgbnQsIFF14bqtbiA3LCBI4buTIENow60gTWluaCBDaXR5!5e0!3m2!1svi!2s!4v1728711000000!5m2!1svi!2s"
                    allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </aside>
    </main>

    <footer class="contact-footer">
        © Books Store
    </footer>
</body>

</html>