<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] != 'ADMIN') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="css/dashboard_admin.css">
</head>
<body>
    <body>
    <h1>Dashboard Admin</h1>

    <a href="logout.php" class="btn">Log Out</a>

    <div class="grup">
        Data Dosen
        <a href="listdosen.php" class="btn">Kelola</a>
    </div>

    <div class="grup">
        Data Mahasiswa
        <a href="listmahasiswa.php" class="btn">Kelola</a>
    </div>
</body>

</body>
</html>

