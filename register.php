<?php
require_once __DIR__ . '/includes/auth.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'student';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif (!in_array($role, ['institution', 'student'], true)) {
        $error = 'Only institutions and students can register publicly.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
            flash('success', 'Account created. You can login now.');
            header('Location: login.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Email is already registered.';
        }
    }
}

$pageTitle = 'Register | CertChain';
$bodyClass = 'auth-page';
require __DIR__ . '/includes/header.php';
?>
<div class="page-bg register-bg"></div>
<main class="auth-shell">
  <a class="brand auth-brand" href="index.html"><i class="fa-solid fa-certificate"></i><span>CertChain</span></a>
  <section class="auth-card glass reveal">
    <h1>Create account</h1>
    <p>Join as an issuer or verifier.</p>
    <?php if ($error): ?>
      <div class="alert error"><i class="fa-solid fa-triangle-exclamation"></i> <?= e($error) ?></div>
    <?php endif; ?>
    <form method="POST" class="form-grid">
      <label>Full name
        <input type="text" name="name" required placeholder="Your name">
      </label>
      <label>Email
        <input type="email" name="email" required placeholder="you@example.com">
      </label>
      <label>Password
        <input type="password" name="password" required minlength="6" placeholder="Minimum 6 characters">
      </label>
      <label>Register as
        <select name="role" required>
          <option value="student">Student / Verifier</option>
          <option value="institution">Institution</option>
        </select>
      </label>
      <button class="btn btn-primary" type="submit"><i class="fa-solid fa-user-plus"></i> Register</button>
    </form>
    <p class="switch-link">Already registered? <a href="login.php">Login</a></p>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
