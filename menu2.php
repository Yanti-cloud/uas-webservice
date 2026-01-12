<?php
	session_start();
	if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
		header("Location: login.php");
		exit;
	}
?>
<!DOCTYPE html>
<html lang="en" style="height: 100%;">
<head>
	<title>ToCool Water Pekalongan</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="bootstrap/bootstrap.min.css">
	<script src="bootstrap/jquery-3.7.1.slim.min.js"></script>
	<script src="bootstrap/bootstrap.bundle.min.js"></script>
</head>
<body style="background-image: url('img/bgshowcase.png'); height: 100%;">
	<div class="container" style="background-color: white; min-height: 100%;">
		<br>
		<img src="img/gallon.png" class="float-left" width="80px">
		<h1>ToCool Water Pekalongan</h1>
		<p>Air Galon Andalan Warga Pekalongan</p>

		<nav class="navbar navbar-expand-sm bg-light">
			<ul class="navbar-nav">
				<li class="nav-item">
					<a class="nav-link" href="beranda.php">Beranda</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="keranjang.php">Keranjang</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="riwayat.php">Riwayat Pesanan</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="profil.php">Profil</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="logout.php">Logout</a>
				</li>
			</ul>
		</nav>
		<br>

		<?php if (isset($_GET['keranjang'])): ?>
			<div class="alert alert-success alert-dismissible text-center">
				<button type="button" class="close" data-dismiss="alert">&times;</button>
				Produk Berhasil Ditambahkan ke Keranjang
			</div>
		<?php endif; ?>
		<?php if (isset($_GET['pesan'])): ?>
			<div class="alert alert-success alert-dismissible text-center">
				<button type="button" class="close" data-dismiss="alert">&times;</button>
				Pesanan Berhasil Dikirim
			</div>
		<?php endif; ?>
		<?php if (isset($_GET['profil'])): ?>
			<div class="alert alert-success alert-dismissible text-center">
				<button type="button" class="close" data-dismiss="alert">&times;</button>
				Profil Berhasil Diubah
			</div>
		<?php endif; ?>
		<?php if (isset($_GET['hapus'])): ?>
			<div class="alert alert-danger alert-dismissible text-center">
				<button type="button" class="close" data-dismiss="alert">&times;</button>
				Data Berhasil Dihapus
			</div>
		<?php endif; ?>