<?php
include '../../koneksi/koneksi.php';
$nama = $_POST['nama_penerbit'];
$alamat = $_POST['alamat_penerbit'];
$kota = $_POST['kota_penerbit'];
$telp = $_POST['no_telp_penerbit'];

$simpan = mysqli_query($koneksi,
"INSERT INTO tbl_penerbit (nama_penerbit,alamat_penerbit,kota_penerbit,no_telp_penerbit) VALUES ('$nama','$alamat','$kota','$telp')"
);
if (!$simpan){
    echo "SINTAK ERROR:".mysqli_error($koneksi);
}else{
    echo "<script>alert('Data Berhasil Tersimpan');window.location.href='../../media.php?conten=penerbit'</script>";
}
?>