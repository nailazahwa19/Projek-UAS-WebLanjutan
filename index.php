<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bouquet By Nayla</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="fontawesome/css/all.min.css">
    <link rel="stylesheet" href="Css/Style.css">

</head>
<body>

    <?php require "navbar.php"; ?>

    <div class="container-fluid banner d-flex align-items-center">
        <div class="container text-center text-white">
            <h1>Selamat Datang Di Toko Bouquet By Nayla</h1>
        </div>
    </div>

    <style>
    .best-card {
        position: relative;
        overflow: hidden;
        border-radius: 15px;
        cursor: pointer;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .best-card img {
        width: 100%;
        height: 260px;
        object-fit: cover;
        filter: brightness(70%);
        transition: 0.3s ease;
    }

    .best-card:hover img {
        filter: brightness(50%);
        transform: scale(1.07);
    }

    .best-card-title {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 1.5rem;
        font-weight: 600;
        color: #fff;
        text-shadow: 0 2px 8px rgba(0,0,0,0.7);
        text-align: center;
        width: 100%;
    }

    .best-row {
        margin-top: 20px;
        margin-bottom: 40px;
    }
</style>

<div class="container text-center mt-5">
    <h2 class="mb-3" style="font-weight:700;">Best Seller</h2>

    <div class="row g-4 best-row justify-content-center">

        <div class="col-md-4">
            <div class="best-card">
                <img src="foto/FlowerBouquet.jpg" alt="">
                <div class="best-card-title">Flower Bouquet</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="best-card">
                <img src="foto/GraduationBouquet.jpg" alt="">
                <div class="best-card-title">Graduation Bouquet</div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="best-card">
                <img src="foto/MoneyBouquet.jpg" alt="">
                <div class="best-card-title">Money Bouquet</div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="kategori-wrapper shadow">

        <h3 class="text-center mb-4 kategori-title">Kategori Produk</h3>

        <div class="row g-3">

            <div class="col-md-4 col-6">
                    <div class="kategori-box text-center p-3">
                        <h5>Bouquet</h5>
                    </div>
                </a>
            </div>

            <div class="col-md-4 col-6">
                    <div class="kategori-box text-center p-3">
                        <h5>Frame Mahar</h5>
                    </div>
                </a>
            </div>

            <div class="col-md-4 col-6">
                    <div class="kategori-box text-center p-3">
                        <h5>Frame 2D</h5>
                    </div>
                </a>
            </div>

            <div class="col-md-4 col-6">
                    <div class="kategori-box text-center p-3">
                        <h5>Frame 3D</h5>
                    </div>
                </a>
            </div>

            <div class="col-md-4 col-6">
                    <div class="kategori-box text-center p-3">
                        <h5>Snack Tower</h5>
                    </div>
                </a>
            </div>

            <div class="col-md-4 col-6">
                    <div class="kategori-box text-center p-3">
                        <h5>Akrilik Custom</h5>
                    </div>
                </a>
            </div>

        </div>
    </div>
</div>

    <?php require "footer.php"; ?>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="fontawesome/js/all.min.js"></script>

</body>
</html>