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
    <h2>Data alumni</h2>
    <a href="tambah.php" id="tambahdata">+ Tambah Data</a>

    <form method="GET" style="margin-bottom: 20px;">
        <input type="text" name="cari" placeholder="Cari nama lengkap / Tahun lulus / jurusan / Pekerjaan saat ini...."
        value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>">
        <button type="submit">Cari</button>
</form>

<table>
    <tr>
        <th>Id_Alumni</th>
        <th>Nama_Lengkap</th>
        <th>Tahun_Lulus</th>
        <th>Jurusan</th>
        <th>Pekerjaan_Saat_Ini</th>
        <th>Nomor_Telepon</th>
        <th>Email</th>
        <th>Alamat</th>
        <th>ubah</th>
</tr>

<?php
if (isset($_GET['cari'])){
    $cari = $_GET['cari'];
    $result = mysqli_query($conn, "SELECT * FROM alumni
    WHERE Nama_Lengkap LIKE '%$cari%'
    OR Tahun_Lulus LIkE '%$cari%'
    OR Jurusan LIkE '%$cari%'
    OR Pekerjaan_Saat_Ini LIkE '%$cari%'");
} else {
    $result = mysqli_query($conn, "SELECT * FROM alumni");
}

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
    <td>{$row['Id_Alumni']}</td>
    <td>{$row['Nama_Lengkap']}</td>
    <td>{$row['Tahun_Lulus']}</td>
    <td>{$row['Jurusan']}</td>
    <td>{$row['Pekerjaan_Saat_Ini']}</td>
    <td>{$row['Nomor_Telepon']}</td>
    <td>{$row['Email']}</td>
    <td>{$row['Alamat']}</td>
    <td>
<a href='edit.php?id={row['Id_Alumni']}'>Edit</a> 
<a href='hapus.php?id={$row['Id_Alumni']}' onclick=\"return confirm('Yakin ingin hapus?')\"Hapus</a>
</td>
</tr>";
}
?>

</body>
</html>