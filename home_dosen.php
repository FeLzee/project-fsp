<?php
    session_start();
    require_once("database.php");

    if (!isset($_SESSION['user'])) {
        header("location: login.php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Dosen</title>
    <style type="text/css">
        .grup {
            background: #f4f4f4;
            padding: 15px;
            margin-top: 15px;
            border-radius: 6px;
            width: 50%;
        }
        .btn {
            display: inline-block;
            background: #0066ff;
            color: white;
            padding: 10px 14px;
            border-radius: 6px;
            text-decoration: none;
            margin-right: 10px;
        }
        .btn:hover {
            background: #004ecc;
        }
    </style>
</head>
<body>
    <?php
        $username = $_SESSION['user'];
        $obj = new database();
        $grupList = $obj->getDosenGrup($username);

        $stmt = $obj->getDataLogin($username);
        $row = $stmt->fetch_assoc();

        echo "<h2>Selamat Datang, $username</h2>";
        echo "<div class='menu'>";
            echo "<a class='btn' href='tambahgrup.php'>Buat Grup</a>";
            echo "<a class='btn' href='logout.php'>Logout</a>";
        echo "</div>";

        echo "<h3>Daftar Grup</h3>";
        if ($grupList && $grupList->num_rows > 0) {
            while ($row = $grupList->fetch_assoc()) {
                echo "<div class='grup'>";
                echo "<b>" . $row['nama'] . "</b><br>";
                echo "Deskripsi: " . $row['deskripsi'] . "<br>";
                echo "Jenis: " . $row['jenis'] . "<br>";
                echo "Tanggal: " . $row['tanggal_pembentukan'] . "<br>";
                echo "Kode: " . $row['kode_pendaftaran'] . "<br><br>";
                echo "<a class='btn' href='dosen_group_detail.php?id=" . $row['idgrup'] . "'>Detail Grup</a>";
                echo "</div>";
            }
        }

    ?>
</body>
</html>
