<!DOCTYPE html>
<html>
<head>
    <title>Edit Penerbit</title>
    <style>
        h2 {
            color: lightseagreen;
        }
        table {
            width: 50%;
            margin-left: auto;
            margin-right: auto;
            margin-top: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            background-color: lavender;
            padding: 5% 5%;
            font-family: berlin sans fb;
        }
        input[type=text] {
            width: 100%;
            padding: 12px 20px;
            margin: 8px 8px;
            display: inline-block;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type=number] {
            width: 100%;
            padding: 12px 20px;
            margin: 8px 8px;
            display: inline-block;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        textarea {
            width: 100%;
            padding: 12px 20px;
            margin: 8px 8px;
            display: inline-block;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type=email] {
            width: 100%;
            padding: 12px 20px;
            margin: 8px 8px;
            display: inline-block;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button[type=submit] {
            width: 90px;
            padding: 12px 20px;
            margin: 8px 8px;
            display: inline-block;
            border: 1px solid #ccc;
            font-weight: bold;
            color: white;
            background-color: lightseagreen;
            border-radius: 6px;
            box-sizing: border-box;
        }
        button[type=reset] {
            width: 90px;
            padding: 12px 20px;
            margin: 8px 8px;
            display: inline-block;
            font-weight: bold;
            color: white;
            border: 1px solid #ccc;
            background-color: lightseagreen;
            border-radius: 6px;
            box-sizing: border-box;
        }
    </style>
</head>
<body>
    
    <?php
    include '././koneksi/koneksi.php';
    $id = $_GET['id'];
    $data_edit = mysqli_query($koneksi,"SELECT * FROM tbl_penerbit WHERE id_penerbit='$id'");
    $row = mysqli_fetch_array($data_edit);
    ?>

    <h2><center>EDIT DATA PENERBIT</center></h2>
    <table>
        <form action="conten/penerbit/edit_penerbit_act.php" method="POST">
            <tr>
                <td>Nama Penerbit</td>
                <td>:</td>
                <td>
                    <input type="text" name="nama_penerbit" value="<?php echo $row['nama_penerbit']?>" required>
                    <input type="hidden" name="id_penerbit" value="<?php echo $row['id_penerbit']?>">
                </td>
            </tr>
            <tr>
                <td>Alamat Penerbit</td>
                <td>:</td>
                <td>
                    <textarea name="alamat_penerbit" required><?php echo $row['alamat_penerbit']?></textarea>
                </td>
            </tr>
            <tr>
                <td>Kota Penerbit</td>
                <td>:</td>
                <td>
                    <input type="text" name="kota_penerbit" value="<?php echo $row['kota_penerbit']?>" required>
                </td>
            </tr>
            <tr>
                <td>No Telp Penerbit</td>
                <td>:</td>
                <td>
                    <input type="number" name="no_telp_penerbit" value="<?php echo $row['no_telp_penerbit']?>" required>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit">Update</button>
                </td>
                <td>
                    <button type="reset">Batal</button>
                </td>
            </tr>
        </form>
    </table>

</body>
</html>