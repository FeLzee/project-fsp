<?php
session_start();
require_once "thread.php";

$idThread = $_POST['id_thread'];
$isi = $_POST['pesan'];
$username = $_SESSION['user'];

$thr = new thread();
$thr->kirimChat($idThread, $username, $isi);