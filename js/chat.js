function loadChat() {
    fetch("chat_load.php?id=" + ID_THREAD) // request ambil chat berdasarkan ID thread
        .then(res => res.text()) // ubah response server jadi text/HTML
        .then(data => {
            const box = document.getElementById("chatBox"); // ambil elemen chat box
            box.innerHTML = data; // nampilin chat ke halaman
            box.scrollTop = box.scrollHeight; // lgsg scroll ke pesan terbaru
        });
}

setInterval(loadChat, 2000);  // reload chat setiap 2 detik (realtime polling)
loadChat();

document.getElementById("formChat")?.addEventListener("submit", function (e) {
    e.preventDefault(); // mencegah reload halaman
    fetch("chat_kirim.php", {
        method: "POST",
        body: new FormData(this) // ambil semua input dari form
    }).then(() => {
        this.reset(); // kosongkan form setelah kirim
        loadChat(); // refresh biar keload ulang abis ngirim chat
    });
});
