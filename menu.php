<!DOCTYPE html>
<html lang="en">
<head>
    <title>Menu Responsive</title>
</head>
<body>
    <div class="navigation">
        <div class="container-menu">
            <div class="box-navigation">
                <div class="logo">
                    <h1>PERPUS SMKI CBI</h1>
                </div>
                <div class="menu-navigation">
                    <ul>
                        <li><a href="media.php?conten=home"><img src="img/home.png" width="20px">Home</a></li>
                        <li><a href="media.php?conten=penerbit"><img src="img/penerbit.png" width="20px">Penerbit</a></li>
                        <li><a href="media.php?conten=anggota"><img src="img/anggota.png" width="20px">Anggota</a></li>
                        <li><a href="media.php?conten=buku"><img src="img/buku2.png" width="20px">Buku</a></li>
                        <li><a href="media.php?conten=pinjaman"><img src="img/pinjam1.png" width="20px">Pinjaman</a></li>
                        <li><a href="media.php?conten=pengembalian"><img src="img/kembali1.png" width="20px">Pengembalian</a></li>
                        <li><a href="media.php?conten=laporan"><img src="img/edit.png" width="20px">Laporan</a></li>
                        <li><a href="logout.php"><img src="img/logout.png" width="20px">Logout</a></li>
                    </ul>
                </div>
                <div class="menu-bar">
                    <img src="img/menu.png" align-items="center" width="30px" height="30px">
                </div>
            </div>
        </div>
    </div>

    <script>
        const el = document;
        console.log(el);

        const menuBar = document.querySelector(".menu-bar");
        const menuNav = document.querySelector(".menu-navigation");

        menuBar.addEventListener('click', function() {
            menuNav.classList.toggle("active");
        });
    </script>


</body>
</html>
