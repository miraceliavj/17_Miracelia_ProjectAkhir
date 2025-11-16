<?php
include 'koneksi.php';

if (isset($_POST['Registrasi'])) {
    $Full_Name =$_POST['Full_Name'];
    $Username = $_POST['Username'];
    $Age = $_POST['Age'];
    $Email = $_POST['Email'];
    $Password = password_hash($_POST['Password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (Full_Name, Username, Age, Email, Password)
              VALUES ('$Full_Name','$Username', '$Age','$Email','$Password')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>
                alert('Registrasi berhasil! Silakan login.');
                window.location.href='login.php';
              </script>";
    } else {
        echo "Registrasi gagal: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <link rel="stylesheet" href="register.css">
</head>
<body>
    <form action="" method="post">
        <div class="container">
            <h1>Registrasi</h1>
            <p>Isi form ini untuk membuat akun baru.</p>
            <hr>

            <label for="Full_Name"><b>Full Name</b></label>
            <input type="text" placeholder="Enter Full Name" name="Full_Name" id="Full_Name" required>
            <br>

            <label for="Username"><b>Username</b></label>
            <input type="text" placeholder="Enter Username" name="Username" id="Username" required>
            <br>

            <label for="Age"><b>Age</b></label>
            <input type="integer" placeholder="Enter Age" name="Age" id="Age" required>
            <br>

            <label for="Email"><b>Email</b></label>
            <input type="text" placeholder="Enter Email" name="Email" id="Email" required>
            <br>

            <label for="Password"><b>Password</b></label>
            <input type="password" placeholder="Enter Password" name="Password" id="Password" required>
            <br>

            

            <button type="submit" name="Registrasi">Register</button>
        </div>
        <div>
            <p>Sudah punya akun? <a href="login.php">Login</a></p>
        </div>
    </form>
</body>
</html>
