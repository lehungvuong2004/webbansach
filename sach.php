<?php
include 'connect.php';
session_start();
$search_term = "";
$price_filter_sql = "";
$is_searching = false;
if (isset($_GET['price_filter'])) {
    $pf = $_GET['price_filter'];
    if ($pf == "1") {
        $price_filter_sql = " AND GiaBan < 100000 ";
    }
    else if ($pf == "2") {
        $price_filter_sql = " AND GiaBan BETWEEN 100000 AND 300000 ";
    }
    else if ($pf == "3") {
        $price_filter_sql = " AND GiaBan > 300000 ";
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['sach']) && !empty(trim($_POST['sach']))) {

        $search_term = trim($_POST['sach']);
        $search_term = mysqli_real_escape_string($conn, $search_term);

        $search_query = "SELECT MaSach, TenSach, GiaBan, HinhAnh 
                         FROM sach 
                         WHERE TenSach LIKE '%$search_term%'
                         $price_filter_sql
                         ORDER BY GiaBan DESC";

        $is_searching = true;
    }
}
if (!$is_searching) {
    $default_query = "SELECT MaSach, TenSach, GiaBan, HinhAnh 
                      FROM sach
                      WHERE 1=1
                      $price_filter_sql
                      ORDER BY GiaBan DESC
                      LIMIT 8";
}
$final_sql = $is_searching ? $search_query : $default_query;
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $is_searching ? 'Kết quả tìm kiếm' : 'Sách bán chạy'; ?> | MinhTri Books</title>
    <link rel="stylesheet" href="style_sach.css">
</head>

<body>

    <header class="book-header">
        <h1>Sách bán chạy</h1>
        <p>Khám phá những tựa sách được yêu thích nhất</p>
        <nav style="margin-top:10px;">
            <a href="index.php">Trang chủ</a> |
            <a href="home.php">Trang đăng nhập</a> |
            <a href="giohang.php">Giỏ hàng</a> |
            <a href="index.php">Thoát</a>
        </nav>
    </header>

    <main class="book-page">

        <aside class="sidebar">

            <!-- Tìm kiếm -->
            <div>
                <label>Sách Cần Tìm</label>
                <form method="POST" action="">
                    <input type="text" placeholder="Nhập Sách Cần Tìm" name="sach">
                    <button type="submit">Tìm</button>
                </form>
            </div>

            <!-- Bộ lọc -->
            <div class="filters">
                <h4>Bộ lọc</h4>

                <form method="GET" action="">
                    <select name="price_filter">
                        <option value="">Giá: Tất cả</option>
                        <option value="1">Dưới 100k</option>
                        <option value="2">100k - 300k</option>
                        <option value="3">Trên 300k</option>
                    </select>
                    <button type="submit" class="btn ghost">Áp dụng</button>
                </form>
            </div>

        </aside>

        <section class="book-list">

            <h2><?php echo $is_searching ? 'Kết quả tìm kiếm' : 'Sách bán chạy'; ?></h2>

            <div class="book-grid">

                <?php
            $result = $conn->query($final_sql);

            if ($result && $result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {

                    echo '<div class="book-card">';
                    echo '<img src="'.htmlspecialchars($row['HinhAnh']).'" width="180">';
                    echo '<h3>'.htmlspecialchars($row['TenSach']).'</h3>';
                    echo '<p class="price">₫'.number_format($row['GiaBan'], 0, ',', '.').'</p>';
                    echo '<button onclick="location.href=\'giohang.php?action=add&id='.$row['MaSach'].'\'">Thêm vào giỏ</button>';
                    echo '</div>';

                }

            } else {

                echo $is_searching
                    ? "<p>Không tìm thấy sách nào phù hợp!</p>"
                    : "<p>Không có sách để hiển thị!</p>";
            }

            $conn->close();
            ?>

            </div>

        </section>

    </main>

    <footer class="book-footer">
        © 2025 Books Store
    </footer>

</body>

</html>