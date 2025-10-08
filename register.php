<?php
include 'koneksi.php';
$msg='';
if(isset($_POST['register'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $role = $_POST['role'];
    $cek = mysqli_query($koneksi,"SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($cek)==0){
        mysqli_query($koneksi,"INSERT INTO users (username,password,role) VALUES ('$username','$password','$role')");
        $msg="User berhasil dibuat. Silakan <a href='login.php'>login</a>.";
    } else { 
        $msg="Username sudah ada."; 
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .box {
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      width: 350px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin: 10px 0 5px;
      font-weight: bold;
      color: #333;
    }

    input, select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      margin-bottom: 15px;
      box-sizing: border-box;
    }

    button {
      width: 100%;
      padding: 10px;
      background: #3498db;
      border: none;
      border-radius: 6px;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
    }

    button:hover {
      background: #2980b9;
    }

    p {
      text-align: center;
      margin-top: 15px;
    }

    p a {
      color: #3498db;
      text-decoration: none;
      font-weight: bold;
    }

    p a:hover {
      text-decoration: underline;
    }

    /* Pesan sukses/error */
    .msg {
      text-align: center;
      padding: 8px;
      border-radius: 6px;
      margin-bottom: 15px;
    }

    .msg.success { background: #d4edda; color: #155724; }
    .msg.error { background: #f8d7da; color: #721c24; }
  </style>
</head>
<body>
<div class="box">
<h2>Register</h2>
<?php if($msg) echo "<p>$msg</p>"; ?>
<form method="post">
  <label>Username</label>
  <input type="text" name="username" required>
  <label>Password</label>
  <input type="password" name="password" required>
  <label>Role</label>
  <select name="role">
    <option value="petugas">Petugas</option>
    <option value="admin">Admin</option>
  </select>
  <button type="submit" name="register">Register</button>
</form>
<p><a href="login.php">Sudah punya akun? Login</a></p>
</div>
</body>
</html>