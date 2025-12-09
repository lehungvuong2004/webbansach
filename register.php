 <?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hoTen = trim($_POST["hoTen"]);
    $diaChi = trim($_POST["diaChi"]);
    $soDienThoai = trim($_POST["soDienThoai"]);
    $email = trim($_POST["email"]);
    $tenDangNhap = trim($_POST["tenDangNhap"]);
    $matKhau = $_POST["matKhau"];
    $xacNhanMatKhau = $_POST["xacNhanMatKhau"];
    if ($matKhau !== $xacNhanMatKhau) {
        echo "<script>alert('Mật khẩu xác nhận không khớp!'); window.history.back();</script>";
        exit();
    }
    $check = $conn->prepare("SELECT * FROM TaiKhoan tk 
                             JOIN KhachHang kh ON tk.MaKH = kh.MaKH 
                             WHERE tk.TenDangNhap = ? OR kh.Email = ?");
    $check->bind_param("ss", $tenDangNhap, $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Tên đăng nhập hoặc Email đã tồn tại!'); window.history.back();</script>";
        exit();
    }
    // Thêm khách hàng mới
    $stmt = $conn->prepare("INSERT INTO KhachHang (HoTen, DiaChi, SoDienThoai, Email) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $hoTen, $diaChi, $soDienThoai, $email);
    $stmt->execute();
    $maKH = $stmt->insert_id;
    // Thêm tài khoản
    $matKhauMaHoa = password_hash($matKhau, PASSWORD_BCRYPT);
    $stmt2 = $conn->prepare("INSERT INTO TaiKhoan (TenDangNhap, MatKhau, MaKH) VALUES (?, ?, ?)");
    $stmt2->bind_param("ssi", $tenDangNhap, $matKhauMaHoa, $maKH);
    $stmt2->execute();
    echo "<script>alert('🎉 Đăng ký thành công! Hãy đăng nhập để tiếp tục.'); window.location='login.php';</script>";
}
?>
 <!doctype html>
 <html lang="vi">

 <head>
     <meta charset="utf-8" />
     <meta name="viewport" content="width=device-width, initial-scale=1" />
     <title>Đăng ký tài khoản - MinhTri Books</title>
     <link rel="stylesheet" href="style_login.css" />
 </head>

 <body>
     <section class="auth-section">
         <div class="auth-container">
             <div class="auth-box">
                 <h2>ĐĂNG KÝ THÀNH VIÊN MỚI</h2>
                 <form class="auth-form" method="POST" action="">
                     <div class="input-group">
                         <span class="icon">👤</span>
                         <input type="text" name="hoTen" placeholder="Họ và tên" required>
                     </div>
                     <div class="input-group">
                         <span class="icon">🏠</span>
                         <input type="text" name="diaChi" placeholder="Địa chỉ" required>
                     </div>
                     <div class="input-group">
                         <span class="icon">📞</span>
                         <input type="text" name="soDienThoai" placeholder="Số điện thoại" required>
                     </div>
                     <div class="input-group">
                         <span class="icon">📧</span>
                         <input type="email" name="email" placeholder="Email" required>
                     </div>
                     <div class="input-group">
                         <span class="icon">🧾</span>
                         <input type="text" name="tenDangNhap" placeholder="Tên đăng nhập" required>
                     </div>
                     <div class="input-group">
                         <span class="icon">🔒</span>
                         <input type="password" name="matKhau" placeholder="Mật khẩu" required>
                     </div>
                     <div class="input-group">
                         <span class="icon">🔁</span>
                         <input type="password" name="xacNhanMatKhau" placeholder="Xác nhận mật khẩu" required>
                     </div>
                     <button type="submit" class="auth-btn">Đăng ký</button>
                     <a href="login.php" class="forgot-link">Đã có tài khoản? Đăng nhập</a>
                 </form>
             </div>
         </div>
     </section>
 </body>

 </html>