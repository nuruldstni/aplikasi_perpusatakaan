<?php 
session_start();
if (!isset($_SESSION['login'])) {
	header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Perpustakaan</title>
	<link rel="stylesheet" type="text/css" href="desain/app.css">
	<script type="text/javascript" src="desain/js/jquery-1.7.2.min.js"></script>
	<script type="text/javascript" src="desain/js/jquery-ui-1.8.21.custom.min.js"></script>
	<script type="text/javascript" src="desain/js/superfish.js"></script>
	<!-- untuk mask -->
	<script type="text/javascript" src="desain/js/jquery.maskedinput.js"></script>
	<script type="text/javascript">
	$(document).ready(function(){
		   $('ul.sf-menu').superfish();
	  });
	</script>
</head>
<body>
<div class="container">
	<div class="menu">
		<?php include 'menu.php';?>
	</div>
	<div class="conten" id="isi">
		<?php include 'conten.php';?>
	</div>
	<footer class="footer-distributed">

			<div class="footer-left">
				<h3>SMK<span> Informatika CBI</span></h3>

				<p class="footer-company-name">© 2023 SMK Informatika CBI</p>
			</div>

			<div class="footer-center">
				<div>
					<i><img src="img/marker.png" width="20px" height="20px"></i>
					  <p><span>Jl. Koramil RT 02/02 Ds. Purwasari Kec. Cicurug</span>
						Sukabumi - 43357</p>
				</div>

				<div>
					<i><img src="img/telp.png" width="20px" height="20 px"></i>
					<p>(0266) 734-796</p>
				</div>
				<div>
					<i><img src="img/email.png" width="20px" height="20 px"></i>
					<p><a href="https://www.smkinformatikacbi@gmail.com">smkinformatikacbi@gmail.com</a></p>
				</div>
			</div>
			<div class="footer-right">
				<p class="footer-company-about">
					<span>Tentang Kami</span>
				SMK Informatika CBI adalah sekolah SMK Nomor 1 di Sukabumi, dengan Kompetensi Keahlian Rekayasa Perangkat Lunak dan Multimedia.</p>
				<div class="footer-icons">
					<a href="https://www.facebook.com/groups/295485377297340/"><i><img src="img/facebook.png" width="35px" height="35 px"></i></a>
					<a href="https://smkinformatikacbi.sch.id/portal#"><i><img src="img/twitter.png" width="35px" height="35 px"></i></a>
					<a href="https://www.instagram.com/smkinformatikacbi/"><i><img src="img/instagram.png" width="35px" height="35 px"></i></a>
					<a href="https://www.youtube.com/@smkinformatikacbi4108"><i><img src="img/youtube.png" width="35px" height="35 px"></i></a>
				</div>
			</div>
		</footer>
	</div>
</body>
</html>