<?php
require_once 'config.php';
$db = new Database();

$pesan = "";

// PROSES TAMBAH DATA
if (isset($_POST['tambah'])) {

    $hasil = $db->insert("mahasiswa", [
        'nim' => trim($_POST['nim']),
        'nama' => trim($_POST['nama']),
        'kelas' => trim($_POST['kelas'])
    ]);

    $pesan = $hasil ? "Data berhasil ditambahkan!" : "Gagal menambahkan data. Periksa NIM, mungkin sudah digunakan.";
}

// PROSES EDIT DATA
if (isset($_POST['edit'])) {

    $hasil = $db->save("mahasiswa", [
        'nim' => trim($_POST['nim']),
        'nama' => trim($_POST['nama']),
        'kelas' => trim($_POST['kelas'])
    ], [
        'id_mhs' => $_POST['id']
    ]);

    $pesan = $hasil ? "Data berhasil diperbarui!" : "Gagal memperbarui data.";
}

// PROSES HAPUS DATA
if (isset($_POST['hapus'])) {

    $hasil = $db->del("mahasiswa", [
        'id_mhs' => $_POST['id']
    ]);

    $pesan = $hasil ? "Data berhasil dihapus!" : "Data gagal dihapus.";
}

// MENGAMBIL DATA MAHASISWA
$dataMahasiswa = $db->show("mahasiswa");

// MENCARI DATA YANG AKAN DIEDIT
$dataEdit = null;

if (isset($_GET['edit_id'])) {
    foreach ($dataMahasiswa as $m) {
        if ($m['id_mhs'] == $_GET['edit_id']) {
            $dataEdit = $m;
            break;
        }
    }
}

function aman($data) {
    return htmlspecialchars((string)$data, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa - Kas Kelas</title>

    <link rel="stylesheet"
    href="assets/css/adminlte.min.css">
</head>

<body>

<div class="container-fluid p-4">

    <h2>Data Mahasiswa</h2>
    <p>Pengelolaan data mahasiswa kelas</p>

    <?php if ($pesan != ""): ?>
        <div class="alert alert-info">
            <?= aman($pesan) ?>
        </div>
    <?php endif; ?>

    <!-- FORM TAMBAH / EDIT -->
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">
                <?= $dataEdit ? "Edit Mahasiswa" : "Tambah Mahasiswa" ?>
            </h3>
        </div>

        <form method="POST">

            <?php if ($dataEdit): ?>
                <input type="hidden" name="id"
                value="<?= aman($dataEdit['id_mhs']) ?>">
            <?php endif; ?>

            <div class="card-body">

                <div class="form-group">
                    <label>NIM</label>
                    <input type="text" name="nim"
                    class="form-control" required
                    value="<?= aman($dataEdit['nim'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Nama Mahasiswa</label>
                    <input type="text" name="nama"
                    class="form-control" required
                    value="<?= aman($dataEdit['nama'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas"
                    class="form-control" required
                    value="<?= aman($dataEdit['kelas'] ?? '') ?>">
                </div>

            </div>

            <div class="card-footer">

                <?php if ($dataEdit): ?>

                    <button type="submit" name="edit"
                    class="btn btn-warning">
                        Simpan Perubahan
                    </button>

                    <a href="mahasiswa.php"
                    class="btn btn-secondary">
                        Batal
                    </a>

                <?php else: ?>

                    <button type="submit" name="tambah"
                    class="btn btn-primary">
                        Tambah Mahasiswa
                    </button>

                <?php endif; ?>

            </div>
        </form>
    </div>

    <!-- TABEL DATA MAHASISWA -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Mahasiswa</h3>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($dataMahasiswa) > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($dataMahasiswa as $m): ?>

                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= aman($m['nim']) ?></td>
                                <td><?= aman($m['nama']) ?></td>
                                <td><?= aman($m['kelas']) ?></td>

                                <td>
                                    <a href="mahasiswa.php?edit_id=<?= aman($m['id_mhs']) ?>"
                                    class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form method="POST"
                                    style="display:inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                        <input type="hidden"
                                        name="id"
                                        value="<?= aman($m['id_mhs']) ?>">

                                        <button type="submit"
                                        name="hapus"
                                        class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada data mahasiswa.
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