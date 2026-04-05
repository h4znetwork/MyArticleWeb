<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = '$user'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        if (password_verify($pass, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            $_SESSION['login_status'] = true;
            $_SESSION['profile_pic'] = $row['profile_pic'];

            header("Location: index.php");
            exit(); 
        } else {
            echo "<script>alert('Password salah!'); window.location='Login/login.html';</script>";
        }
    } else {
        echo "<script>alert('Username tidak terdaftar!'); window.location='Login/login.html';</script>";
    }
}
?>