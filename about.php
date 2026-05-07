<?php
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'About | CertChain';
$bodyClass = 'content-page';
require __DIR__ . '/includes/header.php';
?>
<div class="page-bg about-bg"></div>
<header class="topbar">
  <a class="brand" href="index.html"><i class="fa-solid fa-certificate"></i><span>CertChain</span></a>
  <nav class="nav-links">
    <a href="index.html">Home</a>
    <a href="verify_certificate.php">Verify</a>
    <a class="btn btn-ghost" href="<?= is_logged_in() ? dashboard_link() : 'login.php' ?>"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
  </nav>
</header>
<main class="content-shell reveal">
  <section class="glass text-panel">
    <span class="eyebrow"><i class="fa-solid fa-layer-group"></i> How it works</span>
    <h1>Academic verification with a blockchain-style audit trail.</h1>
    <p>When an institution uploads a certificate, the system calculates a SHA-256 fingerprint from the file and certificate metadata. The record is stored with the previous block hash, producing a linked chain that makes tampering visible.</p>
    <div class="timeline">
      <div><i class="fa-solid fa-upload"></i><strong>Issue</strong><span>Institution uploads certificate details and file.</span></div>
      <div><i class="fa-solid fa-fingerprint"></i><strong>Hash</strong><span>The platform generates a unique certificate hash.</span></div>
      <div><i class="fa-solid fa-link"></i><strong>Chain</strong><span>A block links the certificate to the previous record.</span></div>
      <div><i class="fa-solid fa-shield"></i><strong>Verify</strong><span>Anyone can validate by ID, hash, or QR link.</span></div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
