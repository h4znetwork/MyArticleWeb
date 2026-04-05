<?php
session_start();
// include '../db.php'; // Biarin di-comment dulu kalau belum konek DB

// Data Dummy
$title = "Nano Banana : Cara generete gambar yang keren";
$author = "H4Z-Network";
$date = "December 19, 2025";
$read_time = "6 menit baca";

// Path gambar sesuaikan dengan gambar Yosemite lo
$image_path = "../artikel/nano-b.png"; 

$content = <<<HTML
    <p>Dunia kecerdasan buatan (AI) berkembang sangat cepat, namun rahasia di balik hasil yang akurat bukan terletak pada modelnya saja, melainkan pada bagaimana kita memberikan instruksi. Inilah yang kita sebut dengan <strong>Prompt Engineering</strong>.</p>

    <h2>1. Berikan Konteks yang Jelas</h2>
    <p>AI bekerja maksimal saat ia tahu "siapa" dirinya dan "apa" tujuannya. Jangan hanya bertanya <code>"Buatkan kode PHP login"</code>. Cobalah lebih spesifik seperti: <code>"Bertindaklah sebagai Senior Web Developer, buatkan skrip login PHP yang aman menggunakan password_hash dan koneksi MariaDB."</code></p>

    <h2>2. Gunakan Struktur "Task-Constraint-Output"</h2>
    <p>Agar hasil tidak melebar, gunakan rumus tiga pilar ini:</p>
    <ul>
        <li><strong>Task:</strong> Apa yang ingin dicapai? (Contoh: Menjelaskan cara kerja VLAN).</li>
        <li><strong>Constraint:</strong> Apa batasannya? (Contoh: Jangan gunakan bahasa yang terlalu teknis, maksimal 3 paragraf).</li>
        <li><strong>Output:</strong> Bagaimana formatnya? (Contoh: Gunakan bullet points atau tabel).</li>
    </ul>

    <h2>3. Teknik Iterasi (Jangan Menyerah di Prompt Pertama)</h2>
    <p>Prompting itu seperti melakukan <em>debugging</em> pada skrip Bash di Arch Linux kamu. Jika hasil pertama kurang memuaskan, berikan feedback. Katakan: <code>"Hasilnya bagus, tapi tolong buatkan bagian CSS-nya lebih ke arah Glassmorphism dengan warna neon."</code></p>

    <p>Dengan menguasai teknik "Nano Banana" ini, kamu bisa menghemat waktu berjam-jam saat ngoding atau mengerjakan proyek IoT kamu. Apakah kamu siap menjadi master prompting?</p>
HTML;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> | H4Z Network</title>
    
    <link rel="stylesheet" href="../style.css"> 
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        /* --- CSS KHUSUS HALAMAN ARTIKEL & LAYOUT 2 KOLOM --- */
        body { background-color: #0b0c10; color: #c5c6c7; font-family: 'Poppins', sans-serif; margin: 0; }

        /* KUNCI GRID: Bungkus utama yang membelah halaman jadi 2 */
        .page-wrapper {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 320px; /* Kiri nyesuaikan, Kanan fix 320px */
            gap: 50px;
        }

        /* Batasan Gambar Biar Nggak Raksasa */
        .article-cover {
            width: 100%;
            height: 400px; /* Tinggi fix biar rapi */
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .back-btn { display: inline-flex; align-items: center; color: #888; text-decoration: none; margin-bottom: 25px; transition: 0.3s; }
        .back-btn:hover { color: #00bcd4; }
        .article-title { color: #ffffff; font-size: 38px; line-height: 1.3; margin-bottom: 15px; }
        
        .article-meta { display: flex; flex-wrap: wrap; gap: 20px; font-size: 14px; color: #00bcd4; padding-bottom: 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); margin-bottom: 30px; }
        .meta-item { display: flex; align-items: center; gap: 6px; }
        
        .article-body p { font-size: 17px; line-height: 1.8; margin-bottom: 20px; color: #ddd; }
        .article-body h2 { color: #fff; margin-top: 40px; margin-bottom: 15px; font-size: 24px; }
        .article-body code { background: #1f2833; color: #00bcd4; padding: 2px 6px; border-radius: 4px; font-family: monospace; }

        /* --- SIDEBAR KANAN --- */
        .sidebar-right { padding-top: 60px; }
        .sidebar-title-box { border-bottom: 1px solid #333; margin-bottom: 20px; }
        .sidebar-title { background-color: #fff; color: #000; display: inline-block; padding: 5px 20px; transform: skew(-15deg); margin: 0; font-size: 18px; }
        .sidebar-title span { display: inline-block; transform: skew(15deg); font-weight: bold; }
        
        .sidebar-item { display: flex; gap: 15px; text-decoration: none; color: #fff; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #222; transition: 0.3s; }
        .sidebar-item:hover { transform: translateX(5px); }
        .sidebar-item img { width: 80px; height: 50px; object-fit: cover; border-radius: 6px; }
        .sidebar-info h4 { margin: 0 0 8px 0; font-size: 14px; line-height: 1.4;}
        .sidebar-info p { margin: 0; font-size: 12px; color: #888; display: flex; align-items: center; gap: 5px; }

        /* Responsif untuk HP */
        @media (max-width: 850px) { .page-wrapper { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <div class="page-wrapper">
        
        <main class="article-content">
            <a href="../index.php" class="back-btn"><i class='bx bx-left-arrow-alt'></i> Back to Home</a>
            
            <img src="<?php echo $image_path; ?>" alt="Cover Image" class="article-cover">
            <h1 class="article-title"><?php echo $title; ?></h1>
            
            <div class="article-meta">
                <div class="meta-item"><i class='bx bxs-user'></i> <?php echo $author; ?></div>
                <div class="meta-item"><i class='bx bxs-calendar'></i> <?php echo $date; ?></div>
                <div class="meta-item"><i class='bx bx-time-five'></i> <?php echo $read_time; ?></div>
            </div>

            <div class="article-body">
                <?php echo $content; ?>
            </div>
        </main>

        <aside class="sidebar-right">
            <div class="sidebar-title-box">
                <h3 class="sidebar-title"><span>Artikel Lainnya</span></h3>
            </div>
            
            <div class="sidebar-list">
                <a href="#" class="sidebar-item">
                    <img src="../image/3d-tech.jpg" alt="Wallpaper">
                    <div class="sidebar-info">
                        <h4>10 Wallpaper keren untuk desktop kamu</h4>
                        <p><i class='bx bx-time-five'></i> 3 menit baca</p>
                    </div>
                </a>

                <a href="#" class="sidebar-item">
                    <img src="../artikel/ai.jpg" alt="AI">
                    <div class="sidebar-info">
                        <h4>Bagaimana cara menggunakan AI dengan bijak</h4>
                        <p><i class='bx bx-time-five'></i> 7 menit baca</p>
                    </div>
                </a>

                <a href="#" class="sidebar-item">
                    <img src="../artikel/qwen.png" alt="qwen">
                    <div class="sidebar-info">
                        <h4>Cara install lokal ai qwen 2.5</h4>
                        <p><i class='bx bx-time-five'></i> 3 menit baca</p>
                    </div>
                </a>

                <a href="#" class="sidebar-item">
                    <img src="../artikel/arch.png" alt="Arch">
                    <div class="sidebar-info">
                        <h4>Instalasi Arch Linux di virtualbox</h4>
                        <p><i class='bx bx-time-five'></i> 10 menit baca</p>
                    </div>
                </a>

                <a href="#" class="sidebar-item">
                    <img src="../artikel/mint.png" alt="mint">
                    <div class="sidebar-info">
                        <h4>Instalasi linux mint di virtualbox</h4>
                        <p><i class='bx bx-time-five'></i> 10 menit baca</p>
                    </div>
                </a>

                <a href="#" class="sidebar-item">
                    <img src="../artikel/debian.png" alt="debian">
                    <div class="sidebar-info">
                        <h4>Instalasi debian linux di virtualbox</h4>
                        <p><i class='bx bx-time-five'></i> 10 menit baca</p>
                    </div>
                </a>

                <a href="#" class="sidebar-item">
                    <img src="../artikel/ubuntu.png" alt="ubuntu">
                    <div class="sidebar-info">
                        <h4>Instalasi ubuntu linux di virtualbox</h4>
                        <p><i class='bx bx-time-five'></i> 10 menit baca</p>
                    </div>
                </a>

                <a href="#" class="sidebar-item">
                    <img src="../artikel/esp.png" alt="esp">
                    <div class="sidebar-info">
                        <h4>Pertama kali pakai esp? coba ini</h4>
                        <p><i class='bx bx-time-five'></i> 7 menit baca</p>
                    </div>
                </a>

                <a href="#" class="sidebar-item">
                    <img src="../artikel/arduino.png" alt="arduino">
                    <div class="sidebar-info">
                        <h4>Beberapa proyek keren arduino</h4>
                        <p><i class='bx bx-time-five'></i> 10 menit baca</p>
                    </div>
                </a>

                <a href="#" class="sidebar-item">
                    <img src="../image/3d-tech.jpg" alt="Wallpaper">
                    <div class="sidebar-info">
                        <h4>10 Wallpaper keren untuk desktop kamu</h4>
                        <p><i class='bx bx-time-five'></i> 3 menit baca</p>
                    </div>
                </a>

                <a href="#" class="sidebar-item">
                    <img src="../artikel/arch.png" alt="Arch">
                    <div class="sidebar-info">
                        <h4>Instalasi Arch Linux di virtualbox</h4>
                        <p><i class='bx bx-time-five'></i> 10 menit baca</p>
                    </div>
                </a>

                <a href="#" class="sidebar-item">
                    <img src="../image/3d-tech.jpg" alt="Wallpaper">
                    <div class="sidebar-info">
                        <h4>10 Wallpaper keren untuk desktop kamu</h4>
                        <p><i class='bx bx-time-five'></i> 3 menit baca</p>
                    </div>
                </a>

                <a href="#" class="sidebar-item">
                    <img src="../artikel/ai.jpg" alt="AI">
                    <div class="sidebar-info">
                        <h4>Bagaimana cara menggunakan AI dengan bijak</h4>
                        <p><i class='bx bx-time-five'></i> 7 menit baca</p>
                    </div>
                </a>

                <a href="#" class="sidebar-item">
                    <img src="../artikel/arch.png" alt="Arch">
                    <div class="sidebar-info">
                        <h4>Instalasi Arch Linux di virtualbox</h4>
                        <p><i class='bx bx-time-five'></i> 10 menit baca</p>
                    </div>
                </a>

            </div>
        </aside>

    </div> <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-left">
                <h2>H4Z NETWORK</h2>
                <p>Designed & Developed by <a href="#">H4Z</a></p>
            </div>
            <div class="footer-links">
                <a href="#">About</a>
                <a href="#">Contact</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Disclaimer</a>
            </div>
            <div class="footer-social">
                <a href="#"><i class='bx bxl-instagram'></i></a>
                <a href="#"><i class='bx bxl-youtube'></i> <span class="yt-count">2K</span></a>
                <a href="#"><i class='bx bxl-github'></i></a>
            </div>
        </div>
    </footer>

</body>
</html>