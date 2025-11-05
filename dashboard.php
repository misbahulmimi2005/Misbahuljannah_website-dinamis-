<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container my-4">
<h2 class="text-danger">dashboard Admin</h2>
<p>Selamat datang, <b><?php echo $_SESSION['username']; ?></b></p>
<ul>
    <li><a href="profil.php">Kelola Profil Sekolah</a></li>
    <li><a href="visi.php">Kelola Visi</a></li>
    <li><a href="misi.php">Kelola Misi</a></li>
    <li><a href="data_sekolah.php">Kelola Data Sekolah</a></li>
    <li><a href="struktur.php">Kelola Struktur Organisasi</a></li>
</ul>
<a href="../logout.php" class="btn btn-danger">Logout</a>
</body>
</html>
