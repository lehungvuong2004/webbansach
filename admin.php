<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

include "connect.php";

// Lấy số liệu thống kê
$totalUsers = $conn->query("SELECT COUNT(*) AS total FROM KhachHang")->fetch_assoc()['total'];
$totalOrders = $conn->query("SELECT COUNT(*) AS total FROM DonHang")->fetch_assoc()['total'];
$totalBooks = $conn->query("SELECT COUNT(*) AS total FROM Sach")->fetch_assoc()['total'];
$totalRevenue = $conn->query("SELECT SUM(TongTien) AS total FROM DonHang")->fetch_assoc()['total'];
if ($totalRevenue == null) $totalRevenue = 0;
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
    body {
        margin: 0;
        font-family: Arial;
        background: #f4f6f9;
        display: flex;
    }

    /* Sidebar */
    .sidebar {
        width: 250px;
        background: #1e293b;
        color: #fff;
        height: 100vh;
        position: fixed;
        padding-top: 20px;
    }

    .sidebar h2 {
        text-align: center;
        margin-bottom: 20px;
        font-size: 22px;
    }

    .sidebar a {
        display: block;
        padding: 12px 20px;
        color: #d1d5db;
        text-decoration: none;
        font-size: 16px;
    }

    .sidebar a:hover {
        background: #334155;
        color: #fff;
    }

    /* Main content */
    .main {
        margin-left: 250px;
        padding: 20px;
        width: calc(100% - 250px);
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }

    .card {
        padding: 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .card h3 {
        margin: 10px 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        background: white;
        border-radius: 10px;
        overflow: hidden;
    }

    th,
    td {
        padding: 12px;
        border-bottom: 1px solid #ddd;
    }

    th {
        background: #e2e8f0;
    }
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