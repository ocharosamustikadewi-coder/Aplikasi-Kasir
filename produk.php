<?php
include 'koneksi.php';
if(!isset($_SESSION['login'])){ header("Location: login.php"); exit; }

$msg = '';

// === TAMBAH / EDIT PRODUK ===
if(isset($_POST['simpan'])){
    $id     = $_POST['id'] ?? '';
    $nama   = $_POST['nama'];
    $harga  = $_POST['harga'];
    $stok   = $_POST['stok'];

    if($id){
        // update produk
        mysqli_query($koneksi,"UPDATE produk 
                               SET nama='$nama', harga='$harga', stok='$stok' 
                               WHERE id=$id");
        $msg = "Produk berhasil diupdate.";
    } else {
        // tambah produk baru
        mysqli_query($koneksi,"INSERT INTO produk (nama, harga, stok, status) 
                               VALUES('$nama','$harga','$stok','aktif')");
        $msg = "Produk baru berhasil ditambahkan.";
    }
}

// === HAPUS (SOFT DELETE) ===
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($koneksi,"UPDATE produk SET status='nonaktif' WHERE id=$id");
    header("Location: produk.php"); exit;
}

// === AMBIL DATA UNTUK EDIT ===
$edit = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $q = mysqli_query($koneksi,"SELECT * FROM produk WHERE id=$id AND status='aktif'");
    $edit = mysqli_fetch_assoc($q);
}

// === AMBIL SEMUA PRODUK AKTIF ===
$data = mysqli_query($koneksi,"SELECT * FROM produk WHERE status='aktif' ORDER BY id DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Data Produk</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 30px;
    }

    .box {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      width: 900px;
      box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
    }

    h2 {
      margin-bottom: 15px;
      color: #333;
    }

    p {
      margin: 10px 0;
      color: green;
      font-weight: bold;
    }

    form {
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
      font-size: 14px;
      color: #444;
    }

    input[type="text"], input[type="number"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      outline: none;
      transition: border-color 0.3s;
    }

    input[type="text"]:focus, input[type="number"]:focus {
      border-color: #2575fc;
    }

    button {
      padding: 8px 14px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.3s;
    }

    button[name="tambah"] {
      background: #28a745;
      color: #fff;
    }

    button[name="tambah"]:hover {
      background: #218838;
    }

    button[name="edit"] {
      background: #007bff;
      color: #fff;
    }

    button[name="edit"]:hover {
      background: #0056b3;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: left;
      font-size: 14px;
    }

    th {
      background: #2575fc;
      color: #fff;
    }

    tr:nth-child(even) {
      background: #f9f9f9;
    }

    tr:hover {
      background: #eef3ff;
    }

    a {
      color: #dc3545;
      text-decoration: none;
      font-weight: bold;
    }

    a:hover {
      text-decoration: underline;
    }

    .back-link {
      display: inline-block;
      margin-top: 15px;
      padding: 8px 14px;
      background: #6a11cb;
      color: #fff;
      border-radius: 6px;
      text-decoration: none;
      transition: background 0.3s;
    }

    .back-link:hover {
      background: #4a0c91;
    }

    /* Inline form untuk edit di tabel */
    td form {
      display: flex;
      gap: 5px;
      align-items: center;
    }

    td form input {
      width: auto;
      padding: 6px;
      font-size: 13px;
      margin-bottom: 0;
    }

    td form button {
      padding: 6px 10px;
      font-size: 13px;
    }
  </style>
</head>
<body>
<div class="box">
<h2>Data Produk</h2>

<?php if($msg) echo "<p class='success'>$msg</p>"; ?>

<form method="post">
  <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
  <label>Nama Produk</label>
  <input type="text" name="nama" value="<?= $edit['nama'] ?? '' ?>" required>

  <label>Harga</label>
  <input type="number" name="harga" value="<?= $edit['harga'] ?? '' ?>" required>

  <label>Stok</label>
  <input type="number" name="stok" value="<?= $edit['stok'] ?? '' ?>" required>

  <button type="submit" name="simpan"><?= $edit ? 'Update' : 'Tambah' ?> Produk</button>
</form>

<h3>Daftar Produk</h3>
<table>
<tr>
  <th>No</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th>
</tr>
<?php $no=1; while($p=mysqli_fetch_assoc($data)): ?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= htmlspecialchars($p['nama']) ?></td>
  <td>Rp <?= number_format($p['harga'],0,',','.') ?></td>
  <td><?= $p['stok'] ?></td>
  <td>
    <a href="produk.php?edit=<?= $p['id'] ?>">Edit</a> |
    <a href="produk.php?hapus=<?= $p['id'] ?>" onclick="return confirm('Nonaktifkan produk ini?')">Hapus</a>
  </td>
</tr>
<?php endwhile; ?>
</table>

<p style="margin-top:15px"><a href="index.php">Kembali ke Dashboard</a></p>
</div>
</body>
</html>