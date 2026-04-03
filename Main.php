<?php
$uploadDir = "uploads/";
$imagePath = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES["image"])) {
        $fileName = basename($_FILES["image"]["name"]);
        $targetFile = $uploadDir . $fileName;

        // Tạo thư mục nếu chưa có
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $imagePath = $targetFile;
        } else {
            echo "Upload thất bại!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chính</title>
    <!-- Dark Mode -->
    
    <!-- <div class="container">
        <h1>Trang chính</h1> <button id="darkBtn" onclick="toggleDarkMode()">☀️</button>
    </div> -->
    <link rel="stylesheet" href="Main.css">
    <script>
if (localStorage.getItem("darkMode") === "on") {
    document.documentElement.classList.add("dark");
}
</script>
</head>
<body id="body">

<!-- Thanh trên -->
<div class="top-bar">
    <h1>Trang chính</h1>

    <!-- Nút dark mode -->
    <button id="darkBtn" onclick="toggleDarkMode()">☀️</button>

    <!-- ✅ NÚT LOGIN (avatar) -->
    <a href="login.php">
        <div class="avatar"></div>
    </a>
</div>

<div class="container">

    <!-- Upload -->
    <div class="card">
        <h3>Upload ảnh</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="image" required>
            <br>
            <button type="submit">Upload</button>
        </form>
    </div>

    <!-- Hiển thị ảnh -->
    <div class="card">
        <h3>Ảnh của bạn</h3>

        <?php if ($imagePath != ""): ?>
            <img src="<?php echo $imagePath; ?>">
        <?php else: ?>
            <p>Chưa có ảnh</p>
        <?php endif; ?>

    </div>

</div>

<script>
function setIcon() {
    const btn = document.getElementById("darkBtn");
    if (!btn) return;

    if (document.documentElement.classList.contains("dark")) {
        btn.innerHTML = "🌙"; // dark → mặt trăng
    } else {
        btn.innerHTML = "☀️"; // light → mặt trời
    }
}

// Khi load trang
document.addEventListener("DOMContentLoaded", function () {
    if (localStorage.getItem("darkMode") === "on") {
        document.documentElement.classList.add("dark");
    }
    setIcon();
});

function toggleDarkMode() {
    const html = document.documentElement;

    html.classList.toggle("dark");

    if (html.classList.contains("dark")) {
        localStorage.setItem("darkMode", "on");
    } else {
        localStorage.setItem("darkMode", "off");
    }

    setIcon();
}
</script>

</body>
</html>