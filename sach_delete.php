<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

include "connect.php";

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $del = $conn->prepare("DELETE FROM Sach WHERE MaSach = ?");
    $del->bind_param("i", $id);
    $del->execute();
}

header("Location: quanlysach.php");
exit;
?>