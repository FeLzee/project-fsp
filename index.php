<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
</head>
<body>
    <h1>Dashboard Admin</h1>
    <p>Selamat datang di Grouping System</p>
    
    <ul>
        <li><a href="listdosen.php">Data Dosen</a></li>
        <li><a href="listmahasiswa.php">Data Mahasiswa</a></li>
    </ul>
    <br>
    <a href="logout.php">
        <button type="button">Log Out</button>
    </a>
</body>
</html>
