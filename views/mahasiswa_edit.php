<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h1>Edit Mahasiswa</h1>
    <form action="index.php?action=update&id=<?= $data['id']; ?>" method="post">
        <label for="nama">Nama:</label><br>
        <input type="text" id="nama" name="nama" value="<?= $data['nama']; ?>" required><br><br>
        
        <label for="nim">NIM:</label><br>
        <input type="text" id="nim" name="nim" value="<?= $data['nim']; ?>" required><br><br>
        
        <button type="submit">Update</button>
    </form>
    <br>
    <a href="index.php">Kembali ke Daftar</a>
</body>
</html>