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
	$data_pinjaman = mysqli_query($koneksi,"SELECT * FROM tbl_pinjaman P, tbl_anggota A, tbl_buku B WHERE P.id_buku = B.id_buku AND P.id_anggota = A.id_anggota AND P.status_pinjaman = '0'");
	?>
	<script language="javascript">
	// JavaScript Document
	$(document).ready(function valregister(){
		$("#id_pinjaman").keyup(function(e){
			var isi = $(e.target).val();
			$(e.target).val(isi.toUpperCase());
		});
		

		$("#baru").click(function(){
			var cari ='';
			$(".input").val('');
			$("#id_pinjaman").focus();
			cariAnggota(cari);
			
		})
		$("#id_pinjaman").change(function(){
			var cari = $("#id_pinjaman").val();
			cariAnggota(cari);
			
		})
		function cariAnggota(a){
			var cari = a;
			$.ajax({
				type	: "POST",
				url		: "conten/pengembalian/cari_data_pinjaman.php",
				data	: "cari="+cari,
				success	: function(data){
					$("#info_anggota").html(data);
				}
			});
		}
			
		
		return true; 
	});
	</script>
	<style type="text/css">

	#info_anggota{
		position:absolute;
		padding:10px;
		background-color:#FFF;
		width:500px;
		border:3px solid #5c9fe9;
		-moz-border-radius: 5px 5px 5px 5px;
		-webkit-border-radius: 5px 5px 5px 5px;
		border-radius: 5px 5px 5px 5px;
		-moz-box-shadow:0px 0px 20px #aaa;
		-webkit-box-shadow:0px 0px 20px #aaa;
		box-shadow:0px 0px 20spx #aaa;
		z-index:200px;
		float:left;
		left:400px;
		margin-top: 350px;
		margin-right: 100px;
		margin-bottom: 100px;
		margin-left: 40px;
	}

	</style>
	<h2><center>TAMBAH DATA PENGEMBALIAN</center></h2>
	<div id="info_anggota"></div>
	<form action="conten/pengembalian/simpan_pengembalian.php" method="post">
		<table>
			<tr>
				<td>Pilih Pinjaman</td>
				<td>:</td>
				<td>
					<select name="id_pinjaman" id="id_pinjaman" class="input" required>
						<option value="">->PILIH<-</option>
						<?php while ($row_pinjaman = mysqli_fetch_array($data_pinjaman)) {
						?>
						<option value="<?php echo $row_pinjaman['id_pinjaman']?>"><?php echo $row_pinjaman['nama_anggota']?> - <?php echo $row_pinjaman['nama_buku']?></option>
						<?php
						}
						?>
					</select>
				</td>
			</tr>
			<tr>
				<td>Tanggal Pengembalian</td>
				<td>:</td>
				<td>
					<input type="date" name="tanggal_pengembalian" autocomplete="off" required>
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