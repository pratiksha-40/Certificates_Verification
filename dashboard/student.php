<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(['student']);

$stmt = $pdo->prepare("SELECT * FROM certificates WHERE student_email = ? ORDER BY id DESC");
$stmt->execute([$_SESSION['user']['email']]);
$certificates = $stmt->fetchAll();

$pageTitle = 'Student Dashboard | CertChain';
$bodyClass = 'dashboard-page';
require __DIR__ . '/../includes/header.php';
?>
<div class="app-layout">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="dashboard-main">
    <div class="dashboard-head">
      <div><span class="eyebrow">Verifier Workspace</span><h1>Student Dashboard</h1></div>
      <a class="btn btn-primary" href="../verify_certificate.php"><i class="fa-solid fa-shield-halved"></i> Verify</a>
    </div>
    <section class="stats-grid">
      <article class="stat-card"><i class="fa-solid fa-graduation-cap"></i><span>My Certificates</span><strong><?= count($certificates) ?></strong></article>
      <article class="stat-card"><i class="fa-solid fa-circle-check"></i><span>Verified</span><strong><?= count($certificates) ?></strong></article>
      <article class="stat-card"><i class="fa-solid fa-bell"></i><span>Notifications</span><strong><?= count($certificates) ? 1 : 0 ?></strong></article>
    </section>
    <section class="table-card">
      <div class="section-title"><h2>My Certificates</h2><input data-filter-table="student-table" placeholder="Search certificates"></div>
      <div class="table-wrap">
        <table id="student-table">
          <thead><tr><th>ID</th><th>Course</th><th>Issuer</th><th>Hash</th><th>Date</th><th>Action</th></tr></thead>
          <tbody>
          <?php foreach ($certificates as $cert): ?>
            <tr><td>#<?= e((string)$cert['id']) ?></td><td><?= e($cert['course']) ?></td><td><?= e($cert['issuer']) ?></td><td><code><?= e($cert['hash']) ?></code></td><td><?= e($cert['date']) ?></td><td><a class="mini-btn" href="../certificate.php?id=<?= e((string)$cert['id']) ?>">Open</a></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
