<?php
session_start();

// Kiểm tra nếu chưa đăng nhập thì quay lại trang login
if (!isset($_SESSION['email'])) {
    header("location: login.php");
    exit();
}
?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> Books — Trang chính</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <div class="container">
        <header>
            <div style="display:flex;align-items:center;gap:12px">
                <div class="logo">
                    <div class="mark">MT</div>
                    <div>
                        <div style="font-weight:700"> Books Store</div>
                        <div style="font-size:12px;color:#6b7280">Sách hay mỗi ngày</div>
                    </div>
                </div>
            </div>

            <h1>Xin chào,
                <span id="user-name">
                    <?php 
            echo isset($_SESSION['HoTen']) 
              ? htmlspecialchars($_SESSION['HoTen']) 
              : htmlspecialchars($_SESSION['email']); 
          ?>
                </span> 👋
            </h1>

            <nav>
                <a href="index.php">Trang chủ</a>
                <a href="sach.php">Sách bán chạy</a>
                <a href="giamgia.php">Khuyến mãi</a>
                <a href="lienHe.php">Liên hệ</a>
                <a href="logout.php" class="btn ghost">Đăng xuất</a>
                <a class="btn ghost" href="giohang.php">Giỏ hàng</a>
            </nav>
        </header>

        <main>
            <section class="hero">
                <div class="banner">
                    <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=1600&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder"
                        alt="banner" />
                    <div class="caption">
                        <h2>Chào mừng đến Sách Của Tôi</h2>
                        <p>Khám phá những cuốn sách hay nhất hôm nay.</p>
                    </div>
                </div>
            </section>

            <section class="content">
                <h2>Sách nổi bật</h2>
                <p>Bạn có thể chọn sách trong danh mục hoặc xem các chương trình khuyến mãi hấp dẫn!</p>

                <div class="actions">
                    <a href="sach.php" class="btn primary">Khám phá ngay</a>
                </div>
            </section>
        </main>

        <footer>
            <div class="footer-content">
                <div>© 2025 Books Store — Thiết kế bởi Tôi. <br> Địa chỉ: Việt Nam | Hotline: 1900 0000
                </div>
            </div>
        </footer>
    </div>
</body>

</html>