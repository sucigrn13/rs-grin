<?php
session_start();

if(empty($_SESSION['username'])){
    echo "<script>alert('Anda harus login terlebih dahulu')</script>";
    echo "<meta http-equiv='refresh' content='0; url=login.php'>";
    exit();
}

$username = $_SESSION['username'];
?>
<!DOCTYPE HTML>
<html>
  <head>
    <title>Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <header>
      Dashboard
    </header>
    <div class="container">
      <aside>
        <ul class="menu">
          <li><a href="index.php">Dashboard</a></li>
          <li><a href="logout.php">Keluar</a></li>
        </ul>
      </aside>
      <section class="main">
        <center>
          <h3>Selamat Datang</h3>
          <p>Anda login sebagai <b><?php echo $username; ?></b></p>
        </center>
      </section>
    </div>
    <footer>
      Copyright &copy; 2024
    </footer>
  </body>
</html>