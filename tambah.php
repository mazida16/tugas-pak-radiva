<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-4">
    <div class="card card-custom">
        <div class="card-body">
            <h5>Tambah Data Mobil</h5>

            <form method="post">
                <input type="text" name="merk" class="form-control mb-3" placeholder="Merk Mobil" required>
                <input type="text" name="model" class="form-control mb-3" placeholder="Model Mobil" required>
                <input type="number" name="tahun" class="form-control mb-3" placeholder="Tahun" required>
                <input type="number" name="harga" class="form-control mb-3" placeholder="Harga" required>

                <button type="submit" name="simpan" class="btn btn-add">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>

            <?php
            if (isset($_POST['simpan'])) {
                mysqli_query($koneksi, "INSERT INTO mobil VALUES (
                    NULL,
                    '$_POST[merk]',
                    '$_POST[model]',
                    '$_POST[tahun]',
                    '$_POST[harga]'
                )");
                header("location:index.php");
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>
