<?php
include 'koneksi.php';
if(!isset($_SESSION['login'])){ header("Location: login.php"); exit; }

$msg = '';
if(isset($_POST['tambah'])){
  $nama = $_POST['nama'];
  $harga = $_POST['harga'];
  $stok  = $_POST['stok'];
  mysqli_query($koneksi,"INSERT INTO produk(nama,harga,stok) VALUES('$nama','$harga','$stok')");
  $msg="Produk ditambahkan.";
}
if(isset($_POST['edit'])){
  $id=$_POST['id']; $nama=$_POST['nama']; $harga=$_POST['harga']; $stok=$_POST['stok'];
  mysqli_query($koneksi,"UPDATE produk SET nama='$nama',harga='$harga',stok='$stok' WHERE id=$id");
  $msg="Produk diperbarui.";
}
if(isset($_GET['hapus'])){
  $id=$_GET['hapus'];
  mysqli_query($koneksi,"DELETE FROM produk WHERE id=$id");
  header("Location: produk.php"); exit;
}
$rows=mysqli_query($koneksi,"SELECT * FROM produk ORDER BY id DESC");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Produk</title>
<link rel="stylesheet" href="assets\css\style.css"></head>
<body>
<div class="box">
<h2>Data Produk</h2>
<?php if($msg) echo "<p>$msg</p>"; ?>
<form method="post">
  <label>Nama</label><input name="nama" required>
  <label>Harga</label><input type="number" name="harga" required>
  <label>Stok</label><input type="number" name="stok" required>
  <button type="submit" name="tambah">Tambah</button>
</form>
<hr>
<table border="1" width="100%" cellpadding="5">
<tr><th>ID</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
<?php while($r=mysqli_fetch_assoc($rows)): ?>
<tr>
  <td><?= $r['id'] ?></td>
  <td><?= $r['nama'] ?></td>
  <td><?= number_format($r['harga'],2) ?></td>
  <td><?= $r['stok'] ?></td>
  <td>
    <form method="post" style="display:inline-block">
      <input type="hidden" name="id" value="<?= $r['id'] ?>">
      <input type="text" name="nama" value="<?= $r['nama'] ?>">
      <input type="number" name="harga" value="<?= $r['harga'] ?>">
      <input type="number" name="stok" value="<?= $r['stok'] ?>">
      <button type="submit" name="edit">Edit</button>
    </form>
    <a href="produk.php?hapus=<?= $r['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
  </td>
</tr>
<?php endwhile; ?>
</table>
<p><a href="index.php">Kembali</a></p>
</div>
</body>
</html>