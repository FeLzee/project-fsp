<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <?php
        require_once("database.php");
        $obj = new database();

        if (isset($_POST['login'])){
            $username = $_POST['username'];
            $password = $_POST['password'];

            $result = $obj->getDataLogin($username);

            if ($row = $result->fetch_assoc()){
                $hash_password = $row['password'];
                $is_sesuai = password_verify($password, $hash_password);

                if ($is_sesuai){
                    $_SESSION['user'] = $row['username'];

                    if ($row['isadmin'] == 1) {
                        header("Location: index.php");
                    } 
                    else {
                        header("Location: home.php");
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

    <form method="post">
        Username: <input type="text" name="username" required><br>
        Password: <input type="password" name="password" required><br>
        <input type="submit" name="login" value="Login">
    </form>
</body>
</html>