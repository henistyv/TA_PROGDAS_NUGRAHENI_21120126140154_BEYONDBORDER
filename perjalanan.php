<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$uid = $_SESSION['user_id'];

$daftarDestinasi = ['Paris','Roma','Kyoto','Bali','Dubai','New York','Rio','Sydney'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah') {
        $dest   = $_POST['destinasi'] ?? '';
        $brgkt  = $_POST['tgl_berangkat'] ?? '';
        $pulang = $_POST['tgl_pulang'] ?? '';
        $jml    = max(1, (int)($_POST['jumlah_orang'] ?? 1));
        $cat    = trim($_POST['catatan'] ?? '');

        if (!in_array($dest, $daftarDestinasi, true) || $brgkt === '' || $pulang === '') {
            $error = 'Lengkapi semua data dulu.';
        } elseif ($pulang < $brgkt) {
            $error = 'Tanggal pulang tidak boleh sebelum tanggal berangkat.';
        } else {
            $pdo->prepare("INSERT INTO perjalanan (user_id, destinasi, tgl_berangkat, tgl_pulang, jumlah_orang, catatan)
                           VALUES (?,?,?,?,?,?)")
                ->execute([$uid, $dest, $brgkt, $pulang, $jml, $cat]);
            header('Location: perjalanan.php'); exit;
        }
    }

    if ($aksi === 'hapus') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare("DELETE FROM booking WHERE perjalanan_id = ? AND user_id = ?")->execute([$id, $uid]);
        $pdo->prepare("DELETE FROM perjalanan WHERE id = ? AND user_id = ?")->execute([$id, $uid]);
        header('Location: perjalanan.php'); exit;
    }
}

$st = $pdo->prepare("SELECT p.*,
        (SELECT COUNT(*) FROM booking b WHERE b.perjalanan_id = p.id) AS jml_booking
        FROM perjalanan p WHERE p.user_id = ? ORDER BY p.tgl_berangkat");
$st->execute([$uid]);
$trips = $st->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perjalanan Saya - Beyond Borders</title>
    <link rel="stylesheet" href="perjalanan.css">
</head>
<body>
<div class="wrap">
    <div class="top">
        <a href="galeri.php">← Galeri</a>
        <a href="dashboard.php">Dashboard</a>
    </div>

    <h1>🧳 Perjalanan Saya</h1>

    <?php if ($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="post" class="box">
        <input type="hidden" name="aksi" value="tambah">
        <h2>Rencanakan perjalanan baru</h2>

        <label>Destinasi</label>
        <select name="destinasi" required>
            <?php foreach ($daftarDestinasi as $d): ?>
                <option><?= htmlspecialchars($d) ?></option>
            <?php endforeach; ?>
        </select>

        <div class="row">
            <div><label>Tanggal berangkat</label><input type="date" name="tgl_berangkat" required></div>
            <div><label>Tanggal pulang</label><input type="date" name="tgl_pulang" required></div>
            <div><label>Jumlah orang</label><input type="number" name="jumlah_orang" value="1" min="1" required></div>
        </div>

        <label>Catatan (opsional)</label>
        <textarea name="catatan" rows="2" placeholder="Contoh: bawa jaket tebal, cek visa"></textarea>

        <button type="submit" class="btn">Simpan Rencana</button>
    </form>

    <h2>Daftar rencana</h2>
    <?php if (!$trips): ?>
        <p class="kosong">Belum ada rencana perjalanan.</p>
    <?php endif; ?>

    <?php foreach ($trips as $t): ?>
        <div class="trip">
            <div>
                <h3><?= htmlspecialchars($t['destinasi']) ?></h3>
                <p>📅 <?= date('d M Y', strtotime($t['tgl_berangkat'])) ?> – <?= date('d M Y', strtotime($t['tgl_pulang'])) ?>
                   · 👥 <?= (int)$t['jumlah_orang'] ?> orang
                   · 🧾 <?= (int)$t['jml_booking'] ?> booking</p>
                <?php if ($t['catatan']): ?><p class="cat">📝 <?= htmlspecialchars($t['catatan']) ?></p><?php endif; ?>
            </div>
            <div class="aksi">
                <a class="btn" href="booking.php?id=<?= (int)$t['id'] ?>">Booking</a>
                <form method="post" onsubmit="return confirm('Hapus perjalanan ini beserta bookingnya?')">
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                    <button class="btn btn-merah">Hapus</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>