<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(['admin']);

$totalUsers = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalCerts = (int)$pdo->query("SELECT COUNT(*) FROM certificates")->fetchColumn();
$totalBlocks = (int)$pdo->query("SELECT COUNT(*) FROM blockchain")->fetchColumn();
$users = $pdo->query("SELECT id, name, email, role, created_at FROM users ORDER BY id DESC")->fetchAll();
$blocks = $pdo->query("SELECT b.*, c.student_name, c.course FROM blockchain b JOIN certificates c ON c.id = b.certificate_id ORDER BY b.id DESC")->fetchAll();

$pageTitle = 'Admin Dashboard | CertChain';
$bodyClass = 'dashboard-page';
require __DIR__ . '/../includes/header.php';
?>
<div class="app-layout">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="dashboard-main">
    <div class="dashboard-head">
      <div><span class="eyebrow">Admin Control</span><h1>Dashboard</h1></div>
      <span class="notification"><i class="fa-solid fa-bell"></i> <?= $totalBlocks ?> blockchain records</span>
    </div>
    <section class="stats-grid">
      <article class="stat-card"><i class="fa-solid fa-users"></i><span>Total Users</span><strong><?= $totalUsers ?></strong></article>
      <article class="stat-card"><i class="fa-solid fa-file-circle-check"></i><span>Certificates</span><strong><?= $totalCerts ?></strong></article>
      <article class="stat-card"><i class="fa-solid fa-link"></i><span>Blocks</span><strong><?= $totalBlocks ?></strong></article>
    </section>
    <section class="table-card">
      <div class="section-title"><h2>Blockchain Records</h2><input data-filter-table="blockchain-table" placeholder="Search blocks"></div>
      <div class="table-wrap">
        <table id="blockchain-table">
          <thead><tr><th>ID</th><th>Certificate</th><th>Block Hash</th><th>Previous Hash</th><th>Timestamp</th></tr></thead>
          <tbody>
          <?php foreach ($blocks as $block): ?>
            <tr><td><?= e((string)$block['id']) ?></td><td>#<?= e((string)$block['certificate_id']) ?> <?= e($block['student_name']) ?></td><td><code><?= e($block['hash']) ?></code></td><td><code><?= e($block['previous_hash']) ?></code></td><td><?= e($block['timestamp']) ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
    <section class="table-card">
      <div class="section-title"><h2>Manage Users</h2><input data-filter-table="users-table" placeholder="Search users"></div>
      <div class="table-wrap">
        <table id="users-table">
          <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th></tr></thead>
          <tbody>
          <?php foreach ($users as $user): ?>
            <tr><td><?= e((string)$user['id']) ?></td><td><?= e($user['name']) ?></td><td><?= e($user['email']) ?></td><td><span class="role-badge"><?= e($user['role']) ?></span></td><td><?= e($user['created_at']) ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
