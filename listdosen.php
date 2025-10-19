<?php
    require_once("database.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Data Dosen</title>
</head>
<body>
    <h2>Daftar Dosen</h2>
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
        $result = $obj->getAllDataDosens();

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

echo "<a href= listdosen.php?page=1&cbPage=$perpage>first</a> ";
if ($p==1) {
echo "prev";
} else {
echo "<a href= listdosen.php?page=".($p-1)."&cbPage=$perpage>prev</a> ";
}

for ($i = 1; $i <= $totalpage; $i++) {
			echo "<a href='listdosen.php?page=$i&cbPage=$perpage'>$i</a> ";
		}
if ($p==$totalpage) {
echo "next";
} else {
echo "<a href= listdosen.php?page=".($p+1)."&cbPage=$perpage>next</a> ";
}
echo "<a href= listdosen.php?page=$totalpage&cbPage=$perpage>last</a> ";

//------------------------------------------------------------------------------


        $obj = new database();
        $result = $obj->getAllDataDosen($start, $perpage); //kasih param

        echo "<table border='1' cellpadding='5'>";
        echo "<tr>
                <th>NPK</th>
                <th>Nama</th>
                <th>Foto</th>
                <th>Aksi</th>
              </tr>";

        while($row = $result->fetch_assoc()){
            $npk = $row['npk'];
            $nama = $row['nama'];
            $ext = $row['foto_extension'];
            $foto = "dosen/$npk.$ext";

            echo "<tr>";
            echo "<td>$npk</td>";
            echo "<td>$nama</td>";
            echo "<td><img src='$foto'".time()." width='60'></td>";
            echo "<td>
                    <a href='editdosen.php?npk=$npk'>Edit</a> | 
                    <a href='hapusdosen.php?npk=$npk'>Hapus</a></td>";
            echo "</tr>";
        }
        echo "</table>";

        $obj->closeCon();
    ?>
    <br>
    <a href="tambahdosen.php">Tambah Dosen</a><br><br>
    <a href="index.php">
        <button type="button">Kembali ke Dashboard</button>
    </a>
</body>
</html>