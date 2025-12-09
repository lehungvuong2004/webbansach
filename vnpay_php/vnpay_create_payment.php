<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
date_default_timezone_set('Asia/Ho_Chi_Minh');

require_once("config.php");

// Kiểm tra xem có dữ liệu từ giỏ hàng gửi sang không
if (!isset($_POST['total_amount'])) {
    die("Lỗi: Không tìm thấy số tiền thanh toán.");
}

$vnp_TxnRef = time(); // Mã đơn hàng (sinh ngẫu nhiên theo thời gian)
$vnp_OrderInfo = "Thanh toan don hang sach";
$vnp_OrderType = "billpayment";
$vnp_Amount = $_POST['total_amount'] * 100; // Nhân 100 theo quy định VNPAY
$vnp_Locale = 'vn';
$vnp_BankCode = ''; // Để trống để người dùng tự chọn ngân hàng
$vnp_IpAddr = $_SERVER['REMOTE_ADDR'];

$inputData = array(
    "vnp_Version" => "2.1.0",
    "vnp_TmnCode" => $vnp_TmnCode,
    "vnp_Amount" => $vnp_Amount,
    "vnp_Command" => "pay",
    "vnp_CreateDate" => date('YmdHis'),
    "vnp_CurrCode" => "VND",
    "vnp_IpAddr" => $vnp_IpAddr,
    "vnp_Locale" => $vnp_Locale,
    "vnp_OrderInfo" => $vnp_OrderInfo,
    "vnp_OrderType" => $vnp_OrderType,
    "vnp_ReturnUrl" => $vnp_Returnurl,
    "vnp_TxnRef" => $vnp_TxnRef,
);

ksort($inputData);
$query = "";
$i = 0;
$hashdata = "";

// Vòng lặp tạo chuỗi hash (Đã sửa lỗi urlencode)
foreach ($inputData as $key => $value) {
    if ($i == 1) {
        $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashdata .= urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
    $query .= urlencode($key) . "=" . urlencode($value) . '&';
}

$vnp_Url = $vnp_Url . "?" . $query;
if (isset($vnp_HashSecret)) {
    $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
    $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
}

// Chuyển hướng sang VNPAY
header('Location: ' . $vnp_Url);
die();
?>