<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$uid = $_SESSION['user_id'];
$tid = (int)($_GET['id'] ?? 0);

// Pastikan perjalanan ini milik user yang login
$st = $pdo->prepare("SELECT * FROM perjalanan WHERE id = ? AND user_id = ?");
$st->execute([$tid, $uid]);
$trip = $st->fetch(PDO::FETCH_ASSOC);
if (!$trip) { header('Location: perjalanan.php'); exit; }

$jenisOk  = ['Hotel','Tiket','Tour','Transportasi'];
$statusOk = ['Pending','Dikonfirmasi','Dibatalkan'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah') {
        $jenis = $_POST['jenis'] ?? '';
        $nama  = trim($_POST['nama'] ?? '');
        $tgl   = $_POST['tanggal'] ?? '';
        $harga = max(0, (int)($_POST['harga'] ?? 0));

        if (!in_array($jenis, $jenisOk, true) || $nama === '' || $tgl === '') {
            $error = 'Lengkapi semua data booking.';
        } elseif ($tgl < $trip['tgl_berangkat'] || $tgl > $trip['tgl_pulang']) {
            $error = 'Tanggal booking harus di antara tanggal berangkat dan pulang.';
        } else {
            $pdo->prepare("INSERT INTO booking (perjalanan_id, user_id, jenis, nama, tanggal, harga)
                           VALUES (?,?,?,?,?,?)")
                ->execute([$tid, $uid, $jenis, $nama, $tgl, $harga]);
            header("Location: booking.php?id=$tid"); exit;
        }
    }

    if ($aksi === 'status') {
        $bid = (int)($_POST['bid'] ?? 0);
        $s   = $_POST['status'] ?? '';
        if (in_array($s, $statusOk, true)) {
            $pdo->prepare("UPDATE booking SET status = ? WHERE id = ? AND user_id = ?")->execute([$s, $bid, $uid]);
        }
        header("Location: booking.php?id=$tid"); exit;
    }

    if ($aksi === 'hapus') {
        $bid = (int)($_POST['bid'] ?? 0);
        $pdo->prepare("DELETE FROM booking WHERE id = ? AND user_id = ?")->execute([$bid, $uid]);
        header("Location: booking.php?id=$tid"); exit;
    }
}

$st = $pdo->prepare("SELECT * FROM booking WHERE perjalanan_id = ? AND user_id = ? ORDER BY tanggal");
$st->execute([$tid, $uid]);
$list = $st->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($list as $b) { if ($b['status'] !== 'Dibatalkan') $total += $b['harga']; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking - Beyond Borders</title>
    <link rel="stylesheet" href="perjalanan.css">
</head>
<body>
<div class="wrap">
    <div class="top">
        <a href="perjalanan.php">← Perjalanan Saya</a>
    </div>

    <h1>🏨 Booking: <?= htmlspecialchars($trip['destinasi']) ?></h1>
    <p class="cat">📅 <?= date('d M Y', strtotime($trip['tgl_berangkat'])) ?> – <?= date('d M Y', strtotime($trip['tgl_pulang'])) ?>
       · 👥 <?= (int)$trip['jumlah_orang'] ?> orang</p>

    <?php if ($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="post" class="box">
        <input type="hidden" name="aksi" value="tambah">
        <h2>Tambah booking</h2>

        <div class="row">
            <div>
                <label>Jenis</label>
                <select name="jenis">
                    <?php foreach ($jenisOk as $j): ?><option><?= $j ?></option><?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Tanggal</label>
                <input type="date" name="tanggal" required
                       min="<?= $trip['tgl_berangkat'] ?>" max="<?= $trip['tgl_pulang'] ?>">
            </div>
            <div>
                <label>Harga (Rp)</label>
                <input type="number" name="harga" min="0" value="0">
            </div>
        </div>

        <label>Nama tempat / layanan</label>
        <input type="text" name="nama" placeholder="Contoh: Hotel Ibis Paris, Tiket Eiffel" required>

        <button type="submit" class="btn">Simpan Booking</button>
    </form>

    <h2>Daftar booking</h2>
    <?php if (!$list): ?><p class="kosong">Belum ada booking.</p><?php endif; ?>

    <?php foreach ($list as $b): ?>
        <div class="trip">
            <div>
                <h3><?= htmlspecialchars($b['jenis']) ?>: <?= htmlspecialchars($b['nama']) ?></h3>
                <p>📅 <?= date('d M Y', strtotime($b['tanggal'])) ?> · 💰 Rp <?= number_format($b['harga'], 0, ',', '.') ?></p>
            </div>
            <div class="aksi">
                <form method="post">
                    <input type="hidden" name="aksi" value="status">
                    <input type="hidden" name="bid" value="<?= (int)$b['id'] ?>">
                    <select name="status" onchange="this.form.submit()">
                        <?php foreach ($statusOk as $s): ?>
                            <option <?= $b['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
                <form method="post" onsubmit="return confirm('Hapus booking ini?')">
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="bid" value="<?= (int)$b['id'] ?>">
                    <button class="btn btn-merah">Hapus</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="total">Total biaya (tanpa yang dibatalkan): <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></div>
</div>
</body>
</html>