<?php
include '../../koneksi/koneksi.php';
$id = $_GET['id'];
$hapus = mysqli_query($koneksi,"DELETE FROM tbl_penerbit WHERE id_penerbit='$id'");
if (!$hapus){
    echo 'SINTAK ERROR:'.mysqli_error($koneksi);
}else{
    echo "<script>alert('Data Berhasil Terhapus');window.location.href='../../media.php?conten=penerbit'</script>";
}
?>