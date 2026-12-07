<?php

session_start();

require_once "koneksi.php";
require_once "auth.php";

$sql = "SELECT * FROM anggota ORDER BY id DESC; ";
$hasil = mysqli_query($koneksi, $sql);

$jumlah = mysqli_num_rows($hasil);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .kolom { background-color: #008cffc4 }
        .table { background-color: #f0f0f0 }
        td { padding: 4px 16px 4px 0; }
    </style>
</head>
<body>
    <form action="logout.php" method="POST" style="display:inline;"
    onsubmit="return confirm('Yakin ingin logout?');">
    <button type="submit">Log out</button><br>

    <table border="1" >
        <tr class="kolom">
            <th>No</th><th>No Anggota</th><th>Nama Lengkap</th><th>Email</th><th>Nomor HP</th><th>Jenis Anggota</th><th>Alamat</th><th>Aksi</th>
        </tr>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
        <tr class="table">
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($baris["no_anggota"]); ?></td>
            <td><?php echo htmlspecialchars($baris["nama_lengkap"]); ?></td>
            <td><?php echo htmlspecialchars($baris["email"]); ?></td>
            <td><?php echo htmlspecialchars($baris["no_hp"]); ?></td>
            <td><?php echo htmlspecialchars($baris["jenis_anggota"]); ?></td>
            <td><?php echo htmlspecialchars($baris["alamat"]); ?></td>
            <td>
                <a href="edit_anggota.php?id=<?= $baris["id"]; ?>">Edit /</a>

                <a href="detail.php?id=<?php echo (int) $baris["id"]; ?>">Detail</a>
                <form class="inline" action="hapus.php" method="post"
                        onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                    <input type="hidden" name="id" value="<?php echo (int) $baris["id"]; ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table> 
    <a href="form_anggota.php">isi data anggota</a>
    <?php mysqli_free_result($hasil); ?>
</body>
</html>