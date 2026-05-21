<?php
include '../../koneksi/koneksi.php';
$id_penerbit = $_POST['id_penerbit'];
$nama = $_POST['nama_penerbit'];
$alamat = $_POST['alamat_penerbit'];
$kota = $_POST['kota_penerbit'];
$telp = $_POST['no_telp_penerbit'];

$simpan = mysqli_query($koneksi,"UPDATE tbl_penerbit SET nama_penerbit='$nama',alamat_penerbit='$alamat',kota_penerbit='$kota',no_telp_penerbit='$telp' WHERE id_penerbit='$id_penerbit'");
if (!$simpan){
    echo "SINTAK ERROR:".mysqli_error($koneksi);
}else{
    echo "<script>alert('Data Berhasil di Update');window.location.href='../../media.php?conten=penerbit'</script>";
}
?>