<?php
require_once 'config.php';

class Mahasiswa {
    public function getAll() {
        global $conn;
        $sql = "SELECT * FROM mahasiswa01 ORDER BY id DESC";
        $result = $conn->query($sql);
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function add($nama, $nim) {
        global $conn;
        $sql = "INSERT INTO mahasiswa01 (nama, nim) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $nama, $nim);
        $stmt->execute();
        $stmt->close();
    }

    public function delete($id) {
        global $conn;
        $sql = "DELETE FROM mahasiswa01 WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    // --- TAMBAHKAN DUA METODE DI BAWAH INI ---

    // Mengambil satu baris data berdasarkan ID
    public function getById($id) {
        global $conn;
        $sql = "SELECT * FROM mahasiswa01 WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row;
    }

    // Mengupdate data berdasarkan ID
    public function update($id, $nama, $nim) {
        global $conn;
        $sql = "UPDATE mahasiswa01 SET nama = ?, nim = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $nama, $nim, $id);
        $stmt->execute();
        $stmt->close();
    }
}
?>