<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Keamanan: Enkripsi password sebelum disimpan (Hashing)
    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

    // Query untuk memasukkan data (SQL)
    $sql = "INSERT INTO users (username, email, password) VALUES ('$user', '$email', '$hashed_password')";

    if (mysqli_query($conn, $sql)) {
        echo "Registrasi berhasil! Silakan login.";
        header("refresh:2;url=Login/login.html"); // Balik ke page login setelah 2 detik
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>