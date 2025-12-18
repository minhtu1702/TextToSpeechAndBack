<?php
session_start();

// Lưu vào session khi người dùng click vào sách
if (isset($_GET['book_id'])) {
    $book_id = $_GET['book_id'];

    // Kiểm tra xem book_id đã có trong session chưa
    if (!in_array($book_id, $_SESSION['clicked_books'])) {
        $_SESSION['clicked_books'][] = $book_id;  // Lưu sách vào session
    }
}

// Truy vấn và hiển thị danh sách sách trong cơ sở dữ liệu như trước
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

$sql = "SELECT * FROM ebook";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sách</title>
</head>

<body>
    <h1>Danh sách sách</h1>
    <ul>
        <?php while ($row = $result->fetch_assoc()): ?>
            <li>
                <a href="ebook.php?book_id=<?php echo $row['book_id']; ?>" class="book-link">
                    <?php echo $row['book_title']; ?>
                </a>
            </li>
        <?php endwhile; ?>
    </ul>
</body>

</html>

<?php
$conn->close();
?>