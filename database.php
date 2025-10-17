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


        public function closeCon() {
        if($this->con){   
            $this->con->close();
            $this->con = null;
        }
    }
    }
?>