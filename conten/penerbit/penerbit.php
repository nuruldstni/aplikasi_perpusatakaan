<!DOCTYPE html>
<html>
<head>
    <title>Penerbit</title>
    <style>
        body {
            background-color: #f0f8ff;
        }
        h3 {
            font-size: 20px;
            color: #00bcd4;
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
        table thead {
            background-color: #00bcd4;
            color: white;
        }
        table thead th{
            padding: 15px;
        }
        table th, table td{
            border: 1px solid #00000017;
            padding: 10px 10px;
        }
        table tbody tr{
            background-color: #fff;
            transition: 0.3s ease-in-out;
        }
        table tbody tr:nth-child(even){
            background-color: rgb(238, 238, 238);
        }
        table tbody tr:hover {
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
    $no =1;
    $datacari = isset($_POST['textcari']) ? $_POST['textcari'] : '';
    ?>

    <h3><center>DATA PENERBIT</center></h3>
    <hr>
    <b><a href="media.php?conten=tambah_penerbit" class="tombol-tambah">+ Tambah Data</a></b>
    <div style="text-align: right; margin-bottom: 5px;">
    <form action = "<?php $_SERVER['PHP_SELF'];?>" method="POST" target="_self">
        <input type="text" name="textcari" value="<?php echo $datacari;?>" placeholder="Cari nama penerbit...">
        <input type="submit" name="btncari" value="Cari">
    </form>
    </div>

    <div class="table_responsive">
        <table align="center" cellpadding="5">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Penerbit</th>
                    <th>Alamat Penerbit</th>
                    <th>Kota Penerbit</th>
                    <th>No Telp Penerbit</th>
                    <th>Pengaturan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    if (isset($_POST['btncari'])) {
                        $data_penerbit = mysqli_query($koneksi, "SELECT * FROM tbl_penerbit WHERE nama_penerbit LIKE '%$datacari%' ORDER BY nama_penerbit ");
                    }else{
                    $data_penerbit = mysqli_query($koneksi,"SELECT * FROM tbl_penerbit");
                    }
                    while($row=mysqli_fetch_array($data_penerbit)){
                ?>
                <tr>
                    <td align="center">
                        <?php echo $no++;?>
                    </td>
                    <td>
                        <?php echo $row['nama_penerbit'];?>
                    </td>
                    <td>
                        <?php echo $row['alamat_penerbit'];?>
                    </td>
                    <td>
                        <?php echo $row['kota_penerbit'];?>
                    </td>
                    <td>
                        <?php echo $row['no_telp_penerbit'];?>
                    </td>
                    <td align="center">
                        <a href="media.php?conten=edit_penerbit&id=<?php echo $row['id_penerbit']?>" class="tombol-edit">Edit</a>
                        <a href="conten/penerbit/hapus_penerbit.php?id=<?php echo $row['id_penerbit']?>" class="tombol-hapus">Remove</a>
                    </td>
                </tr>
                <?php
                    }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>