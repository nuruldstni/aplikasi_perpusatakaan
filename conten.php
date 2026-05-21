<?php
if (isset($_GET['conten'])) {
    if ($_GET['conten']=='home') {
        include 'conten/home.php';

//Penerbit
    }elseif($_GET['conten']=='penerbit'){
        include 'conten/penerbit/penerbit.php';
    }elseif($_GET['conten']=='tambah_penerbit'){
        include 'conten/penerbit/tambah_penerbit.php';
    }elseif($_GET['conten']=='edit_penerbit'){
        include 'conten/penerbit/edit_penerbit.php';

//Anggota
    }elseif($_GET['conten']=='anggota'){
        include 'conten/anggota/anggota.php';
    }elseif($_GET['conten']=='tambah_anggota'){
        include 'conten/anggota/tambah_anggota.php';
    }elseif($_GET['conten']=='edit_anggota'){
        include 'conten/anggota/edit_anggota.php';

//Buku
    }elseif($_GET['conten']=='buku'){
        include 'conten/buku/buku.php';
    }elseif($_GET['conten']=='tambah_buku'){
        include 'conten/buku/tambah_buku.php';
    }elseif($_GET['conten']=='edit_buku'){
        include 'conten/buku/edit_buku.php';

//Pinjaman
    }elseif($_GET['conten']=='pinjaman'){
        include 'conten/pinjaman/pinjaman.php';
    }elseif($_GET['conten']=='tambah_pinjaman'){
        include 'conten/pinjaman/tambah_pinjaman.php';

//Pengembaian
    }elseif($_GET['conten']=='pengembalian'){
        include 'conten/pengembalian/pengembalian.php';
    }elseif($_GET['conten']=='tambah_pengembalian'){
        include 'conten/pengembalian/tambah_pengembalian.php';

//Laporan
    }elseif($_GET['conten']=='laporan'){
        include 'conten/laporan/laporan.php';
    }elseif($_GET['conten']=='hasil_laporan'){
        include 'conten/laporan/hasil_laporan.php';
    }
}
?>