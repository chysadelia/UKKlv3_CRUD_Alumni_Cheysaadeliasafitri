<?php
include 'koneksi.php';
$Id = $_GET['Id'];                                              
$data = mysqli_query($conn, "SELECT * FROM alumni WHERE Id=$Id");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h2>Edit Data</h2>
    <form method="POST">
            <input type="text" name="Nama_Lengkap" value="<?= $Data['Nama_Lengkap']; ?>" required>
            <input type="Number" name="Tahun_Lulus" value="<?= $Data['Tahun_Lulus']; ?>" required>
            <input type="text" name="Jurusan" value="<?= $Data['Jurusan']; ?>" required>
            <input type="text" name="Pekerjaan_Saat_Ini" value="<?= $Data['Pekerjaan_Saat_Ini']; ?>" required>
            <input type="number" name="Nomor_Telepon" value="<?= $Data['Nomor_Telepon']; ?>" required>
            <input type="email" name="Email" value="<?= $Data['Email']; ?>" required>
            <textarea name="alamat" required><?= $Data['Alamat']; ?></textarea>
            <button type="submit" name="update">Update</button>
    </form>

    <?php
    if (isset($_POST['update'])) {
        $sql = "UPDATE alumni SET 
            Nama_Lengkap='$_POST[Nama]', 
            Tahun_Lulus='$_POST[Tahun_Lulus]', 
            Jurusan='$_POST[Jurusan]', 
            Pekerjaan_Saat_Ini='$_POST[Pekerjaan_Saat_Ini]', 
            Nomor_Telepon='$_POST[Nomor_Telepon]', 
            Email='$_POST[Email]', 
            Alamat='$_POST[alamat]' 
            WHERE id=$id";
        mysqli_query($conn, $sql);
        echo "<p>Data berhasil diupdate! <a href='index.php'>Kembali</a></p>";
    }
    ?>
    
</body>

</html>