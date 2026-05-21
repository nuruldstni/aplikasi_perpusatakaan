<!DOCTYPE html>
<html>
<head>
	<title>Document</title>
	<style>
		body {
            background-color: #f0f8ff;
        }
        h3 {
            font-size: 20px;
            color: #00bcd4;
			text-align: center;
        }
        hr {
            border-top: 2px solid #00ced1;
            width: 98%;
            margin-top: 10px;
            margin-bottom: 30px;
            margin-left: auto;
            margin-right: auto;
        }
        b {
            width: 120px;
            height: 35px;
            background-color: #00bcd4;
            margin-left: 1%;
            padding-left: 7px;
            padding-right: 7px;
            padding-top: 8px;
            padding-bottom: 8px;
            border-radius: 10px;
        }
        b a {
            text-decoration: none;
            margin-top: 50px;
            font-size: 16px;
            color: white;
        }
        form {
            padding-right: 1%;
        }
        form input[type=text] {
            padding-left: 5px;
            padding-top: 5px;
            padding-bottom: 5px;
            border-radius: 6px;
        }
        form input[type=submit] {
            padding-left: 5px;
            padding-right: 5px;
            padding-top: 5px;
            color: white;
            padding-bottom: 5px;
            border-radius: 6px;
            background-color: #00bcd4;
            border: 1px solid #00bcd4;
        }
		.table_responsive {
            width: 98%;
            border: 1px solid #00bcd4;
            background-color: #efefef33;
            padding: 15px;
            margin-top: 10px;
            margin-left: 1%;
            margin-right: 1%;
            overflow: auto;
            border-radius: 4px;
        }
        table {
            width: 100%;
            font-size: 14px;
            color: #444;
            white-space: nowrap;
        }
        table th {
            background-color: #00bcd4;
            color: white;
			padding: 15px;
        }
        table th, table td{
            border: 1px solid #00000017;
            padding: 10px 10px;
        }
        table tr{
            background-color: #fff;
            transition: 0.3s ease-in-out;
        }
        table tr:nth-child(even){
            background-color: rgb(238, 238, 238);
        }
        table tr:hover {
            filter: drop-shadow(0px 2px 6px #0002);
        }
		.tombol-edit, .tombol-hapus {
            text-decoration: none;
            background: #fff;
            color: #444;
            border: 1px solid;
            display: inline-block;
            padding: 3px 10px;
            font-weight: bold;
            border-radius: 3px;
            transition: 0.3s ease-in-out;
        }
        .tombol-edit {
            border-color: #26a69a;
        }
        .tombol-hapus {
            border-color: orange;
        }
	
	</style>
</head>
<body>
	
    <?php
    include '././koneksi/koneksi.php';
    $no=1;
    $dataCari	= isset($_POST['txtCari']) ? $_POST['txtCari'] : '';
    ?>
    <h3>DATA BUKU</h3>
    <hr>
    <b><a href="media.php?conten=tambah_buku">+ Tambah Data</a></b>

    <div style="text-align: right;margin-bottom: 5px">
        <form action="<?php $_SERVER['PHP_SELF']; ?>" method="post" name="form1" target="_self">
            <input name="txtCari" type="text" value="<?php echo $dataCari; ?>" maxlength="100" placeholder="Cari nama buku..." />
            <input name="btnCari" type="submit" value="Cari" />
        </form>
    </div>

    <div class="table_responsive">
        <table width="100%" align="center" cellpadding="5">
            <tr>
                <th>No</th>
                <th>Rak</th>
                <th>Kategori</th>
                <th>Nama Buku</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Penerbit</th>
                <th>Pengaturan</th>
            </tr>
            <?php
            if(isset($_POST['btnCari'])){
                $data_buku = mysqli_query($koneksi,"SELECT * FROM tbl_penerbit P,tbl_buku B, tbl_rak R WHERE B.id_penerbit=P.id_penerbit  AND B.id_rak=R.id_rak AND nama_buku LIKE '%$dataCari%' ORDER BY nama_buku");
            }else{
                $data_buku = mysqli_query($koneksi,"SELECT * FROM tbl_penerbit P,tbl_buku B, tbl_rak R WHERE B.id_penerbit=P.id_penerbit  AND B.id_rak=R.id_rak");
            }
                while ($row = mysqli_fetch_array($data_buku)) {
            ?>
            <tr>
                <td align="center"><?php echo $no++?></td>
                <td><?php echo $row['kode_rak']?></td>
                <td><?php echo $row['kategori']?></td>
                <td><?php echo $row['nama_buku']?></td>
                <td><?php echo "Rp. ".number_format($row['harga'])?></td>
                <td><?php echo $row['stok']?></td>
                <td><?php echo $row['nama_penerbit']?></td>
                <td align="center">
                    <a href="media.php?conten=edit_buku&id=<?php echo $row['id_buku']?>" class="tombol-edit">Edit</a>
                    <a href="conten/buku/hapus_buku.php?id=<?php echo $row['id_buku']?>" class="tombol-hapus">Remove</a>
                </td>
            </tr>
            <?php 
                }
                ?>

        </table>
    </div>
</body>
</html>