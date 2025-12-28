<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- #region css style -->
    <style>
        body {
            font-family: Arial;
            background: #f0f0f0;
            margin: 0;
            height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 260px;
            background: white;
            border: 1px solid #ccc;
            padding: 25px;
            border-radius: 5px;
        }

        input {
            width: 242px;
            padding: 8px;
            margin-bottom: 12px;
            border-radius: 5px;
            border: 1px solid #c8b7ff;
        }

        button {
            width: 100%;
            padding: 8px;
            background: #6a4bd9;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
        }

        button:hover {
            background: #5a3cc5;
        }
    </style>
    <!-- #endregion -->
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