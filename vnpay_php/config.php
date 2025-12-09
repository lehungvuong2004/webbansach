<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');

/*
 * CẤU HÌNH VNPAY
 */
$vnp_TmnCode = "AGPTFN8T"; 
$vnp_HashSecret = "C75EA3TR060RWDOMIR8VESJTYUJ7CBE8"; // Kiểm tra lại mã này trên web VNPAY xem đúng chưa nhé
$vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";

// --- SỬA QUAN TRỌNG TẠI ĐÂY ---
// 1. Thêm cổng :3000
// 2. Bỏ tên thư mục LAPTRINHWED đi (vì link của bạn không có nó)
$vnp_Returnurl = "http://localhost:3000/vnpay_php/vnpay_return.php"; 
// ------------------------------
$vnp_apiUrl = "http://sandbox.vnpayment.vn/merchant_webapi/merchant.html";
$vnp_ApiUrl = "https://sandbox.vnpayment.vn/merchant_webapi/api/transaction";

$startTime = date("YmdHis");
$expire = date('YmdHis',strtotime('+15 minutes',strtotime($startTime)));
?>