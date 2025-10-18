<?php

require_once 'koneksiMVC.php';

class pengurusBEM {
    private $koneksi;
    public $email;
    public $password;
    public $nama;
    public $NIM;
    public $jabatan;
    public $foto;
    public $angkatan;
    public $akses_CUD;

    public function __construct() {
        $this->koneksi = new koneksiMVC();
    }

    public function setAttributes($data) {
        $this->email = $data['email'] ?? '';
        $this->password = $data['password'] ?? '';
        $this->nama = $data['nama'] ?? '';
        $this->NIM = $data['NIM'] ?? '';
        $this->jabatan = $data['jabatan'] ?? '';
        $this->foto = $data['foto'] ?? '';
        $this->angkatan = $data['angkatan'] ?? 0;
        $this->akses_CUD = $data['akses_CUD'] ?? false;
    }

    public function hasCudAccess() {
        return $this->akses_CUD;
    }

    public function setJabatan($jabatan) {
        $this->jabatan = $jabatan;
        if (str_contains($jabatan, 'kepala departemen')) {
            $this->akses_CUD = true;
        }  else {
            $this->akses_CUD = false;
        }
    }

    public function insert() {
        $mysqli = $this->koneksi->mysqli;
        $query = "INSERT INTO pengguna (nama, nim, email, password, jabatan, foto, angkatan, akses_CUD) 
                  VALUES ('$this->nama', '$this->NIM', '$this->email', '$this->password', '$this->jabatan', '$this->foto', $this->angkatan, " . ($this->akses_CUD ? 1 : 0) . ")";
        return mysqli_query($mysqli, $query);
    }

    public function update($NIM) {
        $mysqli = $this->koneksi->mysqli;
        $query = "UPDATE pengguna SET nama='$this->nama', nim='$this->NIM', email='$this->email', jabatan='$this->jabatan', foto='$this->foto', angkatan=$this->angkatan, akses_CUD=" . ($this->akses_CUD ? 1 : 0) . " WHERE NIM=$NIM";
        return mysqli_query($mysqli, $query);
    }

    public function delete($NIM) {
        $mysqli = $this->koneksi->mysqli;
        $query = "DELETE FROM pengurus_bem WHERE NIM=$NIM";
        return mysqli_query($mysqli, $query);
    }

    public function getByNIM($NIM) {
        $mysqli = $this->koneksi->mysqli;
        $query = "SELECT * FROM pengurus_bem WHERE NIM=$NIM";
        $result = mysqli_query($mysqli, $query);
        return mysqli_fetch_assoc($result);
    }

    public function getAll() {
        $mysqli = $this->koneksi->mysqli;
        $query = "SELECT * FROM pengurus_bem";
        $result = mysqli_query($mysqli, $query);
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }

    public function login($email, $password) {
        $mysqli = $this->koneksi->mysqli;
        $query = "SELECT * FROM pengguna WHERE email='$email'";
        $result = mysqli_query($mysqli, $query);
        if (mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);
            if (password_verify($password, $user['password'])) {
                $this->setAttributes($user);
                return true;
            }
        }
        return false;
    }
}
?>