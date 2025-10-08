<?php
include 'koneksi.php';
$error = '';
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $q = mysqli_query($koneksi,"SELECT * FROM users WHERE username='$username' AND password='$password'");
    if(mysqli_num_rows($q) > 0){
        $u = mysqli_fetch_assoc($q);
        $_SESSION['login'] = true;
        $_SESSION['user'] = $u;
        header("Location: index.php"); exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login</title>
  <style>
    /* Reset basic */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .box {
      background: #fff;
      padding: 40px 50px;      /* lebih lega */
      border-radius: 12px;
      width: 400px;            /* form lebih lebar */
      box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
      text-align: center;
    }

    .box h2 {
      margin-bottom: 25px;
      color: #333;
      font-size: 26px;
    }

    .box label {
      display: block;
      text-align: left;
      margin-bottom: 6px;
      font-weight: bold;
      font-size: 15px;
      color: #444;
    }

    .box input {
      width: 100%;
      padding: 14px;           /* lebih tinggi */
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 6px;
      outline: none;
      font-size: 15px;         /* teks lebih besar */
      transition: border-color 0.3s;
    }

    .box input:focus {
      border-color: #2575fc;
    }

    .box button {
      width: 100%;
      padding: 14px;           /* tombol lebih besar */
      background: #2575fc;
      border: none;
      border-radius: 6px;
      color: #fff;
      font-size: 17px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s;
    }

    .box button:hover {
      background: #1b5cd8;
    }

    .error {
      color: red;
      margin-bottom: 15px;
      font-size: 14px;
    }
  </style>
</head>
<body>
<div class="box">
  <h2>Login</h2>
  <?php if($error) echo "<p class='error'>$error</p>"; ?>
  <form method="post">
    <label>Username</label>
    <input type="text" name="username" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit" name="login">Login</button>
  </form>
</div>
</body>
</html>