<?php
session_start();
require_once "database.php";
require_once "thread.php";

$idThread = $_GET['id'];
$idGrup   = $_GET['g'];
$usernameLogin = $_SESSION['user']['username'];

$thr = new thread();
$thread = $thr->getThreadById($idThread)->fetch_assoc();

// VALIDASI PEMBUAT THREAD
if ($thread['username_pembuat'] !== $usernameLogin) {
    die("Anda tidak punya akses menghapus thread ini");
}

// HAPUS
$thr->hapusThread($idThread);

header("Location: detailgrup_dosen.php?id=$idGrup");
exit;
