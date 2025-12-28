<?php
session_start();
require_once "thread.php";
require_once "database.php";

$idThread = $_GET['id'];
$usernameLogin = $_SESSION['user']; 

$thr = new thread();
$chats = $thr->getChatRealtime($idThread);

while ($c = $chats->fetch_assoc()):
     // Tentukan class chat
    if ($c['username_pembuat'] == $usernameLogin) {
        $chatClass = "me";
    } 
    else {
        $chatClass = "other";
    }
?>
<div class="chat <?= $chatClass ?>">
    <div class="author"><?= $c['username_pembuat'] ?></div>
    <div class="bubble"><?= $c['isi'] ?></div>
    <div class="time"><?= $c['tanggal_pembuatan'] ?></div>
</div>
<?php endwhile; ?>
