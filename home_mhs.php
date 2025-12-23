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
    <title>Home Mahasiswa</title>
    <style type="text/css">
        .grup {
            background: #f4f4f4;
            padding: 15px;
            margin-top: 15px;
            border-radius: 6px;
            width: 30%;
            display: flex; /* flexbox */
            justify-content: space-between; /* nama grup dikiri, tombol dikanan */
            align-items: center; /* biar ditengah tengah containernya */
        }
        .btn {
            display: inline-block;
            background: #6a4bd9;
            color: white;
            padding: 10px 14px;
            border-radius: 6px;
            text-decoration: none;
            margin-right: 10px;
        }
        .btn:hover {
            background: #5a3cc5;
        }
    </style>
</head>
<body>
    <?php
        $username = $_SESSION['user'];
        $obj = new database();
        $grupSaya = $obj->getMahasiswaGrup($username);
        $grupPublik = $obj->getGrupPublikBelumDiikuti($username);

        if (isset($_POST['join'])) {
            $kode = $_POST['kode'];

            $grup = $obj->getGrupByKode($kode);

            if ($grup && $grup->num_rows > 0) {
                $row = $grup->fetch_assoc();

                if ($row['jenis'] != 'Publik') {
                    echo "<script> alert('Grup bukan publik');
                                window.location.href = 'home_mhs.php';
                          </script>";
                     exit;
                }

                $idGrup = $row['idgrup'];

                if ($obj->tambahMember($idGrup, $username)) {
                    echo "<script> alert('Berhasil bergabung');
                                window.location.href = 'home_mhs.php';
                          </script>";
                } 
                else {
                    echo "<script> alert('Gagal bergabung mungkin anda sudah tergabung');
                                window.location.href = 'home_mhs.php';
                          </script>";
                }
            } 
            else {
                echo "<script> alert('Kode pendaftaran tidak valid');
                                window.location.href = 'home_mhs.php';
                          </script>";
                exit;
            }
        }

        $stmt = $obj->getDataLogin($username);
        $row = $stmt->fetch_assoc();

        echo "<h2>Selamat Datang, $username</h2>";
        echo "<div class='menu'>";
            echo "<a class='btn' href='logout.php'>Logout</a>";
        echo "</div><br>";
        echo '<form method="POST" style="display:flex; align-items:center; gap:5    px;">'; //gap->jarak
        echo 'Kode Grup: <input type="text" name="kode" placeholder="Masukkan kode grup" required>';
        echo '<button type="submit" name="join">Join</button>';
        echo '</form>';

        echo "<h3>Daftar Grup Saya</h3>";
        if ($grupSaya && $grupSaya->num_rows > 0) {
            while ($row = $grupSaya->fetch_assoc()) {
                echo "<div class='grup'>";
                echo "<b>" . $row['nama'] . "</b><br>"; 
                echo "<a class='btn' href='detailgrup_mhs.php?id=" . $row['idgrup'] . "'>Detail Grup</a>";
                echo "</div>";
            }
        }

        echo "<h3>Daftar Grup Publik</h3>";
        if ($grupPublik && $grupPublik->num_rows > 0) {
            while ($row = $grupPublik->fetch_assoc()) {
                echo "<div class='grup'>";
                echo "<b>" . $row['nama'] . "</b>";
                echo "<span> (Publik)</span>";
                echo "</div>";
            }
        } 
    ?>
</body>
</html>
