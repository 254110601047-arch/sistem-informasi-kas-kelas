<?php
require_once 'config.php';
$db = new Database();

$tanggalAwal = $_GET['tanggal_awal'] ?? '';
$tanggalAkhir = $_GET['tanggal_akhir'] ?? '';

if ($tanggalAwal != '' && $tanggalAkhir != '') {
    $transaksi = $db->sql(
        "SELECT * FROM transaksi
         WHERE tanggal >= '$tanggalAwal'
         AND tanggal <= '$tanggalAkhir'
         ORDER BY tanggal DESC"
    );
} else {
    $transaksi = $db->show("transaksi");
}

$totalMasuk = 0;

$totalKeluar = 0;

foreach ($transaksi as $t) {
    $jenis = strtolower(trim($t['jenis']));
    $nominal = (int)$t['nominal'];

    if ($jenis == 'masuk') {
        $totalMasuk += $nominal;
    } elseif ($jenis == 'keluar') {
        $totalKeluar += $nominal;
    }
}

$saldo = $totalMasuk - $totalKeluar;

function amanLaporan($data) {
    return htmlspecialchars((string)$data, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kas Kelas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f6f9;
        }
        .kotak {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #343a40;
            color: white;
        }
        .masuk { color: green; }
        .keluar { color: red; }
        button {
            padding: 10px 18px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<h2>Laporan Kas Kelas</h2>

<div class="kotak">
    <h3>Total Uang Masuk:
        Rp <?= number_format($totalMasuk,0,',','.') ?>
    </h3>

    <h3>Total Uang Keluar:
        Rp <?= number_format($totalKeluar,0,',','.') ?>
    </h3>

    <h3>Saldo Kas:
        Rp <?= number_format($saldo,0,',','.') ?>
    </h3>
</div>
<form method="GET">
    <label>Tanggal Awal:</label>
    <input type="date" name="tanggal_awal"
           value="<?= amanLaporan($tanggalAwal) ?>" required>

    <label>Tanggal Akhir:</label>
    <input type="date" name="tanggal_akhir"
           value="<?= amanLaporan($tanggalAkhir) ?>" required>

    <button type="submit">Filter</button>
    <a href="laporan.php">Reset</a>
</form>

<br>
<h3>Rincian Transaksi</h3>

<table>
    <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Jenis</th>
        <th>Nominal</th>
        <th>Keterangan</th>
    </tr>

    <?php if (count($transaksi) > 0): ?>
        <?php $no = 1; ?>
        <?php foreach ($transaksi as $t): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= amanLaporan($t['tanggal']) ?></td>
                <td><?= amanLaporan($t['jenis']) ?></td>
                <td>
                    Rp <?= number_format((int)$t['nominal'],0,',','.') ?>
                </td>
                <td><?= amanLaporan($t['keterangan']) ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="5">Belum ada transaksi.</td>
        </tr>
    <?php endif; ?>
</table>

<br>

<button onclick="window.print()">Cetak Laporan</button>
<a href="export_excel.php?tanggal_awal=<?= urlencode($tanggalAwal) ?>&tanggal_akhir=<?= urlencode($tanggalAkhir) ?>">
    <button type="button">Export ke Excel</button>
</a>
<br><br>
<a href="dashboard.php">Kembali ke Dashboard</a>

</body>
</html>