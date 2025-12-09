<?php
session_start();
include 'connect.php';

// Nếu chưa đăng nhập → chuyển về trang đăng nhập
if (!isset($_SESSION['HoTen'])) {
    header("Location: login.php");
    exit();
}
// Nếu chưa có giỏ hàng thì khởi tạo
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Nếu người dùng bấm "Thêm vào giỏ"
if (isset($_GET['action']) && $_GET['action'] == 'add') {
    $maSach = $_GET['id'];

    // Lấy thông tin sách từ CSDL
    $sql = "SELECT MaSach, TenSach, GiaBan, HinhAnh FROM Sach WHERE MaSach = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $maSach);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc();

    if ($book) {
        // Nếu sách đã có trong giỏ thì tăng số lượng
        if (isset($_SESSION['cart'][$maSach])) {
            $_SESSION['cart'][$maSach]['quantity']++;
        } else {
            $_SESSION['cart'][$maSach] = [
                'TenSach' => $book['TenSach'],
                'GiaBan' => $book['GiaBan'],
                'HinhAnh' => $book['HinhAnh'],
                'quantity' => 1
            ];
        }
    }

    header("Location: giohang.php");
    exit();
}

// Nếu người dùng bấm "Xóa"
if (isset($_GET['action']) && $_GET['action'] == 'remove') {
    $maSach = $_GET['id'];
    unset($_SESSION['cart'][$maSach]);
    header("Location: giohang.php");
    exit();
}

// Nếu người dùng bấm "Xóa tất cả"
if (isset($_GET['action']) && $_GET['action'] == 'clear') {
    $_SESSION['cart'] = [];
    header("Location: giohang.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng | MinhTri Books</title>
    <link rel="stylesheet" href="style_giohang.css">
</head>

<body>
    <header class="cart-header">
        <h1>Giỏ hàng của bạn</h1>
        <nav style="margin-top:10px;">
            <a href="index.php">Trang chủ</a> |
            <a href="sach.php">Sách bán chạy</a> |
            <a href="logout.php">Đăng xuất</a>
        </nav>
    </header>

    <main class="cart-main">
        <?php if (empty($_SESSION['cart'])): ?>
        <p>Giỏ hàng trống. <a href="sach.php">Mua ngay</a></p>
        <?php else: ?>
        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>Hình ảnh</th>
                <th>Tên sách</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Tạm tính</th>
                <th>Hành động</th>
            </tr>

            <?php
                $tongTien = 0;
                foreach ($_SESSION['cart'] as $id => $item):
                    $tamTinh = $item['GiaBan'] * $item['quantity'];
                    $tongTien += $tamTinh;
                ?>
            <tr>
                <td><img src="<?= htmlspecialchars($item['HinhAnh']) ?>" width="70"></td>
                <td><?= htmlspecialchars($item['TenSach']) ?></td>
                <td><?= number_format($item['GiaBan'], 0, ',', '.') ?>₫</td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($tamTinh, 0, ',', '.') ?>₫</td>
                <td><a href="giohang.php?action=remove&id=<?= $id ?>">Xóa</a></td>
            </tr>
            <?php endforeach; ?>

            <tr>
                <td colspan="4" align="right"><strong>Tổng cộng:</strong></td>
                <td colspan="2"><strong><?= number_format($tongTien, 0, ',', '.') ?>₫</strong></td>
            </tr>
        </table>

        <div style="margin-top:20px;">
            <a href="giohang.php?action=clear" onclick="return confirm('Xóa toàn bộ giỏ hàng?')">🗑 Xóa tất cả</a> |
            <a href="sach.php">⬅ Tiếp tục mua hàng</a>
            <form action="vnpay_php/vnpay_create_payment.php" method="POST"
                style="display: inline-block; margin-left: 10px;">
                <input type="hidden" name="total_amount" value="<?php echo $tongTien; ?>">
                <button type="submit" name="redirect" id="redirect" class="btn-vnpay">Thanh toán VNPAY</button>
            </form>
        </div>
        <?php endif; ?>
    </main>

    <footer class="cart-footer">
        © 2025 MinhTri Books
    </footer>
</body>

</html>