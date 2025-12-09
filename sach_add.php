<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $ten = $_POST["TenSach"];
    $tg = $_POST["TacGia"];
    $gia = $_POST["GiaBan"];

    // Upload ảnh
    $file = $_FILES["HinhAnh"]["name"];
    $path = "uploads/" . basename($file);
    move_uploaded_file($_FILES["HinhAnh"]["tmp_name"], $path);

    // Nếu tác giả chưa có thì thêm vào bảng TacGia
    $sqlTG = "SELECT MaTG FROM TacGia WHERE TenTG = ?";
    $stmTG = $conn->prepare($sqlTG);
    $stmTG->bind_param("s", $tg);
    $stmTG->execute();
    $resTG = $stmTG->get_result();

    if ($resTG->num_rows == 0) {
        $addTG = $conn->prepare("INSERT INTO TacGia(TenTG) VALUES (?)");
        $addTG->bind_param("s", $tg);
        $addTG->execute();
        $maTG = $addTG->insert_id;
    } else {
        $rowTG = $resTG->fetch_assoc();
        $maTG = $rowTG["MaTG"];
    }

    // Thêm sách
    $insert = $conn->prepare(
        "INSERT INTO Sach(TenSach, GiaBan, HinhAnh, MaTG)
         VALUES (?, ?, ?, ?)"
    );
    $insert->bind_param("sisi", $ten, $gia, $file, $maTG);
    $insert->execute();

    header("Location: quanlysach.php");
    exit;
}
?>