<?php
require 'config.php';

// Proses Tambah Data Tidur
if (isset($_POST['simpan'])) {
    $tanggal = $_POST['tanggal'];
    $jam_tidur = $_POST['jam_tidur'];
    $jam_bangun = $_POST['jam_bangun'];
    $kualitas = $_POST['kualitas'];
    $catatan = $_POST['catatan'];

    // Hitung durasi tidur otomatis (mendukung tidur lewat tengah malam)
    $start = strtotime($jam_tidur);
    $end = strtotime($jam_bangun);
    if ($end <= $start) {
        $end += 86400; // Tambah 24 jam
    }
    $durasi = round(($end - $start) / 3600, 2);

    $stmt = $conn->prepare("INSERT INTO sleep_logs (tanggal, jam_tidur, jam_bangun, durasi_jam, kualitas, catatan) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdss", $tanggal, $jam_tidur, $jam_bangun, $durasi, $kualitas, $catatan);
    $stmt->execute();
    header("Location: index.php");
    exit;
}

// Proses Hapus Data
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $conn->query("DELETE FROM sleep_logs WHERE id = $id");
    header("Location: index.php");
    exit;
}

// Ambil semua data & hitung rata-rata durasi tidur
$result = $conn->query("SELECT * FROM sleep_logs ORDER BY tanggal DESC, id DESC");
$avg_query = $conn->query("SELECT AVG(durasi_jam) as rata_rata, COUNT(*) as total FROM sleep_logs");
$stats = $avg_query->fetch_assoc();
$rata_rata = $stats['rata_rata'] ? round($stats['rata_rata'], 1) : 0;
$total_catatan = $stats['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SleepLog - Pelacak Pola Tidur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #0f172a; color: #f8fafc; font-family: system-ui, sans-serif; }
        .card { background-color: #1e293b; border: 1px solid #334155; color: #f8fafc; }
        .table { color: #f8fafc; }
        .table-dark { --bs-table-bg: #1e293b; --bs-table-border-color: #334155; }
    </style>
</head>
<body class="py-4">
<div class="container">
    <div class="text-center mb-4">
        <h1 class="fw-bold text-info">🌙 SleepLog</h1>
        <p class="text-secondary">Aplikasi Pelacak Pola Tidur Berbasis Docker (PHP + MySQL)</p>
    </div>

    <!-- Ringkasan Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card p-3 text-center">
                <h6 class="text-secondary">Rata-rata Durasi Tidur</h6>
                <h2 class="fw-bold text-info"><?= $rata_rata ?> Jam</h2>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3 text-center">
                <h6 class="text-secondary">Total Catatan Tidur</h6>
                <h2 class="fw-bold text-success"><?= $total_catatan ?> Hari</h2>
            </div>
        </div>
    </div>

    <!-- Form Input Data Tidur -->
    <div class="card p-4 mb-4">
        <h5 class="mb-3">Tambah Catatan Tidur</h5>
        <form method="POST" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required value="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Jam Tidur</label>
                <input type="time" name="jam_tidur" class="form-control" required value="22:30">
            </div>
            <div class="col-md-2">
                <label class="form-label">Jam Bangun</label>
                <input type="time" name="jam_bangun" class="form-control" required value="06:00">
            </div>
            <div class="col-md-2">
                <label class="form-label">Kualitas</label>
                <select name="kualitas" class="form-select">
                    <option value="Sangat Baik">Sangat Baik</option>
                    <option value="Baik" selected>Baik</option>
                    <option value="Cukup">Cukup</option>
                    <option value="Buruk">Buruk</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Catatan Singkat</label>
                <input type="text" name="catatan" class="form-control" placeholder="Contoh: Nyenyak">
            </div>
            <div class="col-12">
                <button type="submit" name="simpan" class="btn btn-info fw-semibold px-4">Simpan Catatan</button>
            </div>
        </form>
    </div>

    <!-- Tabel Riwayat Tidur -->
    <div class="card p-4">
        <h5 class="mb-3">Riwayat Pola Tidur</h5>
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jam Tidur</th>
                        <th>Jam Bangun</th>
                        <th>Durasi</th>
                        <th>Kualitas</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['tanggal']) ?></td>
                        <td><?= substr($row['jam_tidur'], 0, 5) ?></td>
                        <td><?= substr($row['jam_bangun'], 0, 5) ?></td>
                        <td><span class="badge bg-info text-dark"><?= $row['durasi_jam'] ?> jam</span></td>
                        <td><?= htmlspecialchars($row['kualitas']) ?></td>
                        <td><?= htmlspecialchars($row['catatan']) ?></td>
                        <td>
                            <a href="?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus catatan ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>