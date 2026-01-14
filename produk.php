    <?php
    require "koneksi.php";

    $sqlproduk= $koneksi->query("SELECT * FROM produk");
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/Style.css">
</head>
<body>
    <?php require "navbar.php"; ?>

    <div class="container-fluid banner-produk">
        <div class="container"></div>
    </div>

<div class="col-lg-9">
    <h3 class="produk-title">Daftar Produk</h3>
    <div class="produk-grid">
        <?php while($produk = mysqli_fetch_array($sqlproduk)){ ?>

        <div class="card-produk">
            <img src="foto/<?php echo $produk['Foto']; ?>">
            <h4 class="card-title"><?php echo $produk['Nama']; ?></h4>
            <p class="price">Rp <?php echo $produk['Harga']; ?></p>
        </div>
        <?php } ?>
 
    </div>

    <?php require "footer.php"; ?>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="fontawesome/js/all.min.js"></script>
</body>
</html>