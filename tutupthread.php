<?php
session_start();
require_once "database.php";
require_once "thread.php";

$idThread = $_GET['id'];
$usernameLogin = $_SESSION['user'];
$role = strtolower($_SESSION['role']);

$thr = new thread();
$thread = $thr->getThreadById($idThread)->fetch_assoc();

if ($thread['username_pembuat'] !== $usernameLogin) {
    die("Anda tidak punya akses menghapus thread ini");
}

$thr->tutupThread($idThread, $usernameLogin);

// BIAR BALIK KE DETAIL
$idGrup = $thread['idgrup'];
if ($role == 'dosen') {
    header("Location: detailgrup_dosen.php?id=$idGrup");
} 
else {
    header("Location: detailgrup_mhs.php?id=$idGrup");
}
exit;
