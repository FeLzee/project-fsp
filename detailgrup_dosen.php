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
</head>
<body>

<h2>Detail Grup: <?= $grup['nama'] ?></h2>
<a href='logout.php' style='padding:2px 4px; background:red;color:white; 
        text-decoration:none; border:1px solid black;'>LOGOUT</a></td>
<a href='home_dosen.php' style='padding:2px 4px; background:red;color:white; 
        text-decoration:none; border:1px solid black;'>BACK TO HOME</a></td>
<p><b>Deskripsi:</b> <?= $grup['deskripsi'] ?></p>
<p><b>Jenis:</b> <?= $grup['jenis'] ?></p>
<p><b>Kode Pendaftaran:</b> <?= $grup['kode_pendaftaran'] ?></p>
<p><b>Dibuat oleh:</b> <?= $grup['username_pembuat'] ?></p>
<p><b>Tanggal Pembentukan:</b> <?= $grup['tanggal_pembentukan'] ?></p>

<hr>

<!-- <h3>EVENT</h3>
<a href="event_add.php?id=< $id ?>">Tambah Event</a>
<br><br> -->

<!-- <table border="1" cellpadding="6">
    <tr>
        <th>Judul</th>
        <th>Tanggal</th>
        <th>Aksi</th>
    </tr>

    <php while ($e = $events->fetch_assoc()): ?>
        <tr>
            <td><= $e['judul'] ?></td>
            <td><= $e['tanggal'] ?></td>
            <td>
                <a href="event_edit.php?id=<= $e['id'] ?>">Edit</a> |
                <a href="event_delete.php?id=<= $e['id'] ?>&g=<= $id ?>">Hapus</a>
            </td>
        </tr>
    <php endwhile; ?>
</table> -->

<h3>ANGGOTA GRUP</h3>
<table border="1" cellpadding="6">
    <tr>
        <th>NRP/NPK</th>
        <th>Nama</th>
        <th>Role</th>
        <th>Aksi</th>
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
            <td><a href='anggota_hapus.php?id=<?= $m['username'] ?>&g=<?= $id ?>' 
                style=' padding:2px 4px; background:red;color:white; 
                    text-decoration:none; border:1px solid black;'>Kick</a></td>
    <?php endwhile; ?>
</table>

<hr>

<h3>Tambah Member</h3>
<form method="get" action="">
    <input type="hidden" name="id" value="<?= $id ?>">
    Cari Mahasiswa/Dosen:
    <input type="text" name="cari">
    <button type="submit">Cari</button>
</form>

<?php
// BUAT NYARI NRP / NAMA MAHASISWA
if (isset($_GET['cari'])):
    $keyword = $_GET['cari'];

    echo "<h4>Hasil Pencarian Mahasiswa/Dosen</h4>";
    $mhs = $obj->cariMahasiswa($keyword);
    $dsn = $obj->cariDosen($keyword);

    while ($org = $mhs->fetch_assoc()) {
        echo $org['nrp'] . " - " . $org['nama'] .
            " <a href='anggota_mhs_tambah.php?g=$id&nrp=" . $org['nrp'] . "'>[Tambah]</a><br>";
    }
    while ($row = $dsn->fetch_assoc()) {
        echo $row['npk'] . " - " . $row['nama'] .
            " <a href='anggota_dsn_tambah.php?g=$id&npk=" . $row['npk'] . "'>[Tambah]</a><br>";
    }
endif;
?>

</body>
</html>
