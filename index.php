<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyWebsite</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel="stylesheet">

</head>
<body>
    <header>
  <nav class="navbar">
    <div class="menu-toggle" id="mobile-menu">
      <span class="bar"></span>
      <span class="bar"></span>
      <span class="bar"></span>
    </div>

    <h1 class="nav-title" id="nav-title">H4Z NETWORK</h1>

    <div class="search-container" id="search-container">
      <input type="text" placeholder="Search this website" id="search-input" class="search-input">
      <div class="search-icon" id="search-btn">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
      </div>
    </div>
  </nav>
</header>
    <div class="sidebar" id="sidebar">
        <div class="profile">
            <img src="<?php echo !empty($_SESSION['profile_pic']) ? $_SESSION['profile_pic'] : 'image/default_pp.jpg'; ?>" alt="">
            
            <?php if (isset($_SESSION['login_status']) && $_SESSION['login_status'] === true): ?>
                <h3> <?php echo $_SESSION['username']; ?></h3>
                
                <a href="profile.php" class="profile-link">VISIT PROFILE</a>
                
                <hr class="profile-divider">
                
                <a href="#" onclick="openModal()" class="profile-link">GANTI FOTO PROFIL</a>
                
            <?php else: ?>
                <h3> Username</h3> 
                <a href="#" class="profile-link">VISIT PROFILE</a>
            <?php endif; ?>
        </div>

        <hr>
        <div class="menu-item dropdown-btn"> <span class="arrow">▼</span> My Projects <span class="arrow">▼</span>
        </div>
        <div class="dropdown-content">
            
            <div class="sub-dropdown">
                <div class="sub-dropdown-btn"> <span class="arrow">▼</span>2026 <span class="arrow">▼</span>
                </div>
                <div class="sub-dropdown-content">
                    
                    <div class="project-dropdown">
                        <div class="project-btn">February </div>
                        <div class="project-content">
                            <a href="#">- Sistem Smart Farming IoT</a>
                            <a href="#">- Web Dashboard Multi-User</a>
                        </div>
                    </div>

                    <div class="project-dropdown">
                        <div class="project-btn">March </div>
                        <div class="project-content">
                            <a href="#">- Konfigurasi VLAN Cisco</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="sub-dropdown">
                <div class="sub-dropdown-btn"> <span class="arrow">▼</span>
                2025 <span class="arrow">▼</span>
                </div>
                <div class="sub-dropdown-content">
                    <div class="project-dropdown">
                        <div class="project-btn">September </div>
                        <div class="project-content">
                            <a href="#">- Desain Packaging Produk</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <hr>
        
        <?php if (isset($_SESSION['login_status']) && $_SESSION['login_status'] === true): ?>
            <a href="logout.php" class="report">LOGOUT</a>
        <?php else: ?>
            <a href="Login/login.html" class="report">LOGIN</a>
        <?php endif; ?>
    </div>

    <div class="overlay" id="overlay"></div>
    <div id="content-area">
        <div class="container">
            <img src="image/Anime-Girl-Rain.png">
        </div>

        <div class="article-grid">
        
        <a href="artikel/nano-b-artikel.php?id=1" class="card-link-wrapper">
            <article class="tech-card">
                
                <div class="tech-card-image-box">
                    <img src="artikel/nano-b.png" alt="Terminal" class="tech-card-img">
                    
                    <div class="tech-read-time">
                        <i class='bx bx-time-five'></i> 6 menit baca
                    </div>
                </div>
                
                <div class="tech-card-content">
                    <h3 class="tech-card-title">Nano Banana : Cara generate gambar yang keren.</h3>
                    
                    <div class="tech-card-footer">
                        <span class="tech-card-date">19 Desember, 2025</span>
                        <span class="tech-btn-read">Baca Selengkapnya</span>
                    </div>
                </div>
                
            </article>
        </a>

        <a href="artikel/baca_artikel.php?id=2" class="card-link-wrapper">
            <article class="tech-card">
                
                <div class="tech-card-image-box">
                    <img src="artikel/ai.jpg" alt="AI" class="tech-card-img">
                    
                    <div class="tech-read-time">
                        <i class='bx bx-time-five'></i> 4 menit baca
                    </div>
                </div>
                
                <div class="tech-card-content">
                    <h3 class="tech-card-title">Bagaimana cara menggunakan AI dengan bijak?</h3>
                    
                    <div class="tech-card-footer">
                        <span class="tech-card-date">1 Januari, 2026</span>
                        <span class="tech-btn-read">Baca Selengkapnya</span>
                    </div>
                </div>
                
            </article>
        </a>

        <a href="artikel/baca_artikel.php?id=3" class="card-link-wrapper">
            <article class="tech-card">
                
                <div class="tech-card-image-box">
                    <img src="artikel/qwen.png" alt="Terminal" class="tech-card-img">
                    
                    <div class="tech-read-time">
                        <i class='bx bx-time-five'></i> 5 menit baca
                    </div>
                </div>
                
                <div class="tech-card-content">
                    <h3 class="tech-card-title">Cara install lokal ai qwen 2.5</h3>
                    
                    <div class="tech-card-footer">
                        <span class="tech-card-date">5 Januari, 2025</span>
                        <span class="tech-btn-read">Baca Selengkapnya</span>
                    </div>
                </div>
                
            </article>
        </a>

        <a href="artikel/baca_artikel.php?id=4" class="card-link-wrapper">
            <article class="tech-card">
                
                <div class="tech-card-image-box">
                    <img src="artikel/arch.png" alt="Terminal" class="tech-card-img">
                    
                    <div class="tech-read-time">
                        <i class='bx bx-time-five'></i> 10 menit baca
                    </div>
                </div>
                
                <div class="tech-card-content">
                    <h3 class="tech-card-title">Instalasi arch linux di virtualbox.</h3>
                    
                    <div class="tech-card-footer">
                        <span class="tech-card-date">31 Oktober, 2025</span>
                        <span class="tech-btn-read">Baca Selengkapnya</span>
                    </div>
                </div>
                
            </article>
        </a>

        <a href="artikel/baca_artikel.php?id=5" class="card-link-wrapper">
            <article class="tech-card">
                
                <div class="tech-card-image-box">
                    <img src="artikel/mint.png" alt="Terminal" class="tech-card-img">
                    
                    <div class="tech-read-time">
                        <i class='bx bx-time-five'></i> 10 menit baca
                    </div>
                </div>
                
                <div class="tech-card-content">
                    <h3 class="tech-card-title">Instalasi mint linux di virtualbox.</h3>
                    
                    <div class="tech-card-footer">
                        <span class="tech-card-date">2 Januari, 2026</span>
                        <span class="tech-btn-read">Baca Selengkapnya</span>
                    </div>
                </div>
                
            </article>
        </a>

        <a href="artikel/baca_artikel.php?id=6" class="card-link-wrapper">
            <article class="tech-card">
                
                <div class="tech-card-image-box">
                    <img src="artikel/debian.png" alt="Terminal" class="tech-card-img">
                    
                    <div class="tech-read-time">
                        <i class='bx bx-time-five'></i> 10 menit baca
                    </div>
                </div>
                
                <div class="tech-card-content">
                    <h3 class="tech-card-title">Instalasi debian linux di virtualbox</h3>
                    
                    <div class="tech-card-footer">
                        <span class="tech-card-date">4 Februari, 2026</span>
                        <span class="tech-btn-read">Baca Selengkapnya</span>
                    </div>
                </div>
                
            </article>
        </a>

        </div>

    </div>

    <script src="backend.js"></script>

    <div id="photoModal" class="modal-photo">
        <div class="modal-content-glass">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h2>Pilih Avatar Kamu</h2>

        <form action="update_photo.php" method="POST" class="avatar-selection">
                <label>
                    <input type="radio" name="selected_photo" value="photo_profile/tron1.jpg" required>
                    <img src="photo_profile/tron1.jpg" alt="Avatar 1">
                </label>
                <label>
                    <input type="radio" name="selected_photo" value="photo_profile/tron2.jpg" required>
                    <img src="photo_profile/tron2.jpg" alt="Avatar 2">
                </label>
                <label>
                    <input type="radio" name="selected_photo" value="photo_profile/tron3.jpg" required>
                    <img src="photo_profile/tron3.jpg" alt="Avatar 3">
                </label>
                <label>
                    <input type="radio" name="selected_photo" value="photo_profile/tron4.jpg" required>
                    <img src="photo_profile/tron4.jpg" alt="Avatar 4">
                </label>
                <label>
                    <input type="radio" name="selected_photo" value="photo_profile/tron5.jpg" required>
                    <img src="photo_profile/tron5.jpg" alt="Avatar 5">
                </label>
                <label>
                    <input type="radio" name="selected_photo" value="photo_profile/Anime-Girl1.png">
                    <img src="photo_profile/Anime-Girl1.png" alt="Anime Girl 1">
                </label>
                <label>
                    <input type="radio" name="selected_photo" value="photo_profile/Anime-Girl2.png">
                    <img src="photo_profile/Anime-Girl2.png" alt="Anime Girl 2">
                </label>
                <label>
                    <input type="radio" name="selected_photo" value="photo_profile/Anime-Girl3.png">
                    <img src="photo_profile/Anime-Girl3.png" alt="Anime Girl 3">
                </label>
                <label>
                    <input type="radio" name="selected_photo" value="photo_profile/Anime-Girl4.png">
                    <img src="photo_profile/Anime-Girl4.jpeg" alt="Anime Girl 4">
                </label>
                <label>
                    <input type="radio" name="selected_photo" value="photo_profile/Anime-Girl5.png">
                    <img src="photo_profile/Anime-Girl5.png" alt="Anime Girl 5">
                </label>
                
                <button type="submit" class="btn-save-photo">Simpan Foto</button>
            </form>
        </div>
    </div>

    <footer class="site-footer">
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
                <a href='https://instagram.com/h4zlnxproject'><i class='bx bxl-instagram'></i></a>
                <a href="#"><i class='bx bxl-youtube'></i> <span class="yt-count">157K</span></a>
                <a href='https://github.com/h4fx0arch'><i class='bx bxl-github'></i></a>
            </div>

        </div>
    </footer>

    <script>
        function openModal() {
            document.getElementById("photoModal").style.display = "flex";
        }
        function closeModal() {
            document.getElementById("photoModal").style.display = "none";
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ambil semua tombol yang bisa diklik di sidebar
            const toggles = document.querySelectorAll('.dropdown-btn, .sub-dropdown-btn, .project-btn');

            toggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.stopPropagation(); // Biar kliknya gak bocor ke elemen lain
                    
                    // Cari tempat konten (div) tepat di bawah tombol yang diklik
                    const content = this.nextElementSibling;
                    const arrow = this.querySelector('.arrow');

                    // Logika Buka/Tutup
                    if (content.style.display === "flex") {
                        content.style.display = "none";
                        arrow.classList.remove('rotate-arrow');
                    } else {
                        content.style.display = "flex";
                        arrow.classList.add('rotate-arrow');
                    }
                });
            });
        });
    </script>
</body>
</html>