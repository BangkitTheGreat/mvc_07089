<?php
require_once 'controllers/MahasiswaController.php';

// Buat instance dari controller
$controller = new MahasiswaController();

// Tentukan aksi yang akan diambil dari URL. Defaultnya adalah 'index'
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Tentukan id jika ada
$id = isset($_GET['id']) ? $_GET['id'] : null;

// Lakukan routing sederhana
switch ($action) {
    case 'add':
        $controller->add(); // Menampilkan form tambah
        break;
    case 'store':
        $controller->store(); // Menyimpan data baru
        break;
    case 'edit':
        $controller->edit($id); // Menampilkan form edit
        break;
    case 'update':
        $controller->update($id); // Mengupdate data
        break;
    case 'delete':
        $controller->delete($id); // Menghapus data
        break;
    default:
        $controller->index(); // Tampilan default (daftar mahasiswa)
        break;
}
?>