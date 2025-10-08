<?php
include 'koneksi.php';
if(!isset($_SESSION['login'])){ header("Location: login.php"); exit; }

// --- DETAIL PENJUALAN ---
if(isset($_GET['lihat'])){
  $id = (int)$_GET['lihat'];
  $h = mysqli_query($koneksi,"SELECT pj.*, pl.nama AS nama_pelanggan, u.username AS nama_petugas
                              FROM penjualan pj
                              LEFT JOIN pelanggan pl ON pj.pelanggan_id = pl.id
                              JOIN users u ON pj.user_id = u.id
                              WHERE pj.id=$id");
  $penj = mysqli_fetch_assoc($h);

  $d = mysqli_query($koneksi,"SELECT pd.*, p.nama 
                              FROM penjualan_detail pd 
                              JOIN produk p ON pd.produk_id=p.id 
                              WHERE penjualan_id=$id");
  ?>
  <!doctype html>
  <html>
  <head>
    <meta charset="utf-8">
    <title>Detail Penjualan</title>
    <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      margin: 0;
      padding: 0;
      color: #333;
    }

    .box {
      width: 700px;   /* ✅ pindahkan dari inline style */
      margin: 30px auto;
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2c3e50;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    table th, table td {
      padding: 10px;
      border: 1px solid #ddd;
      text-align: center;
    }

    table th {
      background: #3498db;
      color: #fff;
    }

    table tr:nth-child(even) {
      background: #f9f9f9;
    }

    table tr:hover {
      background: #eef;
    }

    a {
      color: #3498db;
      text-decoration: none;
      font-weight: bold;
    }

    a:hover {
      text-decoration: underline;
    }

    p {
      margin-top: 15px;
      text-align: center;
    }

    strong {
      color: #2c3e50;
    }
    </style>
  </head>
  <body>
  <div class="box" style="max-width:700px">
    <h2>Invoice <?= $penj['invoice_no'] ?></h2>
    <p><strong>Tanggal:</strong> <?= $penj['created_at'] ?></p>
    <p><strong>Pelanggan:</strong> <?= $penj['nama_pelanggan'] ?: '(Pelanggan terhapus)' ?></p>
    <p><strong>Petugas/Admin:</strong> <?= $penj['nama_petugas'] ?></p>

    <table border="1" width="100%" cellpadding="5" style="margin-top:15px">
      <tr style="background:linear-gradient(135deg,#6a11cb,#2575fc);color:#fff;">
        <th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th>
      </tr>
      <?php while($r=mysqli_fetch_assoc($d)): ?>
        <tr>
          <td><?= $r['nama'] ?></td>
          <td><?= $r['qty'] ?></td>
          <td>Rp <?= number_format($r['harga'],0,',','.') ?></td>
          <td>Rp <?= number_format($r['subtotal'],0,',','.') ?></td>
        </tr>
      <?php endwhile; ?>
    </table>

    <p style="margin-top:15px"><strong>Diskon:</strong> <?= number_format($penj['diskon'],2) ?>%</p>
    <p><strong>Total Bayar:</strong> Rp <?= number_format($penj['total_bayar'],0,',','.') ?></p>
    <p><a href="penjualan.php">⬅ Kembali</a></p>
  </div>
  </body>
  </html>
  <?php exit;
}

// --- DAFTAR PENJUALAN ---
$rows = mysqli_query($koneksi,"SELECT pj.*, pl.nama AS nama_pelanggan, u.username AS nama_petugas
                               FROM penjualan pj
                               LEFT JOIN pelanggan pl ON pj.pelanggan_id = pl.id
                               JOIN users u ON pj.user_id = u.id
                               ORDER BY pj.id DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Laporan Penjualan</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 0;
    }

    .box {
      width: 900px;   /* ✅ ganti inline style jadi CSS */
      margin: 30px auto;
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    table th, table td {
      padding: 10px;
      border: 1px solid #ddd;
      text-align: center;
    }

    table th {
      background: #3498db;
      color: #fff;
    }

    table tr:nth-child(even) {
      background: #f9f9f9;
    }

    table tr:hover {
      background: #eef;
    }

    a {
      color: #3498db;
      text-decoration: none;
      font-weight: bold;
    }

    a:hover {
      text-decoration: underline;
    }

    p {
      text-align: center;
      margin-top: 15px;
    }
  </style>
</head>
<body>
<div class="box" style="max-width:950px; overflow-x:auto;">
  <h2>Laporan Penjualan</h2>
  <table>
    <thead>
      <tr style="background:linear-gradient(135deg,#6a11cb,#2575fc);color:#fff;">
        <th>ID</th>
        <th>Invoice</th>
        <th>Tanggal</th>
        <th>Pelanggan</th>
        <th>Petugas</th>
        <th>Diskon</th>
        <th>Total Bayar</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
    <?php while($r=mysqli_fetch_assoc($rows)): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= $r['invoice_no'] ?></td>
        <td><?= $r['created_at'] ?></td>
        <td><?= $r['nama_pelanggan'] ?: '(Pelanggan terhapus)' ?></td>
        <td><?= $r['nama_petugas'] ?></td>
        <td><?= number_format($r['diskon'],2) ?>%</td>
        <td>Rp <?= number_format($r['total_bayar'],0,',','.') ?></td>
        <td>
          <a href="penjualan.php?lihat=<?= $r['id'] ?>">Lihat</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  <p style="margin-top:20px;text-align:center;">
    <a href="index.php">⬅ Kembali ke Dashboard</a>
  </p>
</div>
</body>
</html>