<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Beyond Borders</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

    <header class="navbar">
        <a href="index.php" class="brand">🌍 <span>Beyond Borders : Mengabadikan Keindahan Dunia Lewat Foto</span></a>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="galeri.php">Galeri</a>
            <a href="perjalanan.php">Perjalanan</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main class="isi">
        <h1>Halo, <em><?= htmlspecialchars($_SESSION['username']) ?></em> 👋</h1>
        <p>Selamat datang di dashboard Beyond Borders.</p>

        <div class="menu">
            <a href="galeri.php" class="menu-kartu">
                <span>🖼️</span>
                <h3>Lihat Galeri</h3>
                <p>Apakah Kamu Sudah Pernah Menemukan Tempat Seperti Ini?</p>
            </a>
            <a href="perjalanan.php" class="menu-kartu">
                <span>🧳</span>
                <h3>Perjalanan Saya</h3>
                <p>Sudah Siap Untuk Rencana dan Booking mu?</p>
            </a>
            <a href="index.php" class="menu-kartu">
                <span>🏠</span>
                <h3>Beranda</h3>
                <p>Kembali ke halaman awal</p>
            </a>
        </div>
    </main>

</body>
</html>