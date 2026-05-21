<!DOCTYPE html>
<html>
<head>
    <title>Login Perpustakaan</title>
    <link rel="stylesheet" href="desain/login.css?v=1.1">
</head>
<body>
    <?php
    if(isset($_GET['notiv'])) {
        if($_GET['notiv']=='gagal') {
            $notiv='Maaf Username atau Password Anda Salah';
        }
    }else{
        $notiv='Selamat Datang';
    }
    ?>

    <div class="container">
        <img src="img/buku.png" align="right" width="50%" height="400px">
        <div class="container-login">
            <h1 class="judul">FORM LOGIN</h1><hr>
            <h3 class="bran">SMK INFORMATIKA CBI</h3>
            <div class="box-login">
                <form action="cek_login.php" method="POST">
                    <table width="100%">
                        <tr>
                            <td colspan="2" class="judul-form">PERPUSTAKAAN</td>
                        </tr>
                        <tr>
                            <td colspan="2" class="notiv">
                                <?php echo $notiv;?>
                            </td>
                        </tr>
                        <tr>
                            <td>Username</td>
                            <td>
                                <input type="text" name="user" class="input" placeholder="Input Username">
                            </td>
                        </tr>
                        <tr>
                            <td>Password</td>
                            <td>
                                <input type="password" name="pass" class="input" placeholder="Input Password">
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <button type="submit" class="tombol">Login</button>
                            </td>
                        </tr>
                    </table>
                </form>
            </div> 
        </div>
    </div> 
</body>
</html>