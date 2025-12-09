<?php
// Kết nối CSDL
include 'connect.php'; // file này chứa kết nối đến MySQL

// Lấy từ khóa tìm kiếm
$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';

// Truy vấn CSDL
$sql = "SELECT * FROM sach WHERE TenSach LIKE '%$keyword%' OR TacGia LIKE '%$keyword%' OR TheLoai LIKE '%$keyword%'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Kết quả tìm kiếm</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Kết quả tìm kiếm cho: "<?php echo htmlspecialchars($keyword); ?>"</h2>
    <div class="products">
      <?php
      if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
          echo '<div class="product">';
          echo '<h3>' . $row['TenSach'] . '</h3>';
          echo '<p>Tác giả: ' . $row['TacGia'] . '</p>';
          echo '<p>Thể loại: ' . $row['TheLoai'] . '</p>';
          echo '<p>Giá: ' . number_format($row['Gia']) . ' VND</p>';
          echo '</div>';
        }
      } else {
        echo '<p>Không tìm thấy kết quả phù hợp.</p>';
      }
      ?>
    </div>
  </div>
</body>
</html>