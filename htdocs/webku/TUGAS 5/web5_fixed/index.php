<?php
ini_set('session.save_path', __DIR__ . '/sessions');
if (!is_dir(__DIR__ . '/sessions')) mkdir(__DIR__ . '/sessions', 0777, true);
session_start();
if (isset($_SESSION['username'])) { header("Location: dashboard.php"); exit(); }

$error = "";
$errorType = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $users = [
        'Admin' => 'pass@admiN1',
        'Anita' => 'pass@anitA2',
        'Sapta' => 'pass@saptA3',
        'Suci'  => 'pass@berkah1',
    ];
    if (array_key_exists($username, $users)) {
        if ($users[$username] === $password) {
            $_SESSION['username'] = $username;
            header("Location: dashboard.php"); exit();
        } else {
            $error = "Password yang Anda masukkan salah. Silakan coba lagi.";
            $errorType = "salah_password";
        }
    } else {
        $error = "Username \"" . htmlspecialchars($username) . "\" tidak terdaftar di sistem.";
        $errorType = "tidak_terdaftar";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kuliner Sulawesi Selatan</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Login page: body flex column, footer fixed */
        html, body { height: 100%; margin: 0; }
        body { min-height: 100vh; display: flex; flex-direction: column; background: #f0f0f0; padding-bottom: 0; }
        .login-main { flex: 1; }
    </style>
</head>
<body>

<div class="login-header">Kuliner Sulawesi Selatan</div>

<div class="login-main">
    <div class="login-box">
        <h2>Login</h2>
        <form method="POST" action="index.php">
            <div class="form-group">
                <label for="username"><strong>Username</strong></label>
                <input type="text" id="username" name="username"
                       value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
                       required>
            </div>
            <div class="form-group">
                <label for="password"><strong>Password</strong></label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <button type="submit" class="btn-login">Login</button>
            </div>
        </form>
    </div>
</div>

<div class="login-footer">&copy; 2026 Kuliner Sulawesi Selatan</div>

<?php if ($error != ""): ?>
<script>
window.addEventListener('DOMContentLoaded', function() {
    alert('<?= addslashes($error) ?>');
});
</script>
<?php endif; ?>

<script>
</script>
</body>
</html>
