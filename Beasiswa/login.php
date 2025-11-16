<?php
include 'koneksi.php';

if (isset($_POST['Login'])) {
    $Username = $_POST['Username'];
    $Password = $_POST['Password'];

    
    $query = "SELECT * FROM users WHERE username = '$Username'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

       
        if (password_verify($Password, $row['Password'])) {
            echo "<script>
                    alert('Login berhasil! Selamat datang, {$row['nama_lengkap']}');
                    window.location.href='homepage.html';
                  </script>";
        } else {
            echo "<script>alert('Password salah!');</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="register.css">
</head>
<body>
    <form action="" method="post">
        <div class="container">
            <h1>Login</h1>
            <hr>
            <label for="Username"><b>Username</b></label>
            <input type="text" placeholder="Enter Username" name="Username" id="Username" required>
            <br>
            <label for="Password"><b>Password</b></label>
            <input type="password" placeholder="Enter Password" name="Password" id="Password" required>
            <br>
            <button type="submit" name="Login">Login</button>
        </div>
        <div>
            <p>Belum punya akun? <a href="register.php">Registrasi</a></p>
        </div>
    </form>
</body>
</html>
