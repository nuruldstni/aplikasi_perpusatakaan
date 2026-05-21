<?php
include '../../koneksi/koneksi.php';
$id_anggota = $_POST['id_anggota'];
$nama = $_POST['nama_anggota'];
$telp = $_POST['no_telp_anggota'];
$alamat = $_POST['alamat_anggota'];
$email = $_POST['email_anggota'];

$simpan = mysqli_query($koneksi,"UPDATE tbl_anggota SET nama_anggota='$nama',no_telp_anggota='$telp',alamat_anggota='$alamat',email_anggota='$email' WHERE id_anggota='$id_anggota'");
if (!$simpan){
    echo "SINTAK ERROR:".mysqli_error($koneksi);
}else{
    echo "<script>alert('Data Berhasil di Update');window.location.href='../../media.php?conten=anggota'</script>";
}
?>