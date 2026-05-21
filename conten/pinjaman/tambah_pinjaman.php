<!DOCTYPE html>
<html>
<head>
	<title>Edit Pinjaman</title>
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
        select {
            width: 100%;
            padding: 12px 20px;
            margin: 8px 8px;
            display: inline-block;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type=date] {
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
	$data_anggota = mysqli_query($koneksi,"SELECT * FROM tbl_anggota");
	$data_buku = mysqli_query($koneksi,"SELECT * FROM tbl_buku");
	?>
	<h2><center>TAMBAH DATA PINJAMAN</center></h2>
	<form action="conten/pinjaman/simpan_pinjaman.php" method="post">
		<table>
			<tr>
				<td>Pilih Anggota</td>
				<td>:</td>
				<td>
					<select name="id_anggota" required>
						<option value="">->PILIH<-</option>
						<?php while ($row_anggota = mysqli_fetch_array($data_anggota)) {
						?>
						<option value="<?php echo $row_anggota['id_anggota']?>"><?php echo $row_anggota['nama_anggota']?></option>
						<?php
						}
						?>
					</select>
				</td>
			</tr>
			<tr>
				<td>Pilih Buku</td>
				<td>:</td>
				<td>
					<select name="id_buku" required>
						<option value="">->PILIH<-</option>
						<?php while ($row_buku = mysqli_fetch_array($data_buku)) {
						?>
						<option value="<?php echo $row_buku['id_buku']?>"><?php echo $row_buku['nama_buku']?></option>
						<?php
						}
						?>
					</select>
				</td>
			</tr>
			<tr>
				<td>Tanggal Pinjam</td>
				<td>:</td>
				<td>
					<input type="date" name="tanggal_pinjam" autocomplete="off" required>
				</td>
			</tr>
			<tr>
				<td>Tanggal Kembali</td>
				<td>:</td>
				<td>
					<input type="date" name="tanggal_kembali" autocomplete="off" required>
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