<?php
session_start();
require 'koneksi.php';

$total = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beyond Borders</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- NAVBAR -->
    <nav>
        <div class="logo">🌍 BEYOND BORDERS </div>
        <div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="globe">🌏</div>
        <small>Explore the World</small>
        <h1>Welcome to <br><span>The Mystery World Tour</span></h1>
        <p>
            <span>Dunia mana yang belum kamu jelajah?</span>
            Masuk untuk melihat dunia mu sebenarnya bersama 
            <strong><?= (int)$total ?></strong> penjelajah lainnya.
        </p>

        <?php if (isset($_SESSION['user_id'])): ?>
            <p>Halo, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>! 👋</p>
            <a href="dashboard.php" class="btn btn-primary">Masuk ke Dashboard</a>
        <?php else: ?>
            <a href="register.php" class="btn btn-primary">Mulai Perjalanan</a>
            <a href="login.php" class="btn btn-outline">Login</a>
        <?php endif; ?>
    </section>

    <!-- GALERI -->
    <section class="gallery">
        <h2>Destinasi Populer</h2>
        <p class="sub">Negara Populer Yang Sudah Kamu Kunjungi</p>

        <div class="grid">
            <div class="card c1">
                <span class="emoji">🗼</span>
                <h3>Français</h3>
                <p>Ville de lumière et de romance</p>
            </div>
            <div class="card c2">
                <span class="emoji">🏯</span>
                <h3>Japan</h3>
                <p>Dentō to tekunorojī no yūgō</p>
            </div>
            <div class="card c3">
                <span class="emoji">🏝️</span>
                <h3>Bali</h3>
                <p>Pantai, sawah, dan budaya</p>
            </div>
            <div class="card c4">
                <span class="emoji">🗽</span>
                <h3>New York</h3>
                <p>The city that never sleeps</p>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>&copy; <?= date('Y') ?> World Gallery Journey. All rights reserved.</footer>

</body>
</html>