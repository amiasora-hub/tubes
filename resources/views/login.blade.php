<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $warga = mysqli_query($conn, "SELECT * FROM warga WHERE email='$email' AND password='$password'");
    if (mysqli_num_rows($warga) > 0) {
        $_SESSION['email'] = $email;
        header("Location: lapor_sampah.php"); exit;
    }

    $admin = mysqli_query($conn, "SELECT * FROM admin WHERE email='$email' AND id_admin='$password'");
    if (mysqli_num_rows($admin) > 0) {
        $_SESSION['email'] = $email;
        header("Location: jadwal.php"); exit;
    }

    $error = "Email atau password salah!";
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <form method="post" class="form-box">
    <h2>Login</h2>
    <input type="email" name="email" placeholder="Email"><br>
    <input type="password" name="password" placeholder="Password/ID Admin"><br>
    <button name="login">Login</button><br>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
  </form>
</body>
</html>