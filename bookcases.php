<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "book_storage";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy danh sách book_id từ session (nếu có)
$clicked_books = isset($_SESSION['clicked_books']) ? $_SESSION['clicked_books'] : [];

if (count($clicked_books) > 0) {
    // Truy vấn các sách đã click từ cơ sở dữ liệu
    $book_ids = implode(',', $clicked_books);
    $sql = "SELECT * FROM ebook WHERE book_id IN ($book_ids)";
    $result = $conn->query($sql);
}
// Xóa toàn bộ sách đã đọc nếu nút "Xóa hết" được nhấn
if (isset($_GET['remove_all'])) {
    if (isset($_SESSION['clicked_books'])) {
        unset($_SESSION['clicked_books']); // Xóa toàn bộ danh sách sách đã lưu trong session
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tủ sách cá nhân</title>
</head>

<body>
    <h1>Tủ sách của bạn</h1>

    <?php if (count($clicked_books) > 0 && $result->num_rows > 0): ?>
        <ul>
            <?php while ($row = $result->fetch_assoc()): ?>
                <li>
                    <img src="images/<?php echo $row['book_img']; ?>" alt="<?php echo $row['book_title']; ?>">
                    <h2><?php echo $row['book_title']; ?></h2>
                    <p>Tác giả: <?php echo $row['book_author']; ?></p>
                    <p>Giá: <?php echo $row['price']; ?> VNĐ</p>
                    <a href="reader.php?book_id=<?php echo $row['book_id']; ?>" class="btn btn-primary">Đọc sách</a>
                    <a href="reader.php?book_id=<?php echo $row['book_id']; ?>" class="btn btn-danger">Nghe sách</a>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>Không có sách nào trong tủ sách của bạn.</p>
    <?php endif; ?>


</body>

</html>

<?php
$conn->close();
?>