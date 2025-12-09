<?php
session_start();       // Bắt đầu session (để xoá)
session_unset();       // Xoá toàn bộ biến trong session
session_destroy();     // Hủy hoàn toàn session hiện tại
header("Location: index.php"); // Quay lại trang chủ sau khi đăng xuất
exit();
?>
