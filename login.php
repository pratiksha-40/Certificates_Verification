<?php
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect_dashboard($_SESSION['user']['role']);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'student';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = ?");
    $stmt->execute([$email, $role]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        redirect_dashboard($user['role']);
    } else {
        $error = 'Invalid email, password, or role.';
    }
}

$pageTitle = 'Login | CertChain';
$bodyClass = 'auth-page';
require __DIR__ . '/includes/header.php';
?>
<div class="page-bg login-bg"></div>
<main class="auth-shell">
  <a class="brand auth-brand" href="index.html"><i class="fa-solid fa-certificate"></i><span>CertChain</span></a>
  <section class="auth-card glass reveal">
    <h1>Welcome back</h1>
    <p>Access your secure certificate workspace.</p>
    <?php if ($error || isset($_GET['error'])): ?>
      <div class="alert error"><i class="fa-solid fa-triangle-exclamation"></i> <?= e($error ?: 'Please login with an authorized account.') ?></div>
    <?php endif; ?>
    <?php if ($msg = flash('success')): ?>
      <div class="alert success"><i class="fa-solid fa-circle-check"></i> <?= e($msg) ?></div>
    <?php endif; ?>
    <form method="POST" class="form-grid">
      <label>Email
        <input type="email" name="email" required placeholder="you@example.com">
      </label>
      <label>Password
        <input type="password" name="password" required placeholder="••••••••">
      </label>
      <label>Login as
        <select name="role" required>
          <option value="admin">Admin</option>
          <option value="institution">Institution</option>
          <option value="student" selected>Student / Verifier</option>
        </select>
      </label>
      <button class="btn btn-primary" type="submit"><i class="fa-solid fa-right-to-bracket"></i> Login</button>
    </form>
    <p class="switch-link">New here? <a href="register.php">Create an account</a></p>
    <p class="hint">Default admin: admin@certchain.local / admin123</p>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
