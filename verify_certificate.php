<?php
require_once __DIR__ . '/includes/auth.php';

$query = trim($_GET['q'] ?? $_POST['query'] ?? '');
$result = null;
$tampered = false;

if ($query !== '') {
    if (ctype_digit($query)) {
        $stmt = $pdo->prepare("SELECT c.*, b.hash AS block_hash, b.previous_hash FROM certificates c LEFT JOIN blockchain b ON b.certificate_id = c.id WHERE c.id = ?");
        $stmt->execute([(int)$query]);
    } else {
        $stmt = $pdo->prepare("SELECT c.*, b.hash AS block_hash, b.previous_hash FROM certificates c LEFT JOIN blockchain b ON b.certificate_id = c.id WHERE c.hash = ? OR b.hash = ?");
        $stmt->execute([$query, $query]);
    }
    $result = $stmt->fetch();
    if ($result && is_file(__DIR__ . '/' . $result['file_path'])) {
        $recalc = certificate_hash(__DIR__ . '/' . $result['file_path'], $result['student_name'], $result['course'], $result['issuer'], $result['date']);
        $tampered = !hash_equals($result['hash'], $recalc);
    }
}

$pageTitle = 'Verify Certificate | CertChain';
$bodyClass = 'content-page';
require __DIR__ . '/includes/header.php';
?>
<div class="page-bg verify-bg"></div>
<header class="topbar">
  <a class="brand" href="index.html"><i class="fa-solid fa-certificate"></i><span>CertChain</span></a>
  <nav class="nav-links">
    <a href="index.html">Home</a>
    <a href="about.php">About</a>
    <a class="btn btn-ghost" href="<?= is_logged_in() ? dashboard_link() : 'login.php' ?>"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
  </nav>
</header>
<main class="verify-shell">
  <section class="glass verify-card reveal">
    <span class="eyebrow"><i class="fa-solid fa-magnifying-glass"></i> Verification Portal</span>
    <h1>Check certificate authenticity</h1>
    <form method="POST" class="search-form">
      <input type="text" name="query" value="<?= e($query) ?>" placeholder="Enter certificate ID, certificate hash, or block hash" required>
      <button class="btn btn-primary" type="submit"><i class="fa-solid fa-shield-halved"></i> Verify</button>
    </form>
    <?php if ($query !== ''): ?>
      <?php if ($result): ?>
        <div class="verify-result <?= $tampered ? 'bad' : 'good' ?>">
          <i class="fa-solid <?= $tampered ? 'fa-circle-xmark' : 'fa-circle-check' ?>"></i>
          <div>
            <h2><?= $tampered ? 'Tampered' : 'Verified' ?></h2>
            <p><?= $tampered ? 'The stored data no longer matches the uploaded file.' : 'Certificate hash and blockchain record were found.' ?></p>
          </div>
        </div>
        <div class="details-grid">
          <span>Certificate ID<strong>#<?= e((string)$result['id']) ?></strong></span>
          <span>Student<strong><?= e($result['student_name']) ?></strong></span>
          <span>Course<strong><?= e($result['course']) ?></strong></span>
          <span>Issuer<strong><?= e($result['issuer']) ?></strong></span>
        </div>
        <a class="btn btn-light" href="certificate.php?id=<?= e((string)$result['id']) ?>"><i class="fa-solid fa-file-lines"></i> View Details</a>
      <?php else: ?>
        <div class="verify-result bad"><i class="fa-solid fa-circle-xmark"></i><div><h2>Invalid</h2><p>No certificate or block matched this value.</p></div></div>
      <?php endif; ?>
    <?php endif; ?>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
