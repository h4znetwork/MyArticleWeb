<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['username'])) {
    $new_photo = $_POST['selected_photo'];
    $user = $_SESSION['username'];

    // Update data di MariaDB
    $query = "UPDATE users SET profile_pic = '$new_photo' WHERE username = '$user'";
    
    if (mysqli_query($conn, $query)) {
        // Update session biar halamannya langsung berubah tanpa perlu relogin
        $_SESSION['profile_pic'] = $new_photo;
        header("Location: index.php");
        exit();
    } else {
        echo "Error update foto!";
    }
}
?>