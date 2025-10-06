<?php
    session_start();

    if (!isset($_SESSION['user'])){
        header("location: login.php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <?php
        $user = $_SESSION['user'];
        echo "Welcome, $user<br>"; 
    ?>
    <a href="logout.php">Log out</a>
</body>
</html>