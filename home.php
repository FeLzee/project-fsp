<?php
    session_start();
    require_once("database.php");

    if (!isset($_SESSION['user'])){
        header("location: login.php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Change Password</title>
</head>
<body>
    <?php
        $username = $_SESSION['user'];
        $obj = new database();

        if (isset($_POST['ubah'])) {
            $lama = $_POST['lama'];
            $baru = $_POST['baru'];
            $confirm = $_POST['confirm'];

            $stmt = $obj->getDataLogin($username);
            $row = $stmt->fetch_assoc();

            if (!$row) {
                echo "Data user tidak ditemukan!";
            } 
            elseif ($lama !== $row['password']) {
                echo "Password lama salah!";
            } 
            elseif ($baru !== $confirm) {
                echo "Password tidak sama dengan password baru!";
            } 
            else {
                if ($obj->updatePassword($username, $baru)) {
                    echo "Password berhasil diubah!";
                } 
                else {
                    echo "Password gagal diubah!";
                }
            }
        }
    ?>
    <form method="post">
        Password Lama: <input type="password" name="lama" required><br>
        Password Baru: <input type="password" name="baru" required><br>
        Konfirmasi Baru: <input type="password" name="confirm" required><br>
        <button type="submit" name="ubah">Ubah</button>
    </form>
    <a href="logout.php">Batal. Kembali ke Login</a>
</body>
</html>