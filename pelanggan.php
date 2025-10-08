<?php
include 'koneksi.php';
if(!isset($_SESSION['login'])){ header("Location: login.php"); exit; }

$msg = '';

// tambah/edit
if(isset($_POST['simpan'])){
    $id = $_POST['id'] ?? '';
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];

    if($id){
        mysqli_query($koneksi,"UPDATE pelanggan 
                               SET nama='$nama',alamat='$alamat',telepon='$telepon' 
                               WHERE id=$id");
        $msg="Data pelanggan berhasil diupdate";
    } else {
        mysqli_query($koneksi,"INSERT INTO pelanggan (nama,alamat,telepon,is_deleted) 
                               VALUES('$nama','$alamat','$telepon',0)");
        $msg="Pelanggan baru berhasil ditambahkan";
    }
}

// hapus (soft delete)
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($koneksi,"UPDATE pelanggan SET is_deleted=1 WHERE id=$id");
    header("Location: pelanggan.php"); exit;
}

// edit form
$edit = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $q = mysqli_query($koneksi,"SELECT * FROM pelanggan WHERE id=$id AND is_deleted=0");
    $edit = mysqli_fetch_assoc($q);
}

// ambil semua data (hanya yg belum dihapus)
$data = mysqli_query($koneksi,"SELECT * FROM pelanggan WHERE is_deleted=0 ORDER BY nama");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Data Pelanggan</title>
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
      width: 800px;
      box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
    }

    h2, h3 {
      margin-bottom: 15px;
      color: #333;
    }

    .success {
      background: #d4edda;
      color: #155724;
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 15px;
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

    input {
      width: 100%;
      padding: 10px;
      margin-bottom: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      outline: none;
      transition: border-color 0.3s;
    }

    input:focus {
      border-color: #2575fc;
    }

    button {
      padding: 10px 16px;
      background: #2575fc;
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.3s;
    }

    button:hover {
      background: #1b5cd8;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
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
      color: #2575fc;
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
  </style>
</head>
<body>
<div class="box">
<h2>Data Pelanggan</h2>
<?php if($msg) echo "<p class='success'>$msg</p>"; ?>

<form method="post">
  <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
  <label>Nama</label>
  <input type="text" name="nama" value="<?= $edit['nama'] ?? '' ?>" required>
  <label>Alamat</label>
  <input type="text" name="alamat" value="<?= $edit['alamat'] ?? '' ?>">
  <label>Telepon</label>
  <input type="text" name="telepon" value="<?= $edit['telepon'] ?? '' ?>">
  <button type="submit" name="simpan"><?= $edit?'Update':'Tambah' ?> Pelanggan</button>
</form>

<h3>Daftar Pelanggan</h3>
<table>
<tr>
  <th>No</th><th>Nama</th><th>Alamat</th><th>Telepon</th><th>Aksi</th>
</tr>
<?php $no=1; while($p=mysqli_fetch_assoc($data)): ?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= $p['nama'] ?></td>
  <td><?= $p['alamat'] ?></td>
  <td><?= $p['telepon'] ?></td>
  <td>
    <a href="pelanggan.php?edit=<?= $p['id'] ?>">Edit</a> |
    <a href="pelanggan.php?hapus=<?= $p['id'] ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
  </td>
</tr>
<?php endwhile; ?>
</table>

<p style="margin-top:15px"><a href="index.php">Kembali ke Dashboard</a></p>
</div>
</body>
</html>