<?php 
    session_start();
    require "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>

<style>
    .main{
        height: 100vh;
    }

    .login-box{
        width: 500px;
        height: 300px;
        box-sizing: border-box;
        border-radius: 20px;
    }
</style>

<body>
<div class="main d-flex flex-column justify-content-center align-items-center">
        <div class="login-box p-5 shadow">
            <form action="" method="post">
                <div>
                    <label for="Username">Username</label>
                    <input type="text" class="form-control" name="Username" id="Username">
                </div>
                <div>
                    <label for="Password">Password</label>
                    <input type="text" class="form-control" name="Password" id="Password">
                </div>
                <div>
                    <button class="btn btn-success form-control mt-4" type="Submit" name="loginbtn">Login</button>
                </div>
            </form>
        </div>

        <div class="mt-3">
            <?php
                if(isset($_POST['loginbtn'])){
                    $username = htmlspecialchars($_POST['Username']);
                    $password = htmlspecialchars($_POST['Password']);

                    $sql = $koneksi->query("SELECT * FROM users WHERE Username='$username'");
                    $countdata = mysqli_num_rows($sql);
                    $data = mysqli_fetch_array($sql);

                    if($countdata>0){
                        if (password_verify($password, $data['Password'])){
                            $_SESSION['Username'] = $data['Username'];
                            $_SESSION['Login'] = true;
                            header('location: index1.php');
                        }

                        else{
                            ?>
                            <div class="alert alert-warning" role="alert">
                                Password Salah
                            </div>
                            <?php
                        }
                    }

                    else{
                        ?>
                        <div class="alert alert-warning" role="alert">
                            Akun Tidak Tersedia
                        </div>
                        <?php
                    }
                }
            ?>
        </div>
    </div>
</body>
</html>