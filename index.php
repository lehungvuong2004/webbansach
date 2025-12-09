<?php
session_start();

// Nếu người dùng đã đăng nhập thì tự chuyển sang trang home
if (isset($_SESSION['HoTen'])) {
    header("Location: home.php");
    exit();
}



?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mini Bookstore — MinhTri Books</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <div class="container">
        <header>
            <div style="display:flex;align-items:center;gap:12px">
                <div class="logo">
                    <div class="mark">MT</div>
                    <div>
                        <div style="font-weight:700">MinhTri Books</div>
                        <div style="font-size:12px;color:#6b7280">Sách hay mỗi ngày</div>
                    </div>
                </div>

            </div>

            <nav>
                <a href="index.php" class="active">Trang chủ</a>
                <a href="sach.php">Sách bán chạy</a>
                <a href="giamgia.php">Khuyến mãi</a>
                <a href="lienHe.php">Liên hệ</a>
                <a class="btn ghost" href="login.php">Đăng nhập</a>
                <a class="btn ghost" href="giohang.php">Giỏ hàng</a>
            </nav>
        </header>

        <section class="hero">
            <div class="banner">
                <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=1600&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder"
                    alt="banner" />
                <div class="caption">
                    <h2>Khuyến mãi mùa đọc 2025</h2>
                    <p>Giảm tới 30% cho đơn hàng chọn lọc — Mua ngay kẻo lỡ.</p>
                </div>
            </div>
            <div class="promo">
                <div class="promo-title">Sách đề cử tuần</div>
                <div class="promo-text">Chọn lọc sách kinh điển & sách mới ra mắt, giao hàng nhanh.</div>
                <div class="promo-actions">
                    <button class="btn primary">Mua ngay</button>
                    <button class="btn ghost">Xem chi tiết</button>
                </div>
            </div>
        </section>

        <main class="main">
            <aside class="sidebar">
                <div class="categories">
                    <h4>Danh mục</h4>
                    <div class="cat-list">
                        <button>Văn học</button>
                        <button>Kinh tế</button>
                        <button>Tâm lý - Kỹ năng</button>
                        <button>Thiếu nhi</button>
                        <button>Giáo trình</button>
                        <button>Truyện tranh</button>
                    </div>
                </div>

                <div class="filters">
                    <h4>Bộ lọc</h4>
                    <select>
                        <option>Giá: Tất cả</option>
                        <option>Dưới 100k</option>
                        <option>100k - 300k</option>
                        <option>Trên 300k</option>
                    </select>
                    <button class="btn ghost">Áp dụng</button>
                </div>
            </aside>

            <section class="product-section">
                <div class="product-header">
                    <div class="title">Sách nổi bật</div>
                </div>
                <div class="products">
                    <?php include 'sachnoibat.php'; ?>
                </div>
            </section>
        </main>

        <footer>
            <div class="footer-content">
                <div> Thiết kế mẫu. <br> Địa chỉ: Việt Nam | Hotline: 1900 0000</div>
            </div>
        </footer>
    </div>
</body>

</html>