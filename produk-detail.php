<?php
    require "session.php";
    require "koneksi.php";

    $id = $_GET['Id'];

    $sql= $koneksi->query("SELECT a.*, b.nama AS nama_kategori FROM produk a JOIN kategori b ON a.Kategori_id=b.id WHERE a.id='$id'");
    $data = mysqli_fetch_array($sql);

    $sqlkategori= $koneksi->query("SELECT * FROM kategori WHERE id!='$data[Kategori_id]'");

    function generateRandomString($length = 10) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>

<style>
        form div{
            margin-bottom: 10px;
        }
    </style>

<body>
    <?php require "navbar1.php" ?>

    <div class="container mt-5">
        <h2>Detail Produk</h2>

        <div class="col-12 col-md-6 mb-5">
            <form action="" method="post" enctype="multipart/form-data">
                <div>
                    <label for="Nama">Nama</label>
                    <input type="text" Name="Nama" id="Nama" value="<?php echo $data['Nama']; ?>" class="form-control" autocomplete="off" required>
                </div>
                <div>
                    <label for="Kategori">Kategori</label>
                    <select Name="Kategori" id="Kategori" class="form-control" autocomplete="off" required>
                        <option value="<?php echo $data ['Kategori_id'];?>"><?php echo $data['nama_kategori']; ?></option>
                    <?php
                        while($datakategori=mysqli_fetch_array($sqlkategori)){
                    ?>
                        <option value="<?php echo $datakategori['Id']; ?>"><?php echo $datakategori['Nama']; ?></option>
                    <?php
                        }
                    ?>
                    </select>
                </div>
                <div>
                    <label for="Harga">Harga</label>
                    <input type="number" class="form-control" value="<?php echo $data['Harga']; ?>" name="Harga" required>
                </div>
                <div>
                    <label for="currentfoto">Foto Produk</label>
                    <img src="Foto/<?php echo $data['Foto'] ?>" alt="" width="200px">
                </div>
                <div>
                    <label for="Foto">Foto</label>
                    <input type="file" name="Foto" id="Foto" class="form-control">
                </div>
                <div class="mt-4 d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary" name="Edit">Edit</button>
                </div>
            </form>

            <?php 
                if(isset($data['Edit'])){
                    $Nama = htmlspecialchars($_POST['Nama']);
                    $Kategori = htmlspecialchars($_POST['Kategori']);
                    $Harga = htmlspecialchars($_POST['Harga']);

                    $target_dir = "Foto/";
                    $nama_file = basename($_FILES["Foto"]["Name"]);
                    $terget_file = $target_dir . $nama_file;
                    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
                    $image_size = $_FILES["Foto"]["Size"];
                    $random_name = generateRandomString(20);
                    $new_name = $random_name . "." . $imageFileType;

                    if($Nama=='' || $Kategori=='' || $Harga==''){
                ?>
                    <div class="alert alert-warning mt-3" role="alert">
                        Nama, Kategori dan Harga wajib diisi
                    </div>
                <?php
                    }
                    else{
                        $sqlupdate= $koneksi->query("UPDATE produk SET Kategori_id='$kategori', Nama='$nama', Harga='$harga' WHERE id=$id");

                        if($nama_file!=''){
                            if($image_size > 500000){
                        ?>
                            <div class="alert alert-warning mt-3" role="alert">
                                 File tidak boleh lebih dari 500 kb
                            </div>
                        <?php
                            }
                            else{
                                if($imageFileType != 'jpg' && $imageFileType != 'png' && $imageFileType != 'gof'){
                        ?>
                            <div class="alert alert-warning mt-3" role="alert">
                                File wajib bertipe jpg atau png atau gif
                            </div>
                        <?php
                                }
                                else{
                                    move_uploaded_file($_FILES["Foto"]["tmp_name"], $target_dir . $new_name);

                                    $sqlupdate= $koneksi->query("UPDATE produk SET Foto='$new_name' WHERE id='$id'");

                                    if($sqlupdate){
                        ?>
                                <div class="alert alert-warning mt-3" role="alert">
                                    Foto bethasil disimpan
                                </div>

                                <meta http-equiv="refresh" content="2; url=produk1.php"/>
                        <?php
                                    }
                                    else{
                                        echo mysqli_error($koneksi);
                                    }
                                }
                            }
                        }
                    }
                }
            ?>
        </div>
    </div>

    
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>