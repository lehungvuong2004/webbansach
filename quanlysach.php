<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

include "connect.php";

// LẤY DANH SÁCH SÁCH + TÁC GIẢ
$sql = "SELECT s.MaSach, s.TenSach, s.GiaBan, s.HinhAnh, tg.TenTG
        FROM Sach s
        LEFT JOIN TacGia tg ON s.MaTG = tg.MaTG
        ORDER BY s.MaSach DESC";

$books = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý sách</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
    body {
        margin: 0;
        font-family: Arial;
        background: #f4f6f9;
        display: flex;
    }

    .sidebar {
        width: 250px;
        background: #1e293b;
        color: white;
        height: 100vh;
        position: fixed;
        padding-top: 20px;
    }

    .sidebar a {
        display: block;
        padding: 12px 20px;
        color: #d1d5db;
        text-decoration: none;
    }

    .sidebar a:hover {
        background: #334155;
        color: #fff;
    }

    .main {
        margin-left: 250px;
        padding: 20px;
        width: calc(100% - 250px);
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

    .btn-add {
        background: #16a34a;
        color: white;
        padding: 10px 18px;
        border-radius: 6px;
        text-decoration: none;
    }

    .btn-edit {
        background: #3b82f6;
        padding: 6px 12px;
        color: white;
        border-radius: 5px;
    }

    .btn-delete {
        background: #ef4444;
        padding: 6px 12px;
        color: white;
        border-radius: 5px;
    }

    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, .5);
        justify-content: center;
        align-items: center;
    }

    .modal-content {
        background: white;
        padding: 20px;
        width: 400px;
        border-radius: 10px;
    }

    input,
    textarea {
        width: 100%;
        padding: 8px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    button {
        padding: 10px 20px;
        background: #2563eb;
        border: none;
        color: white;
        border-radius: 5px;
        cursor: pointer;
    }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2 style="text-align:center">📚 Quản lý</h2>
        <a href="admin.php"><i class="fa fa-home"></i> Dashboard</a>
        <a href="quanlysach.php"><i class="fa fa-book"></i> Quản lý sách</a>
        <a href="quanlydonhang.php"><i class="fa fa-box"></i> Quản lý đơn hàng</a>
        <a href="quanlykhach.php"><i class="fa fa-users"></i> Quản lý khách</a>
        <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Đăng xuất</a>
    </div>

    <div class="main">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h1>Quản lý sách</h1>
            <a class="btn-add" onclick="openAdd()">+ Thêm sách</a>
        </div>

        <table>
            <tr>
                <th>Mã</th>
                <th>Tên sách</th>
                <th>Tác giả</th>
                <th>Giá</th>
                <th>Ảnh</th>
                <th>Hành động</th>
            </tr>

            <?php while ($row = $books->fetch_assoc()) { ?>
            <tr>
                <td><?= $row["MaSach"] ?></td>
                <td><?= htmlspecialchars($row["TenSach"]) ?></td>
                <td><?= htmlspecialchars($row["TenTG"] ?? "Không có") ?></td>
                <td><?= number_format($row["GiaBan"], 0, ',', '.') ?> đ</td>
                <td><img src="uploads/<?= $row["HinhAnh"] ?>" width="60"></td>
                <td>
                    <a class="btn-edit" onclick="openEdit(
                            '<?= $row['MaSach'] ?>',
                            '<?= htmlspecialchars($row['TenSach']) ?>',
                            '<?= htmlspecialchars($row['TenTG']) ?>',
                            '<?= $row['GiaBan'] ?>'
                        )">Sửa</a>

                    <a class="btn-delete" onclick="confirmDelete(<?= $row['MaSach'] ?>)">Xóa</a>
                </td>
            </tr>
            <?php } ?>

        </table>
    </div>

    <!-- MODAL THÊM -->
    <div class="modal" id="modalAdd">
        <div class="modal-content">
            <h2>Thêm sách</h2>
            <form method="POST" action="sach_add.php" enctype="multipart/form-data">
                <input name="TenSach" placeholder="Tên sách" required>
                <input name="TacGia" placeholder="Tác giả" required>
                <input name="GiaBan" placeholder="Giá bán" required>
                <input type="file" name="HinhAnh" required>
                <button type="submit">Thêm</button>
            </form>
            <button style="background:#555" onclick="closeAdd()">Đóng</button>
        </div>
    </div>

    <!-- MODAL SỬA -->
    <div class="modal" id="modalEdit">
        <div class="modal-content">
            <h2>Sửa sách</h2>
            <form method="POST" action="sach_edit.php" enctype="multipart/form-data">
                <input id="editMa" name="MaSach" hidden>
                <input id="editTen" name="TenSach" required>
                <input id="editTG" name="TacGia" required>
                <input id="editGia" name="GiaBan" required>
                <input type="file" name="HinhAnh">
                <button type="submit">Cập nhật</button>
            </form>
            <button style="background:#555" onclick="closeEdit()">Đóng</button>
        </div>
    </div>

    <script>
    function openAdd() {
        document.getElementById("modalAdd").style.display = "flex";
    }

    function closeAdd() {
        document.getElementById("modalAdd").style.display = "none";
    }

    function openEdit(ma, ten, tg, gia) {
        document.getElementById("modalEdit").style.display = "flex";
        document.getElementById("editMa").value = ma;
        document.getElementById("editTen").value = ten;
        document.getElementById("editTG").value = tg;
        document.getElementById("editGia").value = gia;
    }

    function closeEdit() {
        document.getElementById("modalEdit").style.display = "none";
    }

    function confirmDelete(id) {
        if (confirm("Xóa sách này?"))
            window.location = "sach_delete.php?id=" + id;
    }
    </script>

</body>

</html>