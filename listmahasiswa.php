<?php
    require_once("database.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Data Mahasiswa</title>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>
    <?php


//------------------------------------------------tempat ku nambah paging
if (isset($_GET['cbPage'])) {
		$perpage = $_GET['cbPage'];
		}
		else {
		$perpage = 3;
		}

echo "<form method='get' action=''>";
echo"per page: ";
echo"<select name='cbPage'>";
echo "<option value='2'";
if ($perpage == 2) echo "selected";
echo">2</option>";
echo "<option value='3'";
if ($perpage == 3) echo "selected";
echo">3</option>";
echo "<option value='4'";
if ($perpage == 2) echo "selected";
echo">4</option>";
echo "<option value='5'";
if ($perpage == 2) echo "selected";
echo">5</option>";
echo "</select>";
echo "<input type='submit' name = 'submit' value='Proses'>";
echo "</form>";


//total data
		$obj = new database();
        $result = $obj->getAllDataMahasiswas();

		$totaldata = $result->num_rows;
		$totalpage = ceil($totaldata / $perpage);


if (isset($_GET['page'])) {	
		$p = $_GET['page'];
		$start = $perpage * ($p - 1);
		}
		else {
			$p =1;
		$start = 0;
		}

echo "<a href= listmahasiswa.php?page=1&cbPage=$perpage>first</a> ";
if ($p==1) {
echo "prev";
} else {
echo "<a href= listmahasiswa.php?page=".($p-1)."&cbPage=$perpage>prev</a> ";
}

for ($i = 1; $i <= $totalpage; $i++) {
			echo "<a href='listmahasiswa.php?page=$i&cbPage=$perpage'>$i</a> ";
		}
if ($p==$totalpage) {
echo "next";
} else {
echo "<a href= listmahasiswa.php?page=".($p+1)."&cbPage=$perpage>next</a> ";
}
echo "<a href= listmahasiswa.php?page=$totalpage&cbPage=$perpage>last</a> ";

//------------------------------------------------------------------------------



        $obj = new database();
        $result = $obj->getAllDataMahasiswa($start, $perpage);

        echo "<table border='1' cellpadding='5'>";
        echo "<tr>
                <th>NRP</th>
                <th>Nama</th>
                <th>Gender</th>
                <th>Tanggal Lahir</th>
                <th>Angkatan</th>
                <th>Foto</th>
                <th>Aksi</th>
              </tr>";

        while($row = $result->fetch_assoc()) {
            $nrp = $row['nrp'];
            $nama = $row['nama'];
            $gender = $row['gender'];
            $tgl = $row['tanggal_lahir'];
            $angkatan = $row['angkatan'];
            $ext = $row['foto_extention'];
            $foto = "mahasiswa/$nrp.$ext";

            echo "<tr>";
            echo "<td>$nrp</td>";
            echo "<td>$nama</td>";
            echo "<td>$gender</td>";
            echo "<td>$tgl</td>";
            echo "<td>$angkatan</td>";
            echo "<td>";
            if(!empty($ext)) {
                echo "<img src='$foto'".time()." width='60'>";
            }
            echo "</td>";
            echo "<td>
                <a href='editmahasiswa.php?nrp=$nrp'>Edit</a> | 
                <a href='hapusmahasiswa.php?nrp=$nrp'>Hapus</a></td>";
            echo "</tr>";
        }
        echo "</table>";

        $obj->closeCon();
    ?>
    <br>
    <a href="tambahmahasiswa.php">Tambah Mahasiswa</a><br><br>
    <a href="index.php">
        <button type="button">Kembali ke Dashboard</button>
    </a>
</body>
</html>