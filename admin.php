<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

include "connect.php";

//  khách hàng
$queryUsers = $conn->query("SELECT COUNT(*) AS total FROM KhachHang");
$rowUsers = $queryUsers->fetch_assoc();
$totalUsers = $rowUsers['total'];

// đơn hàng
$queryOrders = $conn->query("SELECT COUNT(*) AS total FROM DonHang");
$rowOrders = $queryOrders->fetch_assoc();
$totalOrders = $rowOrders['total'];

// sách
$queryBooks = $conn->query("SELECT COUNT(*) AS total FROM Sach");
$rowBooks = $queryBooks->fetch_assoc();
$totalBooks = $rowBooks['total'];

// doanh thu
$queryRevenue = $conn->query("SELECT SUM(TongTien) AS total FROM DonHang");
$rowRevenue = $queryRevenue->fetch_assoc();
$totalRevenue = $rowRevenue['total'];
if ($totalRevenue == null) $totalRevenue = 0;
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/admim.css">
    <style>

    </style>
</head>

<body>

    <div class="sidebar">
        <h2>📊 DASHBOARD</h2>
        <a href="admin.php"><i class="fa fa-home"></i> Tổng quan</a>
        <a href="quanlysach.php"><i class="fa fa-book"></i> Quản lý sách</a>
        <a href="quanlydonhang.php"><i class="fa fa-box"></i> Quản lý đơn hàng</a>
        <a href="quanlykhach.php"><i class="fa fa-users"></i> Quản lý khách hàng</a>
        <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Đăng xuất</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>Xin chào, Admin 👋</h1>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Khách hàng</h3>
                <h2><?= $totalUsers ?></h2>
            </div>

            <div class="card">
                <h3>Đơn hàng</h3>
                <h2><?= $totalOrders ?></h2>
            </div>

            <div class="card">
                <h3>Số sách</h3>
                <h2><?= $totalBooks ?></h2>
            </div>

            <div class="card">
                <h3>Doanh thu</h3>
                <h2><?= number_format($totalRevenue) ?> đ</h2>
            </div>
        </div>

        <h2 style="margin-top: 40px;">📝 Đơn hàng gần nhất</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Khách hàng</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
            </tr>

            <?php
        $sql = "SELECT dh.*, kh.HoTen
                FROM DonHang dh
                JOIN KhachHang kh ON dh.MaKH = kh.MaKH
                ORDER BY dh.NgayDat DESC LIMIT 5";
        $rs = $conn->query($sql);

        while ($row = $rs->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['MaDH']}</td>
                    <td>{$row['HoTen']}</td>
                    <td>{$row['NgayDat']}</td>
                    <td>" . number_format($row['TongTien']) . " đ</td>
                  </tr>";
        }
        ?>
        </table>
    </div>

</body>

</html>