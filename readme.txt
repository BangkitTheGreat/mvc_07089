PENJELASAN ALUR KERJA PROGRAM (MVC)

Aplikasi ini dibangun menggunakan pola arsitektur Model-View-Controller (MVC) untuk mengelola data mahasiswa.

Alur Kerja:
1.  **Entry Point**: Semua permintaan pengguna masuk melalui `index.php`. File ini bertindak sebagai router, yang menentukan Controller dan metode mana yang harus dijalankan berdasarkan parameter URL `?action=...`.

2.  **Controller**: `MahasiswaController.php` menerima permintaan dari router.
    * Jika aksinya adalah menampilkan data (`index`), Controller meminta data ke Model.
    * Jika aksinya adalah menambah (`add`/`store`), mengubah (`edit`/`update`), atau menghapus (`delete`), Controller akan memanggil metode yang sesuai di Model dan memproses input pengguna.

3.  **Model**: `Mahasiswa.php` bertanggung jawab penuh atas interaksi dengan database. Isinya adalah fungsi-fungsi untuk mengambil (`getAll`, `getById`), menambah (`add`), mengubah (`update`), dan menghapus (`delete`) data di tabel `mahasiswa`. Model tidak tahu bagaimana data akan ditampilkan.

4.  **View**: Folder `views/` berisi file-file untuk presentasi (HTML).
    * Controller akan memanggil file View yang relevan (`mahasiswa_list.php`, `mahasiswa_add.php`, `mahasiswa_edit.php`) dan mengirimkan data yang diperoleh dari Model.
    * File View kemudian menampilkan data tersebut kepada pengguna dalam format HTML.

Pemisahan ini membuat kode menjadi lebih terstruktur, mudah dirawat, dan mudah dikembangkan.


STRUKTUR FOLDER PROYEK

/
|-- controllers/
|   |-- MahasiswaController.php
|-- models/
|   |-- Mahasiswa.php
|-- views/
|   |-- mahasiswa_list.php
|   |-- mahasiswa_add.php
|   |-- mahasiswa_edit.php
|-- config.php
|-- index.php
|-- README.txt