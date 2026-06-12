<?php
session_start();
require 'koneksi.php';

$error = "";

if (isset($_POST['login'])) {

    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM admin
    WHERE username='$user'
    AND password='$pass'");

    if (!$query) {
        die("Query Error : " . mysqli_error($conn));
    }

    $cek = mysqli_num_rows($query);

    if ($cek > 0) {

        $d = mysqli_fetch_assoc($query);

        $_SESSION['id_admin'] = $d['id_admin'];
        $_SESSION['nama_admin'] = $d['nama_admin'];

        header("Location: dashboard.php");
        exit;

    } else {

        $error = "Username atau password salah!";

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Admin SiTani</title>

    <!-- Menghubungkan file CSS -->
    <link rel="stylesheet" href="style.css">

</head>
<body>

<div class="login-box">

<h2>Login Admin SiTani</h2>

<?php
if ($error != "") {
    echo "<p class='error'>$error</p>";
}
?>

<form method="POST">

<label>Username</label>
<br>
<input type="text" name="username" required>

<br><br>

<label>Password</label>
<br>
<input type="password" name="password" required>

<br><br>

<button type="submit" name="login">
Login
</button>

</form>

</div>

</body>
</html>