<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "book_content";  // Tên cơ sở dữ liệu của bạn

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Lấy book_id từ URL
if (isset($_GET['book_id'])) {
    $book_id = intval($_GET['book_id']);  // Đảm bảo bảo mật
    $sql = "SELECT name FROM content WHERE id = $book_id";  // Truy vấn nội dung sách dựa trên book_id
    $result = $conn->query($sql);

    // Kiểm tra nếu có kết quả
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $textFromDB = $row['name'];
    } else {
        $textFromDB = "Không tìm thấy văn bản.";
    }
} else {
    $textFromDB = "ID sách không được cung cấp.";
}

// Đóng kết nối
$conn->close();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đọc sách</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <script src="https://code.responsivevoice.org/responsivevoice.js?key=hTMlidmB"></script>
</head>

<body class="">
    <div id="textContent">
        <?php echo $textFromDB; ?>
    </div>

    <button onclick="playText()">Chuyển thành giọng nói</button>
    <a href="index.php" class="btn btn-outline-success">Home</a>

    <script>
        var textFromDB = "<?php echo $textFromDB; ?>";

        function playText() {
            responsiveVoice.speak(textFromDB, "Vietnamese Female");
        }
    </script>

</body>

</html>