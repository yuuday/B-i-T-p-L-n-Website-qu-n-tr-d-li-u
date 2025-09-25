<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'qtdn');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
if(session_status() == PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_name'])) {  
     header('location: login.php');
    exit();
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
<title>Admin Panel</title>
<link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
<header>
  <h1>Admin Panel</h1>
  <?php if(isset($_SESSION['username'])): ?>
    <div class="nav">
      Xin chào, <?php echo htmlspecialchars($_SESSION['username']); ?> | 
      <a href="<?php echo BASE_URL; ?>/dashboard.php">Dashboard</a> |
      <a href="<?php echo BASE_URL; ?>/products/list.php">Sản phẩm</a> |
      <a href="<?php echo BASE_URL; ?>/logout.php">Đăng xuất</a>
    </div>
  <?php endif; ?>
</header>
</main>
<footer>
  <p>&copy; <?php echo date('Y'); ?> Business Admin</p>
</footer>
</body>
</html>