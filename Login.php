<?php
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $user = $_POST['username'] ?? null;;
    $pass = $_POST['password'] ?? null;; 

    if ($user == "admin" && $pass == "123") {
        echo "✅Đăng nhập thành công!";
    } else {
        echo "❌Sai tài khoản hoặc mật khẩu!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="Login.css">
</head>
<body>
<table border = "0" align = "center">
<tr><td align = "center" ><h3>Trang đăng nhập</h3></td></tr>

<!-- Hiển thị thông báo -->


<form method="POST">
    <tr><td><label>Tài khoản</label><br><input type="text" name="username" placeholder="Tài khoản" required></td></tr>
    <tr><td><label>Mật Khẩu</label><br><input type="password" name="password" placeholder="Mật khẩu" required></td></tr>
    <tr><td><input type ="checkbox" name = "mk" ><b> Quên mật khẩu</b> <br></td></tr>
    <tr><td align = "right" ><b><button type="submit">Đăng nhập</button></b><br></td></tr>
</form>
</table>
</body>
</html>