<?php
    require_once("koneksi.php");

    class database extends koneksi{
        public function __construct(){
            parent::__construct(); //MEMANGGIL CONSTRUCTOR KONEKSI
        }

        public function getDataLogin($username) {
            $sql = "SELECT * FROM akun WHERE username = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result;
        }

        public function updatePassword($username, $newPassword) {
            $sql = "UPDATE akun SET password = ? WHERE username = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("ss", $newPassword, $username);
            $result = $stmt->execute();
            return $result;
        }

        public function getAllDataDosen($starter, $limiter){
            $sql = "SELECT * FROM dosen limit ?, ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("ii", $starter, $limiter);
            $stmt->execute();
            $result = $stmt->get_result();

            return $result;
        }
        public function getAllDataDosens(){
            $sql = "SELECT * FROM dosen";
            $stmt = $this->con->prepare($sql);
            $stmt->execute();
            $result = $stmt->get_result();

            return $result;
        }

        public function getDataDosen($npk) {
            $sql = "SELECT * FROM dosen WHERE npk = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("s", $npk);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result;
        }

        public function tambahDataDosen($npk, $nama, $ext) {
            $sql = "INSERT INTO dosen(npk, nama, foto_extension) VALUES(?,?,?)";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("sss", $npk, $nama, $ext);
            $stmt->execute();
            return $stmt;
        }

        public function tambahAkunDosen($hash, $npk) {
            $sql = "INSERT INTO akun (username, password, npk_dosen, isadmin) VALUES (?,?,?,0)";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("sss", $npk, $hash, $npk);
            $stmt->execute();
            return $stmt;
        }

        public function editDataDosen($npk, $nama, $ext = null) {
            if ($ext !== null) {
                $sql = "UPDATE dosen SET nama = ?, foto_extension = ? WHERE npk = ?";
                $stmt = $this->con->prepare($sql);
                $stmt->bind_param("sss", $nama, $ext, $npk);
            } 
            else {
                $sql = "UPDATE dosen SET nama = ? WHERE npk = ?";
                $stmt = $this->con->prepare($sql);
                $stmt->bind_param("ss", $nama, $npk);
            }
            $stmt->execute();
            return $stmt;
        }

        public function hapusDataDosen($npk) {
            $sql = "DELETE FROM dosen WHERE npk = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("s", $npk);
            $stmt->execute();
            return $stmt;
        }

        public function hapusAkunDosen($npk) {
            $sql = "DELETE FROM akun WHERE npk_dosen = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("s", $npk);
            $stmt->execute();
            return $stmt;
        }

        public function getAllDataMahasiswa($starter, $limiter){
            $sql = "SELECT * FROM mahasiswa limit ?, ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("ii", $starter, $limiter);
            $stmt->execute();
            $result = $stmt->get_result();

            return $result;
        }

        public function getAllDataMahasiswas(){
            $sql = "SELECT * FROM mahasiswa";
            $stmt = $this->con->prepare($sql);
            $stmt->execute();
            $result = $stmt->get_result();

            return $result;
        }


        public function getDataMahasiswa($nrp) {
            $sql = "SELECT * FROM mahasiswa WHERE nrp = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("s", $nrp);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result;
        }

        public function tambahDataMahasiswa($nrp, $nama, $gender, $tgl, $angkatan, $ext) {
            $sql = "INSERT INTO mahasiswa(nrp, nama, gender, tanggal_lahir, angkatan, foto_extention) VALUES(?,?,?,?,?,?)";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("ssssss", $nrp, $nama, $gender, $tgl, $angkatan, $ext);
            $stmt->execute();
            return $stmt;
        }

        public function tambahAkunMahasiswa($username, $hash, $nrp) {
            $sql = "INSERT INTO akun (username, password, nrp_mahasiswa, isadmin) VALUES (?,?,?,0)";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("sss", $username, $hash, $nrp);
            $stmt->execute();
            return $stmt;
        }

        public function editDataMahasiswa($nrp, $nama, $gender, $tgl, $angkatan, $ext = null) {
            if ($ext !== null) {
                $sql = "UPDATE mahasiswa SET nama = ?, gender = ?, tanggal_lahir = ?, 
                        angkatan = ?, foto_extention = ? WHERE nrp = ?";
                $stmt = $this->con->prepare($sql);
                $stmt->bind_param("ssssss", $nama, $gender, $tgl, $angkatan, $ext, $nrp);
            } 
            else {
                $sql = "UPDATE mahasiswa SET nama = ?, gender = ?, tanggal_lahir = ?, 
                        angkatan = ? WHERE nrp = ?";
                $stmt = $this->con->prepare($sql);
                $stmt->bind_param("sssss", $nama, $gender, $tgl, $angkatan, $nrp);
            }
            $stmt->execute();
            return $stmt;
        }

        public function hapusDataMahasiswa($nrp) {
            $sql = "DELETE FROM mahasiswa WHERE nrp = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("s", $nrp);
            $stmt->execute();
            return $stmt;
        }

        public function hapusAkunMahasiswa($nrp) {
            $sql = "DELETE FROM akun WHERE nrp_mahasiswa = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("s", $nrp);
            $stmt->execute();
            return $stmt;
        }

        public function generateKodeGrup() {
            do {
                // Generate kode 6 karakter
                $kode = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890"), 0, 6);

                // Cek apakah kode sudah ada
                $sql = "SELECT kode_pendaftaran FROM grup WHERE kode_pendaftaran = ?";
                $stmt = $this->con->prepare($sql);
                $stmt->bind_param("s", $kode);
                $stmt->execute();
                $stmt->store_result();

                $sudahada = $stmt->num_rows > 0;
            } 
            while ($sudahada);

            return $kode;
        }

        public function tambahGrup($nama, $deskripsi, $jenis, $username) {
            $sql = "INSERT INTO grup (username_pembuat, nama, deskripsi, tanggal_pembentukan, jenis, kode_pendaftaran)
                VALUES (?,?,?,?,?,?)";

            $tanggal = date("Y-m-d H:i:s");
            $kode = $this->generateKodeGrup();

            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("ssssss", $username, $nama, $deskripsi, $tanggal, $jenis, $kode);
            $stmt->execute();
            if ($stmt) {
                return $kode;
            } 
            else {
                return false;
            }
        }

        public function getGrupPublikBelumDiikuti($username)
        {
            $sql = "SELECT * FROM grup WHERE jenis = 'Publik'
                    AND idgrup NOT IN (SELECT idgrup FROM member_grup WHERE username=?)";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result;
        }

        public function getDosenGrup($username) {
            $sql = "SELECT DISTINCT g.* FROM grup g
                    LEFT JOIN member_grup m ON g.idgrup = m.idgrup
                    WHERE g.username_pembuat = ? OR m.username = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("ss", $username, $username);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result;
        }

        public function getMahasiswaGrup($username) {
            $sql = "SELECT g.idgrup, g.nama FROM grup g
                    JOIN member_grup m ON g.idgrup = m.idgrup
                    WHERE m.username = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result;
        }

        public function getGrupById($id) {
            $sql = "SELECT * FROM grup WHERE idgrup=?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            return $result;
        }

        public function getGrupByKode($kode) {
            $sql = "SELECT * FROM grup WHERE kode_pendaftaran = ?";
            $stmt = $this->con->prepare($sql);
             if (!$stmt) {
        die("Prepare failed: " . $this->con->error); // akan kasih tahu kenapa prepare gagal
    }
            $stmt->bind_param("s", $kode); 
            $stmt->execute();
            $result = $stmt->get_result();
            $stmt->close();
            return $result;
        }

        public function getMemberByGrup($id) {
            $sql = "SELECT * FROM member_grup WHERE idgrup=?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result;
        }

        public function getEventByGrup($id) {
            $sql = "SELECT * FROM event WHERE idgrup=?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result;
        }

        public function cariMahasiswa($key) {
            $key = "%".$key."%";
            $sql = "SELECT nrp, nama FROM mahasiswa WHERE nama LIKE ? OR nrp LIKE ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("ss", $key, $key);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result;
        }

        public function cariDosen($key) {
            $key = "%".$key."%";
            $sql = "SELECT npk, nama FROM dosen WHERE nama LIKE ? OR npk LIKE ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("ss", $key, $key);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result;
        }


        public function tambahMember($grup_id, $uname) {
            $sql = "INSERT INTO member_grup (idgrup, username) VALUES (?,?)";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("is", $grup_id, $uname);
            $result = $stmt->execute();
            return $result;
        }

        public function hapusMember($idGrup, $username) {
            $sql = "DELETE FROM member_grup WHERE idgrup = ? AND username = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("is", $idGrup, $username);
            $stmt->execute();
            $result = $stmt->affected_rows; 
            return $result > 0;
        }

        public function cekPembuat($idGrup, $username) {
            $sql = "SELECT idgrup FROM grup WHERE idgrup = ? AND username_pembuat = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("is", $idGrup, $username);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->num_rows > 0;
        }

        public function tambahEvent($idGrup, $judul, $tanggal, $keterangan, $jenis, $poster)
        {
            $slug = strtolower(str_replace(" ", "-", $judul));

            // ambil ekstensi poster
            $ext = null;
            if ($poster['name'] != "") {
                $ext = strtolower(pathinfo($poster['name'], PATHINFO_EXTENSION));
            }

            $sql = "INSERT INTO event (idgrup, judul, `judul-slug`, tanggal, keterangan, jenis, poster_extension)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";

            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("issssss", $idGrup, $judul, $slug, $tanggal, 
                        $keterangan, $jenis, $ext);
            $result = $stmt->execute();
            if ($result) {
                $newId = $stmt->insert_id;

                if ($ext !== null) {
                    $target = "event/" . $newId . "." . $ext;
                    move_uploaded_file($poster['tmp_name'], $target);
                }
                return true;
            }
            return false;
        }

        public function getEventById($idEvent) {
            $sql = "SELECT * FROM event WHERE idevent=?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("i", $idEvent);
            $stmt->execute();
            $result = $stmt->get_result();
            $row =$result->fetch_assoc();
            return $row;
        }


        public function editEvent($idEvent, $judul, $tanggal, $keterangan, $jenis, $poster)
        {
            $sql1 = "SELECT poster_extension FROM event WHERE idevent=?";
            $stmt1 = $this->con->prepare($sql1);
            $stmt1->bind_param("i", $idEvent);
            $stmt1->execute();
            $dataLama = $stmt1->get_result()->fetch_assoc();

            $posterLamaExt = $dataLama['poster_extension'];
            $posterBaruExt = $posterLamaExt;

            // Klo upload poster baru
            if(!empty($poster['name'])) {
                $ext = strtolower(pathinfo($poster['name'], PATHINFO_EXTENSION));

                // Cek jpg jpeg png (dpt dari stackoverflow)
                if(in_array($ext, ['jpg','jpeg','png'])) {
                    $posterBaruExt = $ext;
                    $fileBaru = "event/" . $idEvent . "." . $posterBaruExt;

                    if(move_uploaded_file($poster['tmp_name'], $fileBaru)) {
                        // Hapus file lama jika berbeda
                        $fileLama = "event/" . $idEvent . "." . $posterLamaExt;
                        if(file_exists($fileLama) && $fileLama != $fileBaru) {
                            unlink($fileLama);
                        }
                    } 
                }
            }

            // UPDATE
            $sql2 = "UPDATE event SET judul=?, tanggal=?, keterangan=?, jenis=?, poster_extension=? 
                        WHERE idevent=?";
            $stmt2 = $this->con->prepare($sql2);
            $stmt2->bind_param("sssssi", $judul, $tanggal, $keterangan, $jenis, 
                        $posterBaruExt, $idEvent);
            $result2 = $stmt2->execute();
            return $result2;
        }

        public function hapusEvent($idEvent)
        {
            $sql = "SELECT poster_extension FROM event WHERE idevent=?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("i", $idEvent);
            $stmt->execute();
            $result = $stmt->get_result();
            $data = $result->fetch_assoc();

            $posterExt = $data['poster_extension']; 

            if (!empty($posterExt)) {
                $filePath = "event/" . $idEvent . "." . $posterExt;

                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            //HAPUS EVENT
            $sql2 = "DELETE FROM event WHERE idevent=?";
            $stmt2 = $this->con->prepare($sql2);
            $stmt2->bind_param("i", $idEvent);
            return $stmt2->execute();
        }


        public function closeCon() {
        if($this->con){   
            $this->con->close();
            $this->con = null;
        }
    }
    }
?>