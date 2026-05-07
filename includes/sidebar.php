<?php
$role = $_SESSION['user']['role'] ?? 'student';
$base = str_contains($_SERVER['PHP_SELF'], '/dashboard/') ? '../' : '';
$dashboards = [
    'admin' => $base . 'dashboard/admin.php',
    'institution' => $base . 'dashboard/institution.php',
    'student' => $base . 'dashboard/student.php',
];
?>
<aside class="sidebar">
  <a class="brand sidebar-brand" href="<?= e($dashboards[$role]) ?>"><i class="fa-solid fa-certificate"></i><span>CertChain</span></a>
  <nav>
    <a href="<?= e($dashboards[$role]) ?>"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
    <?php if ($role === 'institution'): ?>
      <a href="<?= $base ?>upload_certificate.php"><i class="fa-solid fa-cloud-arrow-up"></i> Upload Certificate</a>
    <?php endif; ?>
    <a href="<?= $base ?>verify_certificate.php"><i class="fa-solid fa-shield-halved"></i> Verify Certificate</a>
    <a href="<?= $base ?>about.php"><i class="fa-solid fa-circle-info"></i> About</a>
    <a href="<?= $base ?>logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
  </nav>
  <button class="theme-toggle" type="button" data-theme-toggle><i class="fa-solid fa-moon"></i> Dark mode</button>
</aside>
