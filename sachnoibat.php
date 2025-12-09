<?php
include 'connect.php';

// Truy vấn 6 quyển sách nổi bật (ví dụ theo giá cao nhất hoặc số lượng)
$sql = "SELECT MaSach, TenSach, GiaBan, HinhAnh 
        FROM Sach 
        ORDER BY GiaBan DESC 
        LIMIT 6";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo '<article class="card">';
    echo '<div class="thumb"><img src="' . htmlspecialchars($row['HinhAnh']) . '" alt="' . htmlspecialchars($row['TenSach']) . '"></div>';
    echo '<div>';
    echo '<div class="title">' . htmlspecialchars($row['TenSach']) . '</div>';
    echo '</div>';
    echo '<div class="meta">';
    echo '<div class="price">₫' . number_format($row['GiaBan'], 0, ',', '.') . '</div>';
    echo '<div class="actions">';
    echo '<button class="btn ghost">Xem</button>';
    echo '<button class="btn primary" onclick="location.href=\'giohang.php?action=add&id=' . $row['MaSach'] . '\'">Thêm vào giỏ</button>';
    echo '</div>';
    echo '</div>';
    echo '</article>';
  }
} else {
  echo "<p>Chưa có sách nào trong cơ sở dữ liệu!</p>";
}

$conn->close();
?>
