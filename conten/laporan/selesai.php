<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
    <style>
        table {
            margin-left: 10px;
        }
        th {
            background-color: #fff;
            padding-top: 10px;
            padding-bottom: 8px;
        }
        td {
            padding-top: 8px;
            padding-bottom: 8px;
        }
    </style>
</head>
<body>
    <?php
    $data_pengembalian = mysqli_query($koneksi,"SELECT * FROM tbl_pinjaman P, tbl_pengembalian N, tbl_buku B, tbl_anggota A WHERE N.id_pinjaman = P.id_pinjaman AND P.id_buku = B.id_buku AND P.id_anggota = A.id_anggota AND tanggal_pinjam>='$dari' AND tanggal_pinjam<='$sampai'");
    $no=1;
    ?>
    <table width="98%" align="center" border="1" cellpadding="5">
        <tr>
            <th>No</th>
            <th>Nama Anggota</th>
            <th>Nama Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Tanggal Pengembalian</th>
            <th>Denda</th>
            <th>Total</th>
            <th>Status</th>
        </tr>
        <?php
        while ($row=mysqli_fetch_array($data_pengembalian)) {
            ?>
        <tr>
            <td><?php echo $no++?></td>
            <td><?php echo $row['nama_anggota']?></td>
            <td><?php echo $row['nama_buku']?></td>
            <td><?php echo tgl_tampil($row['tanggal_pinjam'])?></td>
            <td><?php echo tgl_tampil($row['tanggal_kembali'])?></td>
            <td><?php echo tgl_tampil($row['tanggal_pengembalian'])?></td>
            <td><?php echo $row['denda']?></td>
            <td><?php echo $row['total']?></td>
            <td>
                <?php if ($row['status_pinjaman']=='1') {
                    echo "SELSAI";
                }else {
                    echo "MASIH DIPINJAM";
                }
                ?>
            </td>
        </tr>
        <?php
            }
        ?>
    </table>

</body>
</html>
