<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dosen</title>
</head>
<body>
    <h2>Tambah Dosen</h2>
    <form method="POST" enctype="multipart/form-data" action="tambahdosen_proses.php">
        NPK : <input type="text" name="npk" maxlength="6" required><br>
        Password : <input type="password" name="password" required><br>
        Nama : <input type="text" name="nama" required><br>
        
        Foto:
        <div id="box">
            <input type="file" name="foto" accept="image/*"><br>
        </div>
        <!-- <input type="button" id="btnTambah" value="Tambah Foto"><br> -->
        <br>
        <input type="submit" name="submit" value="Simpan">
    </form>
</body>
</html>
