<?php

$conn = mysqli_connect("localhost", "root", "", "tugas");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}


function registrasi($data)
{
    global $conn;

    $username = strtolower(trim($data["username"]));
    $password = $data["password"];
    $password2 = $data["password2"];
    $nama = trim($data["nama"]);
    $email = strtolower(trim($data["email"]));

    // cek username sudah ada
    $cek = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
    if (mysqli_fetch_assoc($cek)) {
        return 0;
    }

    if ($password !== $password2) {
        return 0;
    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, password, nama, email)
              VALUES ('$username', '$password', '$nama', '$email')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function login($data)
{
    global $conn;

    $username = $data["username"];
    $password = $data["password"];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE username='$username'"
    );

    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user["password"])) {
        return $user;
    }

    return false;
}
?>