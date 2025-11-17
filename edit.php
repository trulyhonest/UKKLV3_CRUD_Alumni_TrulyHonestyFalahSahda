<?php include 'koneksi.php'; 

$id   = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM alumni WHERE id=$id"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>EDIT DATA SISWA</h2>
    <div class="edit-form">
    <form method="POST">
            <input type="hidden" name="id" value="<?=$data['id']?>">
            <input type="text" name="Nama_Lengkap" value="<?=$data['Nama_Lengkap']?>" required>
            <input type="number" name="Tahun_Lulus" value="<?=$data['Tahun_Lulus']?>" required>
            <input type="text" name="Jurusan" value="<?=$data['Jurusan']?>" required>
            <input type="text" name="Pekerjaan_Saat_Ini" value="<?=$data['Pekerjaan_Saat_Ini']?>" required>
            <input type="number" name="Nomor_Telepon" value="<?=$data['Nomor_Telepon']?>" required>
            <input type="email" name="Email" value="<?=$data['Email']?>" required>  
            <textarea name="Alamat" required> <?=$data['Alamat']?></textarea>
            <button type="submit" name="update">Update Data</button>
        </form> 
        </div>
        <?php
        if (isset($_POST['update'])) {
            $id = $_POST['id'];
            $sql = "UPDATE alumni SET 
                    Nama_Lengkap='$_POST[Nama_Lengkap]', 
                    Tahun_Lulus='$_POST[Tahun_Lulus]', 
                    Jurusan='$_POST[Jurusan]', 
                    Pekerjaan_Saat_Ini='$_POST[Pekerjaan_Saat_Ini]', 
                    Nomor_Telepon='$_POST[Nomor_Telepon]', 
                    Email='$_POST[Email]', 
                    Alamat='$_POST[Alamat]' 
                    WHERE id='$id'";
            mysqli_query($conn, $sql);
            echo "<p class='cp2'>Data berhasil diupdate. <a href='index.php'>Kembali</a></p>";
        }
        ?>
    
</body>
</html>