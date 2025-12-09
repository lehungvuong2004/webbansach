<?php
session_start(); // Bắt buộc để xóa giỏ hàng
require_once("config.php");

$inputData = array();
foreach ($_GET as $key => $value) {
    if (substr($key, 0, 4) == "vnp_") {
        $inputData[$key] = $value;
    }
}

$vnp_SecureHash = $inputData['vnp_SecureHash'];
unset($inputData['vnp_SecureHash']);

ksort($inputData);
$i = 0;
$hashData = "";
foreach ($inputData as $key => $value) {
    if ($i == 1) {
        $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
}

$secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Kết quả thanh toán</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        text-align: center;
        padding-top: 50px;
    }

    .success {
        color: green;
        font-weight: bold;
        font-size: 20px;
    }

    .error {
        color: red;
        font-weight: bold;
        font-size: 20px;
    }

    .info {
        margin-top: 20px;
        border: 1px solid #ddd;
        display: inline-block;
        padding: 20px;
        border-radius: 10px;
        text-align: left;
    }

    a {
        text-decoration: none;
        color: #007bff;
        font-weight: bold;
    }
    </style>
</head>

<body>
    <?php
    if ($secureHash === $vnp_SecureHash) {
        if ($_GET['vnp_ResponseCode'] == '00') {
            // --- THANH TOÁN THÀNH CÔNG ---
            
            // 1. Xóa giỏ hàng
            if(isset($_SESSION['cart'])) {
                unset($_SESSION['cart']); 
            }

            // 2. Chỗ này để code Lưu vào Database (sau này mở ra dùng)
            // include '../connect.php'; 
            // $vnp_TxnRef = $_GET['vnp_TxnRef'];
            // $vnp_Amount = $_GET['vnp_Amount'] / 100;
            // ...code insert sql...

            echo "<p class='success'>✔ Giao dịch thành công!</p>";
            echo "<div class='info'>";
            echo "Mã đơn hàng: " . $_GET['vnp_TxnRef'] . "<br>";
            echo "Số tiền: " . number_format($_GET['vnp_Amount'] / 100) . " VND<br>";
            echo "Nội dung: " . $_GET['vnp_OrderInfo'] . "<br>";
            echo "Mã GD VNPAY: " . $_GET['vnp_TransactionNo'] . "<br>";
            echo "Thời gian: " . date('H:i:s d/m/Y', strtotime($_GET['vnp_PayDate']));
            echo "</div>";
            
            echo "<br><br><a href='../index.php'>⬅ Về trang chủ</a>";

        } else {
            // --- THANH TOÁN THẤT BẠI ---
            echo "<p class='error'>❌ Giao dịch thất bại hoặc bị hủy.</p>";
            echo "<a href='../giohang.php'>Quay lại giỏ hàng</a>";
        }
    } else {
        // --- SAI CHỮ KÝ ---
        echo "<p class='error'>⚠ Cảnh báo: Chữ ký không hợp lệ (Sai Checksum)</p>";
    }
    ?>
</body>

</html>