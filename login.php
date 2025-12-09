<?php
session_start();
include 'connect.php';
// Nếu ADMIN đã đăng nhập → vào admin
if (isset($_SESSION["admin"]) && $_SESSION["admin"] === true) {
    header("Location: admin.php");
    exit;
}

// Nếu user đã đăng nhập → vào home
if (isset($_SESSION["HoTen"])) {
    header("Location: home.php");
    exit;
}

// Xử lý đăng nhập
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input = trim($_POST["tenDangNhap"]);
    $matKhau = $_POST["matKhau"];

    $sql = "SELECT tk.MatKhau, tk.TenDangNhap, kh.HoTen, kh.Email
            FROM TaiKhoan tk
            LEFT JOIN KhachHang kh ON tk.MaKH = kh.MaKH
            WHERE tk.TenDangNhap = ? OR kh.Email = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $input, $input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($matKhau, $row["MatKhau"])) {
            // ADMIN
            if ($row["TenDangNhap"] === "admin") {
                $_SESSION["admin"] = true;
                header("Location: admin.php");
                exit;
            }
            // USER
            $_SESSION["HoTen"] = $row["HoTen"];
            $_SESSION["TenDangNhap"] = $row["TenDangNhap"];
            $_SESSION["email"] = $row["Email"];

            header("Location: home.php");
            exit;
        } else {
            echo "<script>alert('Sai mật khẩu');</script>";
        }
    } else {
        echo "<script>alert('Không tồn tại tài khoản');</script>";
    }
}
?>

<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="style_login.css">
</head>

<body>
    <section class="auth-section">
        <div class="auth-container">
            <div class="auth-box">
                <h2>ĐĂNG NHẬP</h2>
                <form class="auth-form" method="POST" action="">
                    <div class="input-group">
                        <span class="icon">👤</span>
                        <input type="text" name="tenDangNhap" placeholder="Tên đăng nhập hoặc Email" required>
                    </div>
                    <div class="input-group">
                        <span class="icon">🔒</span>
                        <input type="password" name="matKhau" placeholder="Mật khẩu" required>
                    </div>
                    <button type="submit" class="auth-btn">Đăng nhập</button>
                    <a href="register.php" class="forgot-link">Chưa có tài khoản? Đăng ký</a>
                    <p><a href="quenmatkhau.php" class="forgot-password">Quên Mật khẩu?</a></p>
                </form>
            </div>
        </div>
    </section>
</body>

</html>