<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        $base = str_contains($_SERVER['PHP_SELF'], '/dashboard/') ? '../' : '';
        header('Location: ' . $base . 'login.php');
        exit;
    }
}

function require_role(array $roles): void
{
    require_login();
    if (!in_array($_SESSION['user']['role'], $roles, true)) {
        $base = str_contains($_SERVER['PHP_SELF'], '/dashboard/') ? '../' : '';
        header('Location: ' . $base . 'login.php?error=unauthorized');
        exit;
    }
}

function redirect_dashboard(string $role): void
{
    $map = [
        'admin' => 'dashboard/admin.php',
        'institution' => 'dashboard/institution.php',
        'student' => 'dashboard/student.php',
    ];
    header('Location: ' . ($map[$role] ?? 'dashboard/student.php'));
    exit;
}

function flash(?string $key = null, ?string $value = null)
{
    if ($key !== null && $value !== null) {
        $_SESSION['flash'][$key] = $value;
        return null;
    }
    if ($key !== null) {
        $message = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return $_SESSION['flash'] ?? [];
}

function latest_block_hash(PDO $pdo): string
{
    $stmt = $pdo->query("SELECT hash FROM blockchain ORDER BY id DESC LIMIT 1");
    $row = $stmt->fetch();
    return $row['hash'] ?? str_repeat('0', 64);
}

function certificate_hash(string $filePath, string $student, string $course, string $issuer, string $date): string
{
    return hash('sha256', hash_file('sha256', $filePath) . '|' . $student . '|' . $course . '|' . $issuer . '|' . $date);
}

function add_block(PDO $pdo, int $certificateId, string $certificateHash): void
{
    $previous = latest_block_hash($pdo);
    $blockHash = hash('sha256', $certificateId . $certificateHash . $previous . microtime(true));
    $stmt = $pdo->prepare("INSERT INTO blockchain (certificate_id, hash, previous_hash) VALUES (?, ?, ?)");
    $stmt->execute([$certificateId, $blockHash, $previous]);
}

function dashboard_link(): string
{
    $role = $_SESSION['user']['role'] ?? 'student';
    $base = str_contains($_SERVER['PHP_SELF'], '/dashboard/') ? '../' : '';
    return match ($role) {
        'admin' => $base . 'dashboard/admin.php',
        'institution' => $base . 'dashboard/institution.php',
        default => $base . 'dashboard/student.php',
    };
}
?>
