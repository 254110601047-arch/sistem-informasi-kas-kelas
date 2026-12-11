<?php
require_once 'config.php';
$db = new Database();

$pesan = "";
$cari = trim($_GET['cari'] ?? '');
// FUNGSI MENGAMANKAN TEKS
function aman($data) {
    return htmlspecialchars((string)$data, ENT_QUOTES, 'UTF-8');
}

// PROSES TAMBAH TRANSAKSI
if (isset($_POST['tambah'])) {

    $mahasiswa_id = $_POST['mahasiswa_id'] !== ''
        ? $_POST['mahasiswa_id']
        : null;

    $hasil = $db->insert("transaksi", [
        'mahasiswa_id' => $mahasiswa_id,
        'jenis' => $_POST['jenis'],
        'nominal' => (int) $_POST['nominal'],
        'tanggal' => $_POST['tanggal'],
        'keterangan' => trim($_POST['keterangan'])
    ]);

    $pesan = $hasil
        ? "Transaksi berhasil ditambahkan!"
        : "Gagal menambahkan transaksi.";
}

// PROSES EDIT TRANSAKSI
if (isset($_POST['edit'])) {

    $mahasiswa_id = $_POST['mahasiswa_id'] !== ''
        ? $_POST['mahasiswa_id']
        : 'NULL';

    $hasil = $db->save("transaksi", [
        'mahasiswa_id' => $mahasiswa_id,
        'jenis' => $_POST['jenis'],
        'nominal' => (int) $_POST['nominal'],
        'tanggal' => $_POST['tanggal'],
        'keterangan' => trim($_POST['keterangan'])
    ], [
        'id' => (int) $_POST['id']
    ]);

    $pesan = $hasil
        ? "Transaksi berhasil diperbarui!"
        : "Gagal memperbarui transaksi.";
}

// PROSES HAPUS TRANSAKSI
if (isset($_POST['hapus'])) {

    $hasil = $db->del("transaksi", [
        'id' => (int) $_POST['id']
    ]);

    $pesan = $hasil
        ? "Transaksi berhasil dihapus!"
        : "Gagal menghapus transaksi.";
}

// AMBIL DATA
$mahasiswa = $db->show("mahasiswa");
$transaksi = $db->show("transaksi");

// PROSES PENCARIAN
if ($cari != '') {
    $transaksi = array_filter($transaksi, function($t) use ($cari) {
        return stripos($t['jenis'], $cari) !== false
            || stripos($t['keterangan'], $cari) !== false;
    });

    $transaksi = array_values($transaksi);
}

// DATA UNTUK FORM EDIT
$dataEdit = null;

if (isset($_GET['edit_id'])) {
    foreach ($transaksi as $t) {
        if ($t['id'] == $_GET['edit_id']) {
            $dataEdit = $t;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Transaksi Kas Kelas</title>

    <link rel="stylesheet" href="assets/css/adminlte.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">

</head>

<body>

<div class="container-fluid p-4">

    <h2>Transaksi Kas Kelas</h2>
    <p>Pencatatan uang masuk dan uang keluar kelas</p>

    <?php if ($pesan != ""): ?>
        <div class="alert alert-info">
            <?= aman($pesan) ?>
        </div>
    <?php endif; ?>

    <!-- FORM TRANSAKSI -->
    <div class="card card-primary">
       <div class="card-header">
    <h3 class="card-title">
        <?= $dataEdit ? "Edit Transaksi" : "Tambah Transaksi" ?>
    </h3>
</div>

        <form method="POST">

            <?php if ($dataEdit): ?>
                <input type="hidden" name="id"
                value="<?= aman($dataEdit['id']) ?>">
            <?php endif; ?>

            <div class="card-body">

                <div class="form-group">
                    <label>Jenis Transaksi</label>
                    <select name="jenis" class="form-control" required>
                        <option value="">-- Pilih Jenis --</option>

                        <option value="Masuk"
                        <?= ($dataEdit && $dataEdit['jenis'] == 'Masuk') ? 'selected' : '' ?>>
                            Uang Masuk
                        </option>

                        <option value="Keluar"
                        <?= ($dataEdit && $dataEdit['jenis'] == 'Keluar') ? 'selected' : '' ?>>
                            Uang Keluar
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Mahasiswa (Opsional)</label>

                    <select name="mahasiswa_id" class="form-control">
                        <option value="">-- Tidak terkait mahasiswa --</option>

                        <?php foreach ($mahasiswa as $m): ?>
                            <option value="<?= aman($m['id']) ?>"
                            <?= ($dataEdit && $dataEdit['mahasiswa_id'] == $m['id']) ? 'selected' : '' ?>>
                                <?= aman($m['nama']) ?> - <?= aman($m['nim']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Nominal (Rp)</label>
                    <input type="number" name="nominal"
                    class="form-control" min="1" required
                    value="<?= aman($dataEdit['nominal'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal"
                    class="form-control" required
                    value="<?= aman($dataEdit['tanggal'] ?? date('Y-m-d')) ?>">
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan"
                    class="form-control" required><?= aman($dataEdit['keterangan'] ?? '') ?></textarea>
                </div>

            </div>

            <div class="card-footer">

                <?php if ($dataEdit): ?>

                    <button type="submit" name="edit"
                    class="btn btn-warning">
                        Simpan Perubahan
                    </button>

                    <a href="transaksi.php"
                    class="btn btn-secondary">Batal</a>

                <?php else: ?>

                    <button type="submit" name="tambah"
                    class="btn btn-primary">
                        Tambah Transaksi
                    </button>

                <?php endif; ?>

            </div>
        </form>
    </div>

    <!-- TABEL TRANSAKSI -->
    <div class="card">

        <div class="card-header">
            <h3 class="card-title">Riwayat Transaksi</h3>
        </div>

        <div class="card-body table-responsive">
<form method="GET" class="mb-3">
    <div class="input-group">

        <input type="text"
        name="cari"
        class="form-control"
        placeholder="Cari Masuk, Keluar, atau keterangan..."
        value="<?= aman($cari) ?>">

        <button type="submit" class="btn btn-primary">
            Cari
        </button>

        <a href="transaksi.php" class="btn btn-secondary">
            Reset
        </a>

    </div>
</form>
            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Mahasiswa</th>
                        <th>Nominal</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($transaksi) > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($transaksi as $t): ?>

                        <?php
                        $namaMahasiswa = "-";

                        foreach ($mahasiswa as $m) {
                           if (($m['id'] ?? null) == ($t['mahasiswa_id'] ?? null)) {
                                $namaMahasiswa = $m['nama'];
                                break;
                            }
                        }
                        ?>

                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= aman($t['tanggal']) ?></td>

                            <td>
                                <?php if ($t['jenis'] == 'Masuk'): ?>
                                    <span class="badge badge-success">
                                        Uang Masuk
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-danger">
                                        Uang Keluar
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td><?= aman($namaMahasiswa) ?></td>

                            <td>Rp <?= number_format($t['nominal'], 0, ',', '.') ?></td>

                            <td><?= aman($t['keterangan']) ?></td>

                            <td>
                                <a href="transaksi.php?edit_id=<?= aman($t['id']) ?>"
                                class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">

                                    <input type="hidden" name="id"
                                    value="<?= aman($t['id']) ?>">

                                    <button type="submit" name="hapus"
                                    class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>

                                </form>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada transaksi.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>
    </div>

    <a href="dashboard.php" class="btn btn-secondary">
        Kembali ke Dashboard
    </a>

</div>

</body>
</html> 