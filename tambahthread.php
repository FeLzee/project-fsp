<?php
session_start();
require_once "database.php";
require_once "thread.php";

// CEK LOGIN
if (!isset($_SESSION['user'])) {
    die("Harus login");
}

// CEK GRUP
if (!isset($_GET['g'])) {
    die("Grup tidak valid");
}

$idGrup = $_GET['g'];
$username = $_SESSION['user'];

$thr = new thread();

// BUAT THREAD LANGSUNG
$thr->tambahThread($idGrup, $username);

header("Location: detailgrup_dosen.php?id=$idGrup");
exit;
