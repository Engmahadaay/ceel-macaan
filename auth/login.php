<?php
require_once dirname(__DIR__) . '/init.php';
if (isLoggedIn()) redirect(BASE_URL . '/dashboard');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) $error = 'Invalid request.';
    else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        if (empty($username) || empty($password)) $error = 'Username and password required.';
        else {
            try {
                $stmt = getDb()->prepare('SELECT id, username, password, full_name, role, is_active FROM users WHERE username = ?');
                $stmt->execute([$username]);
                $user = $stmt->fetch();
                if ($user && $user['is_active'] && password_verify($password, $user['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['last_activity'] = time();
                    getDb()->prepare('UPDATE users SET last_login = NOW() WHERE id = ?')->execute([$user['id']]);
                    redirect(BASE_URL . '/dashboard', 'Welcome back');
                } else $error = 'Invalid username or password';
            } catch (Throwable $e) { $error = 'Error. Try again.'; }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CEEL MACAAN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="login-page">
    <div class="container min-vh-100 d-flex align-items-center justify-content-center">
        <div class="card shadow" style="max-width:400px">
            <div class="card-header bg-primary text-white text-center"><h5 class="mb-0">CEEL MACAAN</h5></div>
            <div class="card-body p-4">
                <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                <form method="POST">
                    <?= csrfField() ?>
                    <div class="mb-3"><label class="form-label">Username</label><input type="text" name="username" class="form-control" required value="<?= e($_POST['username'] ?? '') ?>"></div>
                    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                    <button type="submit" class="btn btn-primary w-100">Sign In</button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
