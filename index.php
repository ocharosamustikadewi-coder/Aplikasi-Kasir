<?php
include 'koneksi.php';
if(!isset($_SESSION['login'])){ header("Location: login.php"); exit; }

// ambil ringkasan
$prodQ = mysqli_query($koneksi,"SELECT COUNT(*) as jml, SUM(stok) as stok FROM produk");
$prod = mysqli_fetch_assoc($prodQ);
$salesQ = mysqli_query($koneksi,"SELECT COUNT(*) as jml, SUM(total) as total FROM penjualan");
$sales = mysqli_fetch_assoc($salesQ);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
  <!-- Font Awesome buat ikon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    /* === Reset dasar === */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .box {
      background: #fff;
      padding: 40px 50px;
      border-radius: 14px;
      width: 520px;
      box-shadow: 0px 10px 25px rgba(0,0,0,0.25);
      text-align: center;
    }

    .box h2 {
      margin-bottom: 20px;
      color: #333;
      font-size: 26px;
    }

    .box p {
      margin: 10px 0;
      color: #444;
      font-size: 16px;
    }

    hr {
      margin: 15px 0;
      border: none;
      height: 1px;
      background: #ddd;
    }

    /* Menu Grid */
    .menu {
      display: grid;
      grid-template-columns: 1fr 1fr; /* 2 kolom */
      gap: 15px;
      margin-top: 20px;
    }

    .menu a {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 20px;
      background: #2575fc;
      color: #fff;
      text-decoration: none;
      border-radius: 12px;
      transition: 0.3s;
      font-size: 16px;
      font-weight: bold;
    }

    .menu a i {
      font-size: 22px;
      margin-bottom: 8px;
    }

    .menu a:hover {
      background: #1b5cd8;
      transform: scale(1.05);
    }
  </style>
</head>
<body>
<div class="box">
  <h2>Dashboard</h2>
  <p>Halo, <b><?= $_SESSION['user']['username'] ?></b> (<?= $_SESSION['user']['role'] ?>)</p>
  <p>Jumlah Produk: <?= $prod['jml'] ?? 0 ?> | Total Stok: <?= $prod['stok'] ?? 0 ?></p>
  <p>Jumlah Transaksi: <?= $sales['jml'] ?? 0 ?> | Omzet: Rp <?= number_format($sales['total'] ?? 0,0,',','.') ?></p>
  <hr>

  <div class="menu">
    <a href="produk.php"><i class="fa-solid fa-box"></i>Produk</a>
    <a href="transaksi.php"><i class="fa-solid fa-cart-plus"></i>Transaksi</a>
    <a href="penjualan.php"><i class="fa-solid fa-chart-line"></i>Penjualan</a>
    <a href="pelanggan.php"><i class="fa-solid fa-users"></i>Pelanggan</a>
    <?php if($_SESSION['user']['role']=='admin'): ?>
      <a href="register.php"><i class="fa-solid fa-user-plus"></i>Register</a>
    <?php endif; ?>
    <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
  </div>
</div>
</body>
</html>