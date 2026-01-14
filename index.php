<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Penjualan Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="header">
        <h1>🚗 Auto Car Dealer</h1>
        <p>Manajemen Penjualan Mobil - CRUD PHP & MySQL</p>
    </div>

    <!-- CARD -->
    <div class="card card-custom">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">
                <h5>Daftar Mobil</h5>
                <a href="tambah.php" class="btn btn-add">+ Tambah Mobil</a>
            </div>

            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Merk</th>
                        <th>Model</th>
                        <th>Tahun</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                $data = mysqli_query($koneksi, "SELECT * FROM mobil");
                while ($d = mysqli_fetch_array($data)) {
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $d['merk'] ?></td>
                        <td><?= $d['model'] ?></td>
                        <td><?= $d['tahun'] ?></td>
                        <td>Rp <?= number_format($d['harga']) ?></td>
                        <td><span class="badge-stok">Ready</span></td>
                        <td>
                            <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-edit btn-sm">Edit</a>
                            <a href="hapus.php?id=<?= $d['id'] ?>" 
                               class="btn btn-delete btn-sm"
                               onclick="return confirm('Yakin hapus data?')">
                               Hapus
                            </a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>

        </div>
    </div>
</div>

</body>
</html>
