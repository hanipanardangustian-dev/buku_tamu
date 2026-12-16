<?php
include "koneksi.php";

// TAMBAH DATA
if (isset($_POST['simpan'])) {
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $instansi  = mysqli_real_escape_string($koneksi, $_POST['instansi']);
    $no_hp     = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $keperluan = mysqli_real_escape_string($koneksi, $_POST['keperluan']);

    mysqli_query($koneksi, "INSERT INTO tamu (nama, instansi, no_hp, keperluan)
                            VALUES ('$nama', '$instansi', '$no_hp', '$keperluan')");
    header("Location: data.php");
    exit;
}

$edit = array('nama' => '', 'instansi' => '', 'no_hp' => '', 'keperluan' => '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Buku Tamu</h1>

<div class="kotak">
    <h2>Isi Data Tamu</h2>
    <form method="post">
        <label>Nama</label>
        <input type="text" name="nama" required value="<?php echo htmlspecialchars($edit['nama']); ?>">

        <label>Asal / Instansi</label>
        <input type="text" name="instansi" required value="<?php echo htmlspecialchars($edit['instansi']); ?>">

        <label>No HP</label>
        <input type="text" name="no_hp" required value="<?php echo htmlspecialchars($edit['no_hp']); ?>">

        <label>Keperluan</label>
        <textarea name="keperluan" rows="3" required><?php echo htmlspecialchars($edit['keperluan']); ?></textarea>

        <button type="submit" name="simpan">Simpan</button>
    </form>
</div>

<p class="footer">Dibuat oleh Hanipan Ardan Gustian<br>hanipanhardangustian@gmail.com, Instagram hanipanardngus</p>

</body>
</html>
