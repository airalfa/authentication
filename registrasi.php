<?php
require 'conn.php';

if (isset($_POST["register"])) {

    if (registrasi($_POST) > 0) {
        echo "<script>
                alert('Registrasi berhasil!');
                window.location='login.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Registrasi gagal!');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Register</title>
</head>

<body>

    <h1>Register</h1>

    <?php if ($status != ""): ?>
        <p><?= $status; ?></p>
    <?php endif; ?>

    <form method="post">

        <label>Username</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <label>Confirm Password</label><br>
        <input type="password" name="password2" required><br><br>

        <label>Nama</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Email</label><br>
        <input type="email" name="email" required><br><br>

        <button type="submit" name="register">Register</button>

    </form>

</body>

</html>