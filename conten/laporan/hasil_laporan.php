<?php 
include '././koneksi/koneksi.php';
include '././koneksi/fungsi_tanggal.php';
$dari = $_POST['dari'];
$sampai = $_POST['sampai'];
$status = $_POST['status'];
?>
<style type="text/css">
    *{
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        transition: all .2s linear;
    }
    body {
        background: linear-gradient(90deg, #add8e6 50%, skyblue 40.1%);
    }
    .tombol_cetak{
        text-decoration: none;
        background-color: white;
        padding: 8px;
        border: 2px solid white;
        border-radius: 8px;
        color: black;
    } 
    .container form {
        padding: 20px;
        margin-left: 32%;
        margin-top: 5%;
        width: 500px;
        height: 380px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 10px rgba(0, 0, 0,.1);
    }
    h3 {
        color: #00ced1;
        text-align: center;
        margin-top: 10px;
    }
    hr {
        border-top: 2px solid #00ced1;
        width: 100%;
        margin-top: 15px;
        margin-bottom: 18px;
    }
    table td {
        padding-left: 12px;
    }
    input[type=date] {
        width: 100%;
        padding: 10px 20px;
        margin: 8px 8px;
        display: inline-block;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }
    input[type=radio] {
        margin-left: 10px;
        margin-top: 10px;
    }
    button {
        width: 95px;
        background-color: skyblue;
        color: white;
        padding: 12px 10px;
        margin-top: 15px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }
    button:hover {
        background-color: royalblue;
    }

</style>
<div class="container">
    <form action="media.php?conten=hasil_laporan" method="POST">
    <h3><center>CARI DATA LAPORAN</center></h3>
    <hr>
    <table>
            <tr>
                <td>Dari Tanggal</td>
                <td>:</td>
                <td>
                    <input type="date" name="dari" autocomplete="off" required>
                </td>
            </tr>
            <tr>
                <td>Sampai Tanggal</td>
                <td>:</td>
                <td>
                    <input type="date" name="sampai" value="<?php echo $sampai ?>" autocomplete="off">
                </td>
            </tr>
            <tr>
                <td>Status Pinjaman</td>
                <td>:</td>
                <td>
                    <input type="radio" name="status" value="1" checked> Dipinjam
                    <input type="radio" name="status" value="2"> Selesai
                    <input type="radio" name="status" value="3"> Semua
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit">&#128269; Cari</button>
                </td>
                <td>
                    <button type="reset">&#128465; Hapus</button>
                </td>
            </tr>
        </table>
    </form>
</div>
<hr>
<div style="margin-left: 10px;">
    <a href="conten/laporan/cetak.php?dari=<?php echo $dari?>&sampai=<?php echo $sampai?>&status=<?php echo $status?>" target="_blank" class="tombol_cetak"><b>Cetak Data</b></a>
</div>
<br>
<?php
if ($status=="1") {
    include 'dipinjam.php';
}elseif ($status=="2") {
    include 'selesai.php';
}else{
    include 'semua.php';
}
?>