<?php
    require "session.php";
    require "koneksi.php";

    $sql = $koneksi->query( "SELECT a.*, b.nama AS nama_kategori FROM produk a JOIN kategori b ON a.kategori_id=b.id");
    $jumlahproduk = mysqli_num_rows($sql);

    $sqlkategori = $koneksi->query( "SELECT * FROM kategori"); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="fontawesome/css/fontawesome.min.css">
</head>

<style>
    form div {
        margin-bottom: 10px;
    }
</style>

<body>
    <?php require "navbar1.php"; ?>

    <div class="container mt-5">
         <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="fas fa-align-justify"></i> 
                        Produk
                    </li>
                </ol>
        </nav>

        <div class="mt-3 mb-5">
            <h2>List Produk</h2>

            <div class="table-responsive mt-4">
                <table class="table">
                    <thead>
                        <tr>
                                <th>No.</th>
                                <th>Nama</th>
                                <th>Harga</th>
                                <th>Kategori</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if($jumlahproduk==0){
                            ?>
                                <tr>
                                    <td colspan=6>Tidak Ada Data Produk</td>
                                </tr>
                            <?php
                                }
                                else{
                                    $jumlah = 1;
                                    while($data=mysqli_fetch_array($sql)){
                                    ?>
                                        <tr>
                                            <td><?php echo $jumlah; ?></td>
                                            <td><?php echo $data['Nama']; ?></td>
                                            <td><?php echo $data['Harga']; ?></td>
                                            <td><?php echo $data['nama_kategori']; ?></td>
                                            <td>
                                            <a href="produk-detail.php?Id=<?php echo $data['Id']; ?>"class="btn btn-info"><i class="fas fa-search"></i></a>
                                            </td>
                                        </tr>
                                    <?php
                                        $jumlah++;
                                    }
                                }
                            ?>
                        </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="fontawesome/js/all.min.js"></script>
</body>
</html>