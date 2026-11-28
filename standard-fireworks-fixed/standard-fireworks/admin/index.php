<?php
/**
 * Admin login.
 */
require_once dirname(__DIR__) . '/includes/config.php';

if (is_admin()) {
    redirect('admin/dashboard.php');
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $attempts = (int) ($_SESSION['login_attempts'] ?? 0);
    $lastAttempt = (int) ($_SESSION['login_last'] ?? 0);

    if ($attempts >= 5 && (time() - $lastAttempt) < 300) {
        $error = 'Too many failed attempts. Please wait 5 minutes and try again.';
    } elseif ($username === '' || $password === '') {
        $error = 'Enter both your username and password.';
    } else {
        $stmt = db()->prepare('SELECT * FROM admins WHERE username = ? OR email = ? LIMIT 1');
        $stmt->execute([$username, $username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin'] = [
                'id'        => (int) $admin['id'],
                'username'  => $admin['username'],
                'full_name' => $admin['full_name'],
                'email'     => $admin['email'],
            ];
            unset($_SESSION['login_attempts'], $_SESSION['login_last']);

            $update = db()->prepare('UPDATE admins SET last_login = NOW() WHERE id = ?');
            $update->execute([(int) $admin['id']]);

            redirect('admin/dashboard.php');
        }

        $_SESSION['login_attempts'] = $attempts + 1;
        $_SESSION['login_last'] = time();
        $error = 'Those details did not match our records.';
    }
}

$flashes = get_flashes();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign In · Standard Fireworks</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/svg+xml" href="<?= e(asset('images/favicon.svg')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body class="admin-login-body">
    <div class="login-glow" aria-hidden="true"></div>

    <main class="login-wrap">
        <section class="login-card">
            <a class="login-brand" href="<?= url('index.php') ?>">
                <span class="admin-brand-mark" aria-hidden="true">✦</span>
                <span>
                    <strong>STANDARD</strong>
                    <small>Fireworks Admin</small>
                </span>
            </a>

            <h1>Welcome back</h1>
            <p class="login-sub">Sign in to manage the 2026 catalogue, gallery and enquiries.</p>

            <?php if ($error !== ''): ?>
                <div class="admin-flash admin-flash--error"><?= e($error) ?></div>
            <?php endif; ?>
            <?php foreach ($flashes as $flash): ?>
                <div class="admin-flash admin-flash--<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endforeach; ?>

            <form method="post" action="<?= url('admin/index.php') ?>" class="login-form" autocomplete="on">
                <?= csrf_field() ?>

                <label for="username">Username or email</label>
                <input type="text" id="username" name="username" value="<?= e($username) ?>" required autofocus autocomplete="username">

                <label for="password">Password</label>
                <div class="password-wrap">
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                    <button type="button" class="password-toggle" id="passwordToggle" aria-label="Show password">Show</button>
                </div>

                <button class="admin-btn admin-btn--gold login-submit" type="submit">Sign In</button>
            </form>

            <p class="login-help">Default credentials are in <code>README.md</code>. Change the password from Site Settings after your first sign-in.</p>
            <a class="login-back" href="<?= url('index.php') ?>">← Back to website</a>
        </section>
    </main>

    <script>
    document.getElementById('passwordToggle')?.addEventListener('click', function () {
        var input = document.getElementById('password');
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        this.textContent = show ? 'Hide' : 'Show';
        this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
    </script>
</body>
</html>
