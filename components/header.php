<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Toko</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/contohtoko/index.php"><i class="bi bi-shop"></i> TokoKu</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="/contohtoko/index.php">Dashboard</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Data Master</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-link dropdown-item" href="/contohtoko/produk/index.php">Produk</a></li>
            <li><a class="dropdown-link dropdown-item" href="/contohtoko/kategori/index.php">Kategori Produk</a></li>
            <li><a class="dropdown-link dropdown-item" href="/contohtoko/supplier/index.php">Supplier</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-link dropdown-item" href="/contohtoko/pelanggan/index.php">Pelanggan</a></li>
            <li><a class="dropdown-link dropdown-item" href="/contohtoko/karyawan/index.php">Karyawan & Jabatan</a></li>
            <li><a class="dropdown-link dropdown-item" href="/contohtoko/promo/index.php">Promo & Pembayaran</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Transaksi</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/contohtoko/transaksi/tambah.php">Kasir / Transaksi Baru</a></li>
            <li><a class="dropdown-item" href="/contohtoko/transaksi/index.php">Riwayat Penjualan</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/contohtoko/pengiriman/index.php">Pengiriman</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container pb-5">