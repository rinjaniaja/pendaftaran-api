<?php
class Siswa {

    private $conn;
    private $table_name = "siswa";

    public $id;
    public $nama;
    public $tempat_lahir;
    public $tanggal_lahir;
    public $jenis_kelamin;
    public $alamat;
    public $no_hp;
    public $asal_sekolah;

    public function __construct($db) {
        $this->conn = $db;
    }

    // =====================
    // READ ALL
    // =====================
    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // =====================
    // READ ONE
    // =====================
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$this->id]);
        return $stmt;
    }

    // =====================
    // CREATE
    // =====================
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
        (nama, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, no_hp, asal_sekolah)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            $this->nama,
            $this->tempat_lahir,
            $this->tanggal_lahir,
            $this->jenis_kelamin,
            $this->alamat,
            $this->no_hp,
            $this->asal_sekolah
        ]);
    }

    // =====================
    // UPDATE
    // =====================
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET
            nama = ?, tempat_lahir = ?, tanggal_lahir = ?, jenis_kelamin = ?,
            alamat = ?, no_hp = ?, asal_sekolah = ?
            WHERE id = ?";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            $this->nama,
            $this->tempat_lahir,
            $this->tanggal_lahir,
            $this->jenis_kelamin,
            $this->alamat,
            $this->no_hp,
            $this->asal_sekolah,
            $this->id
        ]);
    }

    // =====================
    // DELETE
    // =====================
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$this->id]);
    }
}
?>