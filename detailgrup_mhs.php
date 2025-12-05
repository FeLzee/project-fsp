<?php
session_start();
require_once "database.php";

$id = $_GET['id'];
$obj = new database();

$grup = $obj->getGrupById($id);

$events = $obj->getEventByGrup($id);
$members = $obj->getMemberByGrup($id);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Grup</title>
    <style>
        .btn{
            padding:2px 4px; 
            background:red;
            color:white; 
            text-decoration:none; border:1px solid black;
        }
    </style>
</head>
<body>

<h2>Detail Grup</h2>
<a class= 'btn'href='leavegrup.php?id=<?= $id ?>'>LEAVE GRUP</a></td>
<a class= 'btn' href='home_mhs.php'>BACK TO HOME</a></td>
<p><b>Deskripsi:</b> <?= $grup['deskripsi'] ?></p>
<p><b>Jenis:</b> <?= $grup['jenis'] ?></p>
<p><b>Kode Pendaftaran:</b> <?= $grup['kode_pendaftaran'] ?></p>
<p><b>Dibuat oleh:</b> <?= $grup['username_pembuat'] ?></p>
<p><b>Tanggal Pembentukan:</b> <?= $grup['tanggal_pembentukan'] ?></p>
<hr>

<h3>EVENT</h3>
<table border="1" cellpadding="6">
    <tr>
        <th>Poster</th>
        <th>Judul</th>
        <th>Tanggal</th>
        <th>Keterangan</th>
        <th>Jenis</th>
    </tr>

    <?php while ($e = $events->fetch_assoc()): 
        $posterPath = "";
        if (!empty($e['poster_extension'])) {
            $posterPath = "event/" . $e['idevent'] . "." . $e['poster_extension'];
        }
    ?>
    
    <tr>
        <td>
            <?php if ($posterPath != "" && file_exists($posterPath)): ?>
                <img src="<?= $posterPath ?>" width="80">
            <?php endif; ?>
        </td>
        <td><?= $e['judul'] ?></td>
        <td><?= $e['tanggal'] ?></td>
        <td><?= $e['keterangan'] ?></td>
        <td><?= $e['jenis'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>
<hr>

<h3>ANGGOTA GRUP</h3>
<table border="1" cellpadding="6">
    <tr>
        <th>NRP/NPK</th>
        <th>Nama</th>
        <th>Role</th>
    </tr>

    <?php while ($m = $members->fetch_assoc()):
        $uname = $m['username'];

        $akun = $obj->getDataLogin($uname)->fetch_assoc(); 

        if (!empty($akun['nrp_mahasiswa'])) {
            $kode  = $akun['nrp_mahasiswa'];
            $role = "Mahasiswa";

            // Ambil nama mahasiswa
            $mhs = $obj->getDataMahasiswa($kode)->fetch_assoc();
            $nama = $mhs['nama'];
        } 
        else{
            $kode  = $akun['npk_dosen'];
            $role = "Dosen";

            // Ambil nama mahasiswa
            $dsn = $obj->getDataDosen($kode)->fetch_assoc();
            $nama = $dsn['nama'];
        }
    ?>

        <tr>
            <td><?= $uname ?></td>
            <td><?= $nama ?></td>
            <td><?= $role ?></td>
    <?php endwhile; ?>
</table>
</body>
</html>
