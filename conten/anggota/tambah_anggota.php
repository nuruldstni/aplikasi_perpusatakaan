<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota</title>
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
    <h2><center>INPUT DATA ANGGOTA</center></h2>
    <table>
        <form action="conten/anggota/simpan_anggota.php" method="POST">
            <tr>
                <td><b>Nama Anggota</b></td>
                <td>:</td>
                <td>
                    <input type="text" name="nama_anggota" placeholder="Nama..." required>
                </td>
            </tr>
            <tr>
                <td><b>No Telp</b></td>
                <td>:</td>
                <td>
                    <input type="number" name="no_telp_anggota" placeholder="Telp..." required>
                </td>
            </tr>
            <tr>
                <td><b>Alamat</b></td>
                <td>:</td>
                <td>
                    <textarea name="alamat_anggota" placeholder="Alamat..." required></textarea>
                </td>
            </tr>
            <tr>
                <td><b>Alamat Email</b></td>
                <td>:</td>
                <td>
                    <input type="email" name="email_anggota" placeholder="Email..." required>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit">Simpan</button>
                </td>
                <td>
                    <button type="reset">Batal</button>
                </td>
            </tr>
        </form>
    </table>
</body>
</html>