<?php
require_once __DIR__ . '/includes/auth.php';
require_role(['institution']);

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentName = trim($_POST['student_name'] ?? '');
    $studentEmail = trim($_POST['student_email'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $issuer = trim($_POST['issuer'] ?? $_SESSION['user']['name']);
    $date = $_POST['date'] ?? date('Y-m-d');

    if (!isset($_FILES['certificate']) || $_FILES['certificate']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please upload a certificate file.';
    } else {
        $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
        $extension = strtolower(pathinfo($_FILES['certificate']['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $allowed, true)) {
            $error = 'Only PDF, JPG, JPEG, and PNG files are allowed.';
        } else {
            $uploadDir = __DIR__ . '/upload/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $safeName = 'cert_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
            $destination = $uploadDir . $safeName;

            if (move_uploaded_file($_FILES['certificate']['tmp_name'], $destination)) {
                $relativePath = 'upload/' . $safeName;
                $hash = certificate_hash($destination, $studentName, $course, $issuer, $date);
                try {
                    $stmt = $pdo->prepare("INSERT INTO certificates (student_name, student_email, course, issuer, hash, file_path, uploaded_by, date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$studentName, $studentEmail, $course, $issuer, $hash, $relativePath, $_SESSION['user']['id'], $date]);
                    add_block($pdo, (int)$pdo->lastInsertId(), $hash);
                    $message = 'Certificate uploaded and added to blockchain.';
                } catch (PDOException $e) {
                    $error = 'Could not save certificate. It may already exist.';
                }
            } else {
                $error = 'Upload failed. Check folder permissions for /upload.';
            }
        }
    }
}

$pageTitle = 'Upload Certificate | CertChain';
$bodyClass = 'dashboard-page';
require __DIR__ . '/includes/header.php';
?>
<div class="app-layout">
  <?php require __DIR__ . '/includes/sidebar.php'; ?>
  <main class="dashboard-main">
    <div class="dashboard-head">
      <div><span class="eyebrow">Institution</span><h1>Upload Certificate</h1></div>
      <a class="btn btn-light" href="dashboard/institution.php"><i class="fa-solid fa-arrow-left"></i> Back</a>
    </div>
    <section class="glass form-panel">
      <?php if ($message): ?><div class="alert success"><i class="fa-solid fa-circle-check"></i> <?= e($message) ?></div><?php endif; ?>
      <?php if ($error): ?><div class="alert error"><i class="fa-solid fa-triangle-exclamation"></i> <?= e($error) ?></div><?php endif; ?>
      <form method="POST" enctype="multipart/form-data" class="form-grid two-col">
        <label>Student name<input type="text" name="student_name" required></label>
        <label>Student email<input type="email" name="student_email" placeholder="optional"></label>
        <label>Course<input type="text" name="course" required></label>
        <label>Issuer<input type="text" name="issuer" required value="<?= e($_SESSION['user']['name']) ?>"></label>
        <label>Issue date<input type="date" name="date" required value="<?= date('Y-m-d') ?>"></label>
        <label>Certificate file<input type="file" name="certificate" accept=".pdf,.jpg,.jpeg,.png" required></label>
        <button class="btn btn-primary" type="submit"><i class="fa-solid fa-cloud-arrow-up"></i> Upload & Hash</button>
      </form>
    </section>
  </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
