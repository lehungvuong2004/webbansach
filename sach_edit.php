<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $ma = $_POST["MaSach"];
    $ten = $_POST["TenSach"];
    $tg = $_POST["TacGia"];
    $gia = $_POST["GiaBan"];

    // Kiểm tra tác giả
    $sqlTG = "SELECT MaTG FROM TacGia WHERE TenTG=?";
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
        $maTG = $resTG->fetch_assoc()["MaTG"];
    }

    // Xử lý ảnh (nếu có)
    if (!empty($_FILES["HinhAnh"]["name"])) {
        $file = $_FILES["HinhAnh"]["name"];
        $path = "uploads/" . basename($file);
        move_uploaded_file($_FILES["HinhAnh"]["tmp_name"], $path);

        $sql = "UPDATE Sach SET TenSach=?, GiaBan=?, HinhAnh=?, MaTG=? WHERE MaSach=?";
        $stm = $conn->prepare($sql);
        $stm->bind_param("sisii", $ten, $gia, $file, $maTG, $ma);
    } else {
        $sql = "UPDATE Sach SET TenSach=?, GiaBan=?, MaTG=? WHERE MaSach=?";
        $stm = $conn->prepare($sql);
        $stm->bind_param("siii", $ten, $gia, $maTG, $ma);
    }

    $stm->execute();

    header("Location: quanlysach.php");
    exit;
}
?>