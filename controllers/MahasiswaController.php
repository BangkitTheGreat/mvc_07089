<?php
require_once 'models/Mahasiswa.php';

class MahasiswaController {
    public function index() {
        $model = new Mahasiswa();
        $data = $model->getAll();
        require 'views/mahasiswa_list.php';
    }

    public function add() {
        require 'views/mahasiswa_add.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new Mahasiswa();
            $model->add($_POST['nama'], $_POST['nim']);
            header('Location: index.php');
            exit();
        }
    }

    public function delete($id) {
        if ($id) {
            $model = new Mahasiswa();
            $model->delete($id);
        }
        header('Location: index.php');
        exit();
    }

    // --- TAMBAHKAN DUA METODE DI BAWAH INI ---

    // Menampilkan halaman form edit
    public function edit($id) {
        $model = new Mahasiswa();
        $data = $model->getById($id); // Ambil data spesifik
        require 'views/mahasiswa_edit.php'; // Tampilkan di form edit
    }

    // Memproses data dari form edit
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new Mahasiswa();
            $model->update($id, $_POST['nama'], $_POST['nim']);
            header('Location: index.php');
            exit();
        }
    }
}
?>