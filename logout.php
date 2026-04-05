<?php
session_start();
session_unset();    // Bersihkan semua variabel sesi
session_destroy();  // Hancurkan sesi di server

// Tendang balik ke halaman utama
header("Location: index.php");
exit();
?>