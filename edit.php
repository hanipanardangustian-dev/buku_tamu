<?php
include "koneksi.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// UPDATE DATA
if (isset($_POST['simpan'])) {
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $instansi  = mysqli_real_escape_string($koneksi, $_POST['instansi']);
    $no_hp     = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $keperluan = mysqli_real_escape_string($koneksi, $_POST['keperluan']);

    mysqli_query($koneksi, "UPDATE tamu SET nama='$nama', instansi='$instansi',
                            no_hp='$no_hp', keperluan='$keperluan' WHERE id=$id");
    header("Location: data.php");
    exit;
}

$hasil = mysqli_query($koneksi, "SELECT * FROM tamu WHERE id=$id");
$edit = mysqli_fetch_assoc($hasil);
if (!$edit) {
    header("Location: data.php");
    exit;
}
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
    <h2>Edit Data</h2>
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
        <a href="data.php">Batal</a>
    </form>
</div>

<p class="footer">Dibuat oleh Hanipan Ardan Gustian<br>hanipanhardangustian@gmail.com, Instagram hanipanardngus</p>

</body>
</html>
