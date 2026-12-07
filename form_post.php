
<!DOCTYPE html>
<html>
<head>
    <title>Form Data Mahasiswa POST</title>
</head>
<body>
    <h2>Form Input Mahasiswa (POST)</h2>
    <form action="proses_post.php" method="POST">
        <label>Nama Mahasiswa:</label><br>
        <input type="text" name="nama" required>
        <br><br>
        <label>NIM:</label><br>
        <input type="text" name="nim" required>
        <br><br>
        <label>Alamat:</label><br>
        <input type="text" name="alamat" required>
        <br><br>
        <label>Password:</label><br>
        <input type="text" name="password" required>
        <br><br>

        Program Studi:
        <select name="prodi">
            <option value="Sistem Informasi">Sistem Informasi</option>
            <option value="Teknik Informatika">Teknik Informatika</option>
            <option value="Manajemen">Manajemen</option>
        </select>
        <br><br>

        Jenis Kelamin:
        <input type="radio" name="gender" value="Laki-laki"> Laki-laki
        <input type="radio" name="gender" value="Perempuan"> Perempuan
        <br><br>

        Hobi:
        <input type="checkbox" name="hobi[]" value="Membaca"> Membaca
        <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga
        <input type="checkbox" name="hobi[]" value="Musik"> Musik
        <br><br>
        <button type="submit">Kirim Data</button>

    </form>
</body>
</html>