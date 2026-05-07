<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(['institution']);

$stmt = $pdo->prepare("SELECT * FROM certificates WHERE uploaded_by = ? ORDER BY id DESC");
$stmt->execute([$_SESSION['user']['id']]);
$certificates = $stmt->fetchAll();
$total = count($certificates);

$pageTitle = 'Institution Dashboard | CertChain';
$bodyClass = 'dashboard-page';
require __DIR__ . '/../includes/header.php';
?>
<div class="app-layout">
  <?php require __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="dashboard-main">
    <div class="dashboard-head">
      <div><span class="eyebrow">Issuer Workspace</span><h1>Institution Dashboard</h1></div>
      <a class="btn btn-primary" href="../upload_certificate.php"><i class="fa-solid fa-cloud-arrow-up"></i> Upload</a>
    </div>
    <section class="stats-grid">
      <article class="stat-card"><i class="fa-solid fa-file-lines"></i><span>Uploaded</span><strong><?= $total ?></strong></article>
      <article class="stat-card"><i class="fa-solid fa-fingerprint"></i><span>Hashes</span><strong><?= $total ?></strong></article>
      <article class="stat-card"><i class="fa-solid fa-qrcode"></i><span>QR Ready</span><strong><?= $total ?></strong></article>
    </section>
    <section class="table-card">
      <div class="section-title"><h2>Uploaded Certificates</h2><input data-filter-table="cert-table" placeholder="Search certificates"></div>
      <div class="table-wrap">
        <table id="cert-table">
          <thead><tr><th>ID</th><th>Student</th><th>Course</th><th>Hash</th><th>Date</th><th>Action</th></tr></thead>
          <tbody>
          <?php foreach ($certificates as $cert): ?>
            <tr><td>#<?= e((string)$cert['id']) ?></td><td><?= e($cert['student_name']) ?></td><td><?= e($cert['course']) ?></td><td><code><?= e($cert['hash']) ?></code></td><td><?= e($cert['date']) ?></td><td><a class="mini-btn" href="../certificate.php?id=<?= e((string)$cert['id']) ?>">Details</a></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
