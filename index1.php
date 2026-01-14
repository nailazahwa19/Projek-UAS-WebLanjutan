<?php
    require "session.php";
    require "koneksi.php";

    $sqlkategori = $koneksi->query("SELECT * FROM kategori");
    $jumlahkategori = mysqli_num_rows($sqlkategori);

    $sqlproduk = $koneksi->query("SELECT * FROM produk");
    $jumlahproduk = mysqli_num_rows($sqlproduk);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="fontawesome/css/fontawesome.min.css">
</head>

<style>
    .dasboard-card {
        background: #F0A3BA;
        border-radius: 15px;
        transition: 0.25s ease;
    }

    .dasboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
</style>

<body>
    <?php require "navbar1.php"; ?>
    <div class="container mt-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">
                <i class="fa-solid fa-house"></i> Home
                </li>
            </ol>
        </nav>
        <h2>Hallo Admin</h2>

        <body>

        <div class="row g-4 mt-3">

            <div class="col-md-6">
                <div class="card shadow-sm border-0 p-3 dasboard-card">
                    <div class="row align-items-center">
                        <div class="col-4 text-center">
                            <i class="fas fa-list fa-4x text-primary"></i>
                        </div>
                        <div class="col-8">
                            <h4 class="fw-bold">Produk</h4>
                            <p class="text-muted">
                                <span class="fw-bold"></= #jumlahProduk /></span> Produk
                            </p>
                            <a href="produk1.php" class="text-decoration-none fw-semibold">Lihat Detail></a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="fontawesome/js/all.min.js"></script>
</body>
</html>