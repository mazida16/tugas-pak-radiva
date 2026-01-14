<?php
include 'koneksi.php';
$id = $_GET['id'];
$d = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM mobil WHERE id='$id'"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-4">
    <div class="card card-custom">
        <div class="card-body">
            <h5>Edit Data Mobil</h5>

            <form method="post">
                <input type="text" name="merk" value="<?= $d['merk'] ?>" class="form-control mb-3">
                <input type="text" name="model" value="<?= $d['model'] ?>" class="form-control mb-3">
                <input type="number" name="tahun" value="<?= $d['tahun'] ?>" class="form-control mb-3">
                <input type="number" name="harga" value="<?= $d['harga'] ?>" class="form-control mb-3">

                <button type="submit" name="update" class="btn btn-add">Update</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>

            <?php
            if (isset($_POST['update'])) {
                mysqli_query($koneksi, "UPDATE mobil SET
                    merk='$_POST[merk]',
                    model='$_POST[model]',
                    tahun='$_POST[tahun]',
                    harga='$_POST[harga]'
                    WHERE id='$id'");
                header("location:index.php");
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>
