<?php
session_start();
require_once "database.php";
require_once "thread.php";

$id = $_GET['id'];
$obj = new database();
$thr= new thread();

$grup = $obj->getGrupById($id);
$dataThread = $thr->getThreadByGroup($id);

$events = $obj->getEventByGrup($id);
$members = $obj->getMemberByGrup($id);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Grup</title>
    <link rel="stylesheet" href="css/detailgrup.css">
</head>
<body>

<div class="header">
    <h2>Detail Grup</h2>
    <a class= 'btn' href='home_dosen.php'>BACK TO HOME</a></td>
</div>
<div class="info">
    <p><b>Deskripsi:</b> <?= $grup['deskripsi'] ?></p>
    <p><b>Jenis:</b> <?= $grup['jenis'] ?></p>
    <p><b>Kode Pendaftaran:</b> <?= $grup['kode_pendaftaran'] ?></p>
    <p><b>Dibuat oleh:</b> <?= $grup['username_pembuat'] ?></p>
    <p><b>Tanggal Pembentukan:</b> <?= $grup['tanggal_pembentukan'] ?></p>
</div>

<hr>

<h3>EVENT</h3>
<a class= 'btn' href="event_add.php?id=<?= $id ?>">Tambah Event</a>
<br><br>

<table border="1" cellpadding="6">
    <tr>
        <th>Poster</th>
        <th>Judul</th>
        <th>Tanggal</th>
        <th>Keterangan</th>
        <th>Jenis</th>
        <th>Aksi</th>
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
        <td>
            <div class="aksi">
                <a class="btn" href="event_edit.php?id=<?= $e['idevent'] ?>">Edit</a>
                <a class="btn btn-kickclose" 
                    href="event_hapus.php?id=<?= $e['idevent'] ?>&g=<?= $id ?>">Hapus</a>
            </div>
        </td>

    </tr>
    <?php endwhile; ?>
</table>
<hr>

<h3>DAFTAR THREAD</h3>
<a class="btn" href="tambahthread.php?g=<?= $id ?>">Tambah Thread</a>
<br><br>

<?php 
if ($dataThread->num_rows == 0)
    echo ("<b><i>Belum ada thread</i></b>");
else ?>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Nama Thread</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

<?php
while ($t = $dataThread->fetch_assoc()) {
    echo "<tr>";
    echo "<td>Thread #{$t['idthread']}</td>";
    echo "<td>{$t['status']}</td>";
    echo "<td>";
    echo "<a class='btn' href='chat.php?id={$t['idthread']}'>Buka Chat</a>";

    if ($_SESSION['user'] == $t['username_pembuat'] && strtoupper($t['status']) == 'OPEN') {
        echo "<a class='btn btn-kickclose' href='tutupthread.php?id={$t['idthread']}'
                    onclick=\"return confirm('Tutup thread ini?')\">Tutup Chat</a>";
    }
    echo "</td>";
    echo "</tr>";
}
?>
</table>
<hr>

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
            <td><a class= 'btn btn-kickclose' 
                href='anggota_hapus.php?id=<?= $m['username'] ?>&g=<?= $id ?>' >Kick</a></td>
        </tr>
    <?php endwhile; ?>
</table>

<hr>

<h3>Tambah Member</h3>
<form method="get" action="">
    <input type="hidden" name="id" value="<?= $id ?>">
    Cari Mahasiswa/Dosen:
    <input type="text" name="cari">
    <button type="submit">Cari</button>
    <br><br>
</form>

<?php
echo "<table border='1' cellpadding='6'>
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>";

if (isset($_GET['cari']) && $_GET['cari'] != '') {
    $keyword = $_GET['cari'];
    // Ambil data sesuai keyword
    $mhs = $obj->cariMahasiswa($keyword);
    $dsn = $obj->cariDosen($keyword);
} 
else {
    // Ambil semua data
    $mhs = $obj->getAllDataMahasiswas();
    $dsn = $obj->getAllDataDosens();
}

// Tampilkan data mahasiswa
while ($org = $mhs->fetch_assoc()) {
    echo "<tr>
            <td>" . $org['nrp'] . "</td>
            <td>" . $org['nama'] . "</td>
            <td>Mahasiswa</td>
            <td><a class='btn' href='anggota_mhs_tambah.php?g=$id&nrp=" . $org['nrp'] . "'>
                Tambah</a></td>
          </tr>";
}

// Tampilkan data dosen
while ($row = $dsn->fetch_assoc()) {
    echo "<tr>
            <td>" . $row['npk'] . "</td>
            <td>" . $row['nama'] . "</td>
            <td>Dosen</td>
            <td><a class='btn' href='anggota_dsn_tambah.php?g=$id&npk=" . $row['npk'] . "'>
                Tambah</a></td>
          </tr>";
}
echo "</table>";
?>

</body>
</html>
