<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Profil Sekolah</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container my-4">
<h2 class="text-center text-danger">Profil Sekolah</h2><hr>

<?php
$profil = mysqli_query($conn, "SELECT * FROM profil_sekolah");
while ($row = mysqli_fetch_assoc($profil)) {
    echo "<h3 class='text-danger'>{$row['judul']}</h3><p>{$row['deskripsi']}</p>";
}

$visi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM visi"));
echo "<h3 class='text-danger'>Visi</h3><p>{$visi['isi_visi']}</p>";

$misi = mysqli_query($conn, "SELECT * FROM misi");
echo "<h3 class='text-danger'>Misi</h3><ol>";
while ($m = mysqli_fetch_assoc($misi)) {
    echo "<li>{$m['isi_misi']}</li>";
}
echo "</ol>";

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM data_sekolah"));
echo "<h3 class='text-danger'>Data Sekolah</h3>";
echo "<p><strong>NPSN:</strong> {$data['npsn']}</p>";
echo "<p><strong>Status:</strong> {$data['status']}</p>";
echo "<p><strong>Akreditasi:</strong> {$data['akreditasi']}</p>";
echo "<p><strong>Alamat:</strong> {$data['alamat']}</p>";
echo "<p><strong>Kepala Sekolah:</strong> {$data['kepala_sekolah']}</p>";

$struktur = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM struktur_organisasi"));
echo "<h3 class='text-danger'>Struktur Organisasi</h3><center>";
echo "<img src='assets/{$struktur['gambar']}' width='400'><br>";
echo "<p><strong>Jumlah Siswa:</strong> {$struktur['jumlah_siswa']}+</p>";
echo "<p><strong>Pendaftar/Tahun:</strong> {$struktur['pendaftar_tahun']}+</p></center>";
?>
<hr>
<p class="text-center"><a href="login.php" class="btn btn-outline-danger">Login Admin</a></p>
</body>
</html>
