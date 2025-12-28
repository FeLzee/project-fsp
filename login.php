<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <?php
        require_once("database.php");
        $obj = new database();

        if (isset($_POST['login'])){
            $username = $_POST['username'];
            $password = $_POST['password'];

            $result = $obj->getDataLogin($username);

            if ($row = $result->fetch_assoc()) {
                
                if (password_verify($password, $row['password'])) {
                    $_SESSION['user'] = $row['username'];

                    if ($row['isadmin'] == 1) {
                        $_SESSION['role'] = 'ADMIN';
                        header("Location: index.php");
                    }
                    else if ($row['npk_dosen'] != null) {
                        $_SESSION['role'] = 'DOSEN';
                        header("Location: home_dosen.php");
                    }
                    else {
                        $_SESSION['role'] = 'MAHASISWA';
                        header("Location: home_mhs.php");
                    }
                } 
                else {
                    echo "Password salah!";
                }
            } 
            else {
                echo "User tidak ditemukan!";
            }
        }
    ?>

    <div class="container">
        <form method="post">
            Username: <input type="text" name="username" required><br>
            Password: <input type="password" name="password" required><br>
            <button type="submit" name="login">Login</button>
        </form>
    </div>
</body>
</html>