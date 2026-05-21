<!DOCTYPE html>
<html>
<head>
	<title>Edit Buku</title>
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
        input[type=text], select {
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
	$id_buku = $_GET['id'];
	$data_buku = mysqli_query($koneksi,"SELECT * FROM tbl_buku B, tbl_rak R, tbl_penerbit P  WHERE B.id_rak=R.id_rak AND B.id_penerbit=P.id_penerbit AND id_buku='$id_buku'");
	$row = mysqli_fetch_array($data_buku);
	$data_penerbit = mysqli_query($koneksi,"SELECT * FROM 	tbl_penerbit");
	$data_rak = mysqli_query($koneksi,"SELECT * FROM 	tbl_rak");
	?>
	<h2><center>EDIT DATA BUKU<center></h2>
	<form action="conten/buku/edit_buku_act.php" method="post">
		<table>
			<tr>
				<td>Pilih Rak</td>
				<td>:</td>
				<td>
					<input type="hidden" name="id_buku" value="<?php echo $row['id_buku']?>">
					<select name="id_rak">
						<option value="<?php echo $row['id_rak']?>"><?php echo $row['kode_rak']?></option>
						<?php 
							while ($row_rak = mysqli_fetch_array($data_rak)) {
							?>
							<option value="<?php echo $row_rak['id_rak']?>"><?php echo $row_rak['kode_rak']?></option>
							<?php
							}
							?>
					</select>
				</td>
			</tr>
			<tr>
				<td>kategori</td>
				<td>:</td>
				<td>
					<input type="text" name="kategori" value="<?php echo $row['kategori']?>">
				</td>
			</tr>
			<tr>
				<td>Nama Buku</td>
				<td>:</td>
				<td>
					<input type="text" name="nama_buku" value="<?php echo $row['nama_buku']?>">
				</td>
			</tr>
			<tr>
				<td>Harga</td>
				<td>:</td>
				<td>
					<input type="number" name="harga" value="<?php echo $row['harga']?>">
				</td>
			</tr>
			<tr>
				<td>Stok</td>
				<td>:</td>
				<td>
					<input type="text" name="stok" value="<?php echo $row['stok']?>">
				</td>
			</tr>
			<tr>
				<td>Pilih Penerbit</td>
				<td>:</td>
				<td>
					<select name="id_penerbit">
						<option value="<?php echo $row['id_penerbit']?>"><?php echo $row['nama_penerbit']?></option>
						<?php while ($row_penerbit = mysqli_fetch_array($data_penerbit)) {
							?>
						<option value="<?php echo $row_penerbit['id_penerbit']?>"><?php echo $row_penerbit['nama_penerbit']?></option>
						<?php
						}
						?>
					</select>
				</td>
			</tr>
			<tr>
				<td colspan="2">
					<button type="submit">Simpan</button>
				</td>
				<td>
					<button type="reset">Hapus</button>
				</td>
			</tr>
		</table>
	</form>
</body>
</html>