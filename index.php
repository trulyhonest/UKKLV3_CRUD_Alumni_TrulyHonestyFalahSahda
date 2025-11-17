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
    <h2>DATA ALUMNI SMK TELKOM LAMPUNG</h2>
    <div class="container-btn">
    <a href="tambah.php" class="btn-tambah">+ Tambah Data</a>
    </div>
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Tahun Lulus</th>
            <th>Jurusan</th>
            <th>Pekerjaan Saat Ini</th>
            <th>Nomor Telepon</th>
            <th>Email</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>

        <?php
        $angka = 1;
        $result = mysqli_query($conn, "SELECT * FROM alumni");
        while ($row = mysqli_fetch_assoc($result)) {
            $no = $angka++;
            echo "<tr>
                    <td>{$no}</td>
                    <td>{$row['Nama_Lengkap']}</td>
                    <td>{$row['Tahun_Lulus']}</td>
                    <td>{$row['Jurusan']}</td>
                    <td>{$row['Pekerjaan_Saat_Ini']}</td>
                    <td>{$row['Nomor_Telepon']}</td>
                    <td>{$row['Email']}</td>
                    <td>{$row['Alamat']}</td>
                    <td>
                        <a href='edit.php?id={$row['id']}'>📝</a> |
                        <a href='hapus.php?id={$row['id']}' onclick=\"return confirm('Apakah Anda yakin ingin menghapus data ini?')\">🗑️</a>
                    </td>
                </tr>";
        }
        ?>
    </table>
</body>
</html>