<?php
require_once 'db.php';
require_once 'config.php';
session_start();
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || $password === '') {
        $err = 'Nhập username và password';
    } else {
        $stmt = $mysqli->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                // login success
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                header('Location: dashboard.php');
                exit;
            } else {
                $err = 'Sai mật khẩu';
            }
        } else {
            $err = 'Không tìm thấy tài khoản';
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
<h2>Đăng nhập</h2>
<?php if($err): ?><p style="color:red;"><?php echo htmlspecialchars($err); ?></p><?php endif; ?>
<form method="post">
  <label>Username:<br><input type="text" name="username"></label><br>
  <label>Password:<br><input type="password" name="password"></label><br>
  <button type="submit">Đăng nhập</button>
</form>
</body>
</html>
