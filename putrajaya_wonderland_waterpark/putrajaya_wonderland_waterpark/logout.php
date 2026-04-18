<?php
// 1. Mula sesi untuk akses data sedia ada
session_start();

// 2. Kosongkan semua pembolehubah sesi
$_SESSION = array();

// 3. Musnahkan sesi sepenuhnya
session_destroy();

// 4. Redirect pengguna kembali ke halaman Login
header("Location: login.php");
exit();
?>