<?php
include 'koneksi.php';
if(!isset($_SESSION['login'])){ header("Location: login.php"); exit; }

// siapkan keranjang di session
if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// simpan pilihan pelanggan ke session
if(isset($_POST['pelanggan_id'])){
    $_SESSION['pelanggan_id'] = $_POST['pelanggan_id'];
}

// tambah produk ke keranjang
$msg = '';
if(isset($_POST['add_cart'])){
    if(empty($_SESSION['pelanggan_id'])){
        $msg = "Pilih pelanggan terlebih dahulu!";
    } else {
        $id = (int)$_POST['produk_id'];
        $qty = (int)$_POST['qty'];
        $q = mysqli_query($koneksi,"SELECT * FROM produk WHERE id=$id AND status='aktif'");
        $p = mysqli_fetch_assoc($q);
        if($p && $qty > 0 && $qty <= $p['stok']){
            $_SESSION['cart'][] = [
                'id'=>$p['id'],
                'nama'=>$p['nama'],
                'harga'=>$p['harga'],
                'qty'=>$qty,
                'subtotal'=>$p['harga']*$qty
            ];
        } else {
            $msg = "Stok tidak mencukupi atau produk tidak valid.";
        }
    }
}

// hapus item dari keranjang
if(isset($_GET['hapus'])){
    $index = $_GET['hapus'];
    if(isset($_SESSION['cart'][$index])) unset($_SESSION['cart'][$index]);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header("Location: transaksi.php"); exit;
}

// simpan transaksi
if(isset($_POST['simpan'])){
    if(count($_SESSION['cart'])==0){
        $msg="Keranjang kosong!";
    } elseif(empty($_SESSION['pelanggan_id'])){
        $msg="Pilih pelanggan terlebih dahulu!";
    } else {
        $invoice = "INV".time();
        $total = array_sum(array_column($_SESSION['cart'],'subtotal'));
        $pelanggan_id = (int)$_SESSION['pelanggan_id'];
        $user_id = $_SESSION['user']['id']; 

        // === Perhitungan Diskon Otomatis ===
        if ($total >= 100000) {
            $kelipatan = floor($total / 100000);
            $diskon = 10 + (($kelipatan - 1) * 5);
            if ($diskon > 30) $diskon = 30;
        } else {
            $diskon = 0;
        }

        $total_bayar = $total - ($total * ($diskon / 100));

        // === Simpan ke tabel penjualan ===
        mysqli_query($koneksi,"
            INSERT INTO penjualan(invoice_no, pelanggan_id, user_id, total, diskon, total_bayar) 
            VALUES('$invoice', $pelanggan_id, $user_id, $total, $diskon, $total_bayar)
        ");

        $pid = mysqli_insert_id($koneksi);

        // simpan detail
        foreach($_SESSION['cart'] as $c){
            mysqli_query($koneksi,"
                INSERT INTO penjualan_detail(penjualan_id, produk_id, qty, harga, subtotal)
                VALUES($pid, {$c['id']}, {$c['qty']}, {$c['harga']}, {$c['subtotal']})
            ");
            mysqli_query($koneksi,"UPDATE produk SET stok=stok-{$c['qty']} WHERE id={$c['id']}");
        }

        $_SESSION['cart'] = [];
        unset($_SESSION['pelanggan_id']);
        header("Location: penjualan.php?lihat=$pid"); exit;
    }
}

// ambil produk aktif
$produk = mysqli_query($koneksi,"SELECT * FROM produk WHERE stok>0 AND status='aktif' ORDER BY nama");
// ambil pelanggan
$pelanggan = mysqli_query($koneksi,"SELECT * FROM pelanggan WHERE is_deleted=0 ORDER BY nama");

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Transaksi</title>
  <style>
    /* === Global Style === */
    body {
      font-family: Arial, sans-serif;
      background:linear-gradient(135deg, #6a11cb, #2575fc);
      margin: 0;
      padding: 0;
      color: #333;
    }

    .box {
      max-width: 900px;
      margin: 30px auto;
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    h2, h3 {
      text-align: center;
      margin-bottom: 20px;
      color: #2c3e50;
    }

    /* === Form Styling === */
    form {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      align-items: center;
    }

    form label {
      flex: 1 1 100%;
      font-weight: bold;
      margin-top: 5px;
    }

    form input, form select {
      flex: 1 1 calc(50% - 10px);
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    form input[readonly] {
      background: #f1f1f1;
    }

    form button {
      padding: 10px 15px;
      background: #3498db;
      border: none;
      color: #fff;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }

    form button:hover {
      background: #2980b9;
    }

    /* === Error Message === */
    .error {
      background: #e74c3c;
      color: #fff;
      padding: 8px;
      margin-bottom: 15px;
      border-radius: 6px;
      text-align: center;
      font-weight: bold;
    }

    /* === Table Styling === */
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

    /* === Action Links === */
    a {
      color: #3498db;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }

    button[name="simpan"] {
      width: 100%;
      background: #27ae60;
    }

    button[name="simpan"]:hover {
      background: #1e8449;
    }

    p a {
      display: inline-block;
      margin-top: 10px;
      color: #555;
    }
  </style>
</head>
<body>
<div class="box">
<h2>Transaksi Baru</h2>

<?php if($msg) echo "<p class='error'>$msg</p>"; ?>

<form method="post" style="margin-bottom:20px">
  <!-- Info Petugas -->
  <label>Petugas/Admin</label>
  <input type="text" value="<?= $_SESSION['user']['username'] ?>" readonly>

  <!-- Pilih pelanggan -->
  <label>Pelanggan</label>
  <select name="pelanggan_id" required onchange="this.form.submit()">
    <option value="">--Pilih Pelanggan--</option>
    <?php while($pl=mysqli_fetch_assoc($pelanggan)): ?>
      <option value="<?= $pl['id'] ?>" <?= (($_SESSION['pelanggan_id']??'')==$pl['id'])?'selected':'' ?>>
        <?= $pl['nama'] ?> (<?= $pl['telepon'] ?>)
      </option>
    <?php endwhile; ?>
  </select>
  <noscript><button type="submit">Pilih</button></noscript>

  <!-- Pilih produk -->
  <label>Produk</label>
  <select name="produk_id" required>
    <option value="">--Pilih Produk--</option>
    <?php while($p=mysqli_fetch_assoc($produk)): ?>
      <option value="<?= $p['id'] ?>">
        <?= $p['nama'] ?> - Rp <?= number_format($p['harga'],0,',','.') ?> (Stok:<?= $p['stok'] ?>)
      </option>
    <?php endwhile; ?>
  </select>

  <label>Qty</label>
  <input type="number" name="qty" required min="1">
  <button type="submit" name="add_cart">+ Tambah ke Keranjang</button>
</form>

<!-- Keranjang -->
<h3>Keranjang</h3>
<table>
  <tr>
    <th>No</th><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th><th>Aksi</th>
  </tr>
  <?php if(count($_SESSION['cart'])==0): ?>
    <tr><td colspan="6" align="center">Belum ada item</td></tr>
  <?php else: ?>
    <?php $no=1; $grand=0; foreach($_SESSION['cart'] as $i=>$c): $grand+=$c['subtotal']; ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $c['nama'] ?></td>
        <td><?= $c['qty'] ?></td>
        <td>Rp <?= number_format($c['harga'],0,',','.') ?></td>
        <td>Rp <?= number_format($c['subtotal'],0,',','.') ?></td>
        <td><a href="transaksi.php?hapus=<?= $i ?>">Hapus</a></td>
      </tr>
    <?php endforeach; ?>
    <tr>
      <th colspan="4" style="text-align:right">Total</th>
      <th colspan="2">Rp <?= number_format($grand,0,',','.') ?></th>
    </tr>

    <?php
      // tampilkan estimasi diskon sebelum disimpan
      if ($grand >= 100000) {
          $kelipatan = floor($grand / 100000);
          $diskon = 10 + (($kelipatan - 1) * 5);
          if ($diskon > 30) $diskon = 30;
          $potongan = $grand * ($diskon / 100);
          $total_akhir = $grand - $potongan;
          echo "<tr><th colspan='4' style='text-align:right'>Diskon ($diskon%)</th><th colspan='2'>- Rp ".number_format($potongan,0,',','.')."</th></tr>";
          echo "<tr><th colspan='4' style='text-align:right'>Total Bayar</th><th colspan='2'>Rp ".number_format($total_akhir,0,',','.')."</th></tr>";
      }
    ?>
  <?php endif; ?>
</table>

<form method="post" style="margin-top:20px">
  <button type="submit" name="simpan">Simpan Transaksi</button>
</form>

<p style="margin-top:15px"><a href="index.php">Kembali ke Dashboard</a></p>
</div>
</body>
</html>