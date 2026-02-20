<?php

include("conn.php");
$users = mysqli_query($conn, "SELECT * FROM users");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
</head>

<body>

    <table border="1" cellpading="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Password</th>
            <th>Nama</th>
            <th>Email</th>
        </tr>

        <?php $i = 1; ?>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $i; ?></td>
                <td><?= $user['username']; ?></td>
                <td><?= $user['password']; ?></td>
                <td><?= $user['nama']; ?></td>
                <td><?= $user['email']; ?></td>
            </tr>
            <?php $i++; ?>
        <?php endforeach; ?>
    </table>

    <a href="login.php">Halaman login</a>
    <a href="registrasi.php">Halaman registrasi</a>

</body>

</html>