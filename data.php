<?php
include "koneksi.php";

// HAPUS DATA
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];
    mysqli_query($koneksi, "DELETE FROM tamu WHERE id=$id");
    header("Location: data.php");
    exit;
}

// TAMPILKAN DATA
$data = mysqli_query($koneksi, "SELECT * FROM tamu ORDER BY id DESC");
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
    <h2>Daftar Tamu</h2>
    <p><a class="tambah" href="index.php">+ Tambah</a></p>
    <table>
        <tr>
            <th>No</th><th>Nama</th><th>Instansi</th><th>No HP</th><th>Keperluan</th><th>Aksi</th>
        </tr>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($row['nama']); ?></td>
            <td><?php echo htmlspecialchars($row['instansi']); ?></td>
            <td><?php echo htmlspecialchars($row['no_hp']); ?></td>
            <td><?php echo htmlspecialchars($row['keperluan']); ?></td>
            <td>
                <a class="edit" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                <form method="post" action="data.php" class="form-hapus" onsubmit="return confirm('Hapus data ini?')">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <button type="submit" name="hapus" class="hapus">Hapus</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<p class="footer">Dibuat oleh Hanipan Ardan Gustian<br>hanipanhardangustian@gmail.com, Instagram hanipanardngus</p>

</body>
</html>
