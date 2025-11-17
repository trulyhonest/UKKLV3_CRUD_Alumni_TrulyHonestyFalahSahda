<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>TAMBAH DATA</h2>
    <div class="input">
    <form method="POST">
        <input type="text" name="nama_lengkap" placeholder="Nama" required>
        <input type="number" name="tahun_lulus" placeholder="Tahun Lulus" required>
        <input type="text" name="jurusan" placeholder="Jurusan" required>
        <input type="text" name="pekerjaan_saat_ini" placeholder="Pekerjaan Saat Ini" required>
        <input type="number" name="nomor_telepon" placeholder="Nomor Telepon" required>
        <input type="email" name="email" placeholder="Email" required>  
        <textarea name="alamat" placeholder="Alamat"></textarea>
        <button type="submit" name="submit">Simpan</button>
    </form>
    </div>

    <?php
    if (isset($_POST['submit'])) {
        $sql = "INSERT INTO alumni (nama_lengkap, tahun_lulus, jurusan, pekerjaan_saat_ini, nomor_telepon, email, alamat)
        VALUES ('{$_POST['nama_lengkap']}', '{$_POST['tahun_lulus']}', '{$_POST['jurusan']}', '{$_POST['pekerjaan_saat_ini']}', '{$_POST['nomor_telepon']}', '{$_POST['email']}', '{$_POST['alamat']}')";
        mysqli_query($conn, $sql);
        echo " <p class='cp'><a href='index.php'>Kembali</a></p> ";
    }
    ?>
</body>
</html>