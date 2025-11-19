<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tambah Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Tambah Data Alumni</h2>
    <form method="POST">
        <input type="text" name="nama_lengkap" placeholder="Nama_Lengkap" required>
        <input type="number" name="tahun_lulus" placeholder="Tahum_Lulus" required>
        <input type="text" name="email" placeholder="Email" required>
        <input type="text" name="pekerjaan_saat_ini" placeholder="Pekerjaan_Saat_Ini" required>
        <input type="text" name="nomor_telepon"placeholder="Nomor_Telepon" required>
        <input type= "text" name=" Alamat" placeholder="ALamat" require>
        <select name="jurusan" required>
            <option value="">Jurusan</option>
            <option value="RPL">RPL</option>
            <option value="TKJ">TKJ</option>
            <option value="TJAT">TJAT</option>
            <option value="ANIMASI">ANIMASI</option>
</select>
<button type="submit" name="submit">simpan</button>
</form>

<?php
if (isset($_POST['submit'])){
    $Id_Alumni = $_POST ['id_alumni'];
    $Nama_Lengkap = $_POST ['nama_lengkap'];
    $Tahun_Lulus = $_POST ['tahun_lulus'];
    $Jurusan = $_POST ['jurusan'];
    $Pekerjaan_Saat_Ini = $_POST ['pekerjaan_saat_ini'];
    $Nomor_Telepon = $_POST ['nomor_telepon'];
    $Email = $_POST ['email'];
    $Alamat = $_POST ['Alamat'];

    $cek = mysqli_query($conn, "SELECT * FROM alumni WHERE Email='$Email' OR Alamat='$Alamat'");

    if (mysqli_num_rows($cek) >0) {
        echo "<p style='color:red; '>Oops! Email dan ALamat sudah terdaftar.</P>";       
    }else{
        $sql = "INSERT INTO alumni (id_Alumni, Nama_Lengkap, Tahun_Lulus, Jurusan, Pekerjaan_Saat_Ini, Nomor_Telepon, Email, Alamat)
       VALUES ('$id_alumni', '$Nama_Lengkap', '$Tahun_Lulus', '$Jurusan', '$Pekerjaan_Saat_Ini', '$Nomor_Telepon', '$Email', '$Alamat')";
       if (mysqli_query($conn, $sql)){
        echo "<p style='color:green;'>Sukses disimpan <a href='index.php'>kembali</a></p>";
       
       }else{
        echo "<p style='color:red;'>Gagal menyimpan data</p>";
       }
    }
}
    ?>
</body>
</html>