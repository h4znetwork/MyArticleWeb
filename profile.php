<?php
session_start();
include 'db.php';

// Proteksi: Kalau belum login, tendang ke halaman login
if (!isset($_SESSION['login_status']) || $_SESSION['login_status'] !== true) {
    header("Location: Login/login.html");
    exit();
}

$username = $_SESSION['username'];
$profile_pic = !empty($_SESSION['profile_pic']) ? $_SESSION['profile_pic'] : 'image/Anime-Purple-eyes (Edited).png';

// AMBIL SEMUA DATA DARI DATABASE BERDASARKAN USERNAME
$query = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

// Masukin data dari MariaDB ke variabel PHP
$email = $row['email'];
$role = $row['role'];
$location = $row['location'];
$phone = $row['phone'];
$facebook = $row['facebook'];
$contributions = $row['contributions'];
$time_spent = $row['time_spent'];
$rating = $row['rating'];
$reviews = $row['reviews'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | <?php echo $username; ?></title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            margin: 0; 
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: url('image/Video Game - The Blackstreets copy.jpeg') no-repeat center center/cover;
            background-color: #0b0c10; /* Warna cadangan gelap */
            color: #fff;
            min-height: 100vh;
        }

        .top-navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .nav-brand {
            font-size: 22px;
            font-weight: 600;
            letter-spacing: 2px;
            color: #fff;
        }
        .search-box {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.1);
            padding: 8px 15px;
            border-radius: 20px;
            width: 300px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .search-box i { color: #ccc; font-size: 18px; }
        .search-box input {
            background: transparent; border: none; outline: none;
            color: #fff; margin-left: 10px; width: 100%; font-family: 'Poppins', sans-serif;
        }
        .search-box input::placeholder { color: #aaa; }
        .nav-links a {
            color: #7cfff8; text-decoration: none; font-weight: 600; transition: 0.3s;
        }
        .nav-links a:hover { color: #fff; }

        .profile-container {
            display: flex; justify-content: center; align-items: center;
            padding: 50px 20px;
        }
        .profile-card {
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px;
            width: 450px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
        }

        .avatar-img {
            width: 130px; height: 130px;
            border-radius: 50%; object-fit: cover;
            border: 3px solid #7cfff8;
            box-shadow: 0 0 20px rgba(0, 188, 212, 0.6);
            margin-bottom: 15px;
        }

        .profile-name { margin: 0; font-size: 26px; font-weight: 600; }
        .profile-role { margin: 5px 0 15px; color: #7cfff8; font-size: 15px; font-weight: 600; letter-spacing: 1px; }

        .meta-info {
            display: flex; justify-content: center; gap: 20px;
            font-size: 12px; color: #ccc; margin-bottom: 15px;
        }
        .meta-item { display: flex; align-items: center; gap: 5px; }
        .meta-item i { font-size: 16px; color: #7cfff8; }

        .rating-box {
            display: flex; justify-content: center; align-items: center; gap: 5px;
            margin-bottom: 25px;
        }
        .stars i { color: #7cfff8; font-size: 18px; }
        .review-text { font-size: 13px; color: #aaa; margin-left: 5px; }

        .stats-grid {
            display: flex; justify-content: space-between; gap: 15px;
            margin-bottom: 25px;
        }
        .stat-box {
            background: rgba(0, 0, 0, 0.3);
            flex: 1; padding: 15px; border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .stat-box h3 { margin: 0; color: #fff; font-size: 22px; }
        .stat-box p { margin: 5px 0 0; font-size: 12px; color: #f1c40f; font-weight: 600; }

        .contact-info {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px; border-radius: 15px;
            text-align: left;
        }
        .contact-item {
            display: flex; align-items: center; gap: 15px;
            margin-bottom: 15px; font-size: 14px;
        }
        .contact-item:last-child { margin-bottom: 0; }
        .contact-item i { font-size: 20px; color: #7cfff8; }

        }
    </style>
</head>
<body>
    <nav class="top-navbar">
        <div class="nav-brand">H4Z NETWORK</div>
        <div class="search-box">
            <i class='bx bx-search'></i>
            <input type="text" placeholder="Search resources, projects...">
        </div>
        <div class="nav-links">
            <a href="index.php"><i class='bx bx-home-alt'></i> Back to Home</a>
        </div>
    </nav>

    <div class="profile-container">
        <div class="profile-card">
            
            <img src="<?php echo $profile_pic; ?>" alt="Profile Picture" class="avatar-img">
            
            <h2 class="profile-name"><?php echo $username; ?></h2>
            <p class="profile-role"><?php echo $role; ?></p>

            <div class="meta-info">
                <div class="meta-item">
                    <i class='bx bxs-map'></i>
                    <span><?php echo $location; ?></span>
                </div>
                <div class="meta-item">
                    <i class='bx bxl-facebook-circle'></i>
                    <span><?php echo $facebook; ?></span>
                </div>
            </div>

            <div class="rating-box">
                <div class="stars">
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star-half'></i>
                </div>
                <span class="review-text"><?php echo $rating; ?> (<?php echo $reviews; ?> reviews)</span>
            </div>

            <div class="stats-grid">
                <div class="stat-box">
                    <h3><?php echo $contributions; ?></h3>
                    <p>Contributions</p>
                </div>
                <div class="stat-box">
                    <h3><?php echo $time_spent; ?></h3>
                    <p>Time Spent</p>
                </div>
            </div>

            <div class="contact-info">
                <div class="contact-item">
                    <i class='bx bxs-envelope'></i>
                    <span><?php echo $email; ?></span>
                </div>
                <div class="contact-item">
                    <i class='bx bxs-phone'></i>
                    <span><?php echo $phone; ?></span>
                </div>
            </div>

        </div>
    </div>

</body>
</html>