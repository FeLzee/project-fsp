<?php
session_start();
require_once "database.php";
require_once "thread.php";

$idThread = $_GET['id'];
$thr = new thread();

// ambil data thread
$resThread = $thr->getThreadById($idThread);
$thread = $resThread->fetch_assoc();

$backUrl = "";
$role = strtolower($_SESSION['role']); 

if ($role == 'dosen') {
    $backUrl = "detailgrup_dosen.php?id=" . $thread['idgrup'];
} else {
    $backUrl = "detailgrup_mhs.php?id=" . $thread['idgrup'];
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Chat Thread</title>
    <link rel="stylesheet" href="css/chat.css">
</head>
<body>

<div class="header-thread">
    <h2>Thread #<?= $thread['idthread'] ?></h2>

    <a class="back" href="<?= $backUrl ?>">← Back</a>
</div>
<p>Status: <?= $thread['status'] ?></p>
<hr>

<!-- CHAT REALTIME MASUK DICHATBOX -->
<div id="chatBox"></div>

<hr>

<?php 
if (strtoupper($thread['status']) == 'OPEN') { 
?>
    <form id="formChat">
        <input type="hidden" name="id_thread" value="<?= $idThread ?>">
        <textarea name="pesan" required></textarea><br>
        <button type="submit">Kirim</button>
    </form>
<?php
} 
else {
    echo "<p><i>Thread sudah ditutup</i></p>";
}
?>


<script>
    const ID_THREAD = <?= $idThread ?>;
</script>

<script src="js/chat.js"></script>

</body>
</html>
