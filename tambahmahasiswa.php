<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
    <script type="text/javascript" src="js/jquery-3.5.1.min.js"></script>
</head>
<body>
    <h2>Tambah Mahasiswa</h2>
    <form method="POST" enctype="multipart/form-data" action="tambahmahasiswa_proses.php">
        NRP : <input type="text" name="nrp" maxlength="9" required><br>
        Password : <input type="password" name="password" required><br>
        Nama : <input type="text" name="nama" required><br>
        Gender : 
        <select name="gender" required>
            <option value="">--Pilih--</option>
            <option value="Pria">Pria</option>
            <option value="Wanita">Wanita</option>
        </select><br>
        Tanggal Lahir : <input type="date" name="tanggal_lahir" required><br>
        Angkatan : <input type="number" name="angkatan" min="2000" max="2070" required><br>
        
        Foto:
        <div id="box">
            <input type="file" name="foto" accept="image/*"><br>
        </div>
        <br>
        <input type="submit" name="simpan" value="Simpan">
    </form>
</body>
</html>
