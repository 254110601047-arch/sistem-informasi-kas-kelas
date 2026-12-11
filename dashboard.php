<?php
require_once 'config.php';
$db = new Database();

// Mengambil data dari database
$mahasiswa = $db->show("mahasiswa");
$transaksi = $db->show("transaksi");

// Menghitung total kas
$totalMasuk = 0;
$totalKeluar = 0;

foreach ($transaksi as $t) {

    $jenis = strtolower(trim($t['jenis']));
    $nominal = (int) $t['nominal'];

    if ($jenis == 'masuk') {
        $totalMasuk += $nominal;
    }

    if ($jenis == 'keluar') {
        $totalKeluar += $nominal;
    }
}

$saldo = $totalMasuk - $totalKeluar;
function aman($data) {
    return htmlspecialchars((string)$data, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Kas Kelas</title>

    <link rel="stylesheet"
    href="assets/css/adminlte.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
</head>

<body>

<div class="container-fluid p-4">

    <h2>Sistem Informasi Kas Kelas</h2>
    <p>Dashboard Pengelolaan Kas Kelas</p>

    <div class="row">

        <div class="col-md-3">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3><?= count($mahasiswa) ?></h3>
                    <p>Jumlah Mahasiswa</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>Rp <?= number_format($totalMasuk,0,',','.') ?></h3>
                    <p>Total Uang Masuk</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
           <div class="small-box bg-danger" style="background: #dc3545 !important; color: white !important;">
                <div class="inner">
                    <h3>Rp <?= number_format($totalKeluar,0,',','.') ?></h3>
                    <p>Total Uang Keluar</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>Rp <?= number_format($saldo,0,',','.') ?></h3>
                    <p>Saldo Kas</p>
                </div>
            </div>
        </div>

    </div>

    <hr>

    <h4>Menu Pengelolaan</h4>

    <a href="mahasiswa.php" class="btn btn-primary">
        Data Mahasiswa
    </a>

    <a href="transaksi.php" class="btn btn-success">
        Transaksi Kas
    </a>
    <a href="laporan.php" class="btn btn-warning">
    Laporan Kas
</a>

    <hr>

    <h4>Transaksi Terbaru</h4>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Nominal</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $terbaru = array_reverse($transaksi);
                $terbaru = array_slice($terbaru, 0, 5);
                ?>

                <?php if (count($terbaru) > 0): ?>
                    <?php $no = 1; ?>

                    <?php foreach ($terbaru as $t): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= aman($t['tanggal']) ?></td>
                            <td><?= aman($t['jenis']) ?></td>
                            <td>
                                Rp <?= number_format(
                                    $t['nominal'], 0, ',', '.'
                                ) ?>
                            </td>
                            <td><?= aman($t['keterangan']) ?></td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada transaksi.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>