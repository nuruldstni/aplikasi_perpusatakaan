<?php
include '../../koneksi/koneksi.php';
$nama = $_POST['nama_anggota'];
$telp = $_POST['no_telp_anggota'];
$alamat = $_POST['alamat_anggota'];
$email = $_POST['email_anggota'];

$simpan = mysqli_query($koneksi,
"INSERT INTO tbl_anggota (nama_anggota,no_telp_anggota,alamat_anggota,email_anggota) VALUES ('$nama','$telp','$alamat','$email')"
);
if (!$simpan){
    echo "SINTAK ERROR:".mysqli_error($koneksi);
}else{
    echo "<script>alert('Data Berhasil Tersimpan');window.location.href='../../media.php?conten=anggota'</script>";
}
?>