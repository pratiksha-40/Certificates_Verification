<?php
require_once __DIR__ . '/includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT c.*, b.hash AS block_hash, b.previous_hash, b.timestamp FROM certificates c LEFT JOIN blockchain b ON b.certificate_id = c.id WHERE c.id = ?");
$stmt->execute([$id]);
$certificate = $stmt->fetch();

if (!$certificate) {
    http_response_code(404);
    die('Certificate not found.');
}

$verifyUrl = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/verify_certificate.php?q=' . urlencode($certificate['hash']);
$qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=170x170&data=' . urlencode($verifyUrl);
$fileExists = is_file(__DIR__ . '/' . $certificate['file_path']);
$tampered = false;
if ($fileExists) {
    $recalc = certificate_hash(__DIR__ . '/' . $certificate['file_path'], $certificate['student_name'], $certificate['course'], $certificate['issuer'], $certificate['date']);
    $tampered = !hash_equals($certificate['hash'], $recalc);
}

$pageTitle = 'Certificate Details | CertChain';
$bodyClass = 'content-page';
require __DIR__ . '/includes/header.php';
?>
<div class="page-bg details-bg"></div>
<header class="topbar print-hide">
  <a class="brand" href="index.html"><i class="fa-solid fa-certificate"></i><span>CertChain</span></a>
  <nav class="nav-links">
    <a href="verify_certificate.php">Verify</a>
    <button class="btn btn-ghost" onclick="window.print()"><i class="fa-solid fa-download"></i> Download PDF</button>
  </nav>
</header>
<main class="certificate-shell reveal">
  <section class="certificate-document">
    <div class="cert-top">
      <div><span>Certificate of Completion</span><h1><?= e($certificate['course']) ?></h1></div>
      <img src="<?= e($qrUrl) ?>" alt="Certificate QR Code">
    </div>
    <p class="cert-intro">This digital academic certificate has been issued to</p>
    <h2><?= e($certificate['student_name']) ?></h2>
    <div class="cert-meta">
      <span>Issuer<strong><?= e($certificate['issuer']) ?></strong></span>
      <span>Date<strong><?= e($certificate['date']) ?></strong></span>
      <span>Status<strong class="<?= $tampered ? 'danger-text' : 'success-text' ?>"><?= $tampered ? 'Tampered' : 'Verified' ?></strong></span>
    </div>
    <div class="hash-list">
      <p><strong>Certificate Hash:</strong> <code><?= e($certificate['hash']) ?></code></p>
      <p><strong>Block Hash:</strong> <code><?= e($certificate['block_hash'] ?? '') ?></code></p>
      <p><strong>Previous Hash:</strong> <code><?= e($certificate['previous_hash'] ?? '') ?></code></p>
    </div>
    <?php if ($fileExists): ?>
      <a class="btn btn-primary print-hide" href="<?= e($certificate['file_path']) ?>" target="_blank"><i class="fa-solid fa-file-arrow-down"></i> Open Uploaded File</a>
    <?php endif; ?>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
