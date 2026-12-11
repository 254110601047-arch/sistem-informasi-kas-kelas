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

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=laporan_kas.xls");

echo "\xEF\xBB\xBF";

echo "<table border='1'>";
echo "<tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Jenis</th>
        <th>Nominal</th>
        <th>Keterangan</th>
      </tr>";

$no = 1;

foreach ($transaksi as $t) {
    echo "<tr>";
    echo "<td>" . $no++ . "</td>";
    echo "<td>" . htmlspecialchars($t['tanggal']) . "</td>";
    echo "<td>" . htmlspecialchars($t['jenis']) . "</td>";
    echo "<td>" . (int)$t['nominal'] . "</td>";
    echo "<td>" . htmlspecialchars($t['keterangan']) . "</td>";
    echo "</tr>";
}

echo "</table>";
?>