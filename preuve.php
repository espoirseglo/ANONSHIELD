<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

$complaintId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$complaintId || $complaintId < 1) {
    http_response_code(404);
    exit('Fichier introuvable.');
}

$authorized = is_admin();
if (!$authorized && isset($_SESSION['viewed_complaint_id'], $_SESSION['viewed_tracking_code'])) {
    $sessionQuery = db()->prepare(
        'SELECT id FROM complaints WHERE id = :id AND tracking_code = :tracking_code LIMIT 1'
    );
    $sessionQuery->execute([
        'id' => (int) $_SESSION['viewed_complaint_id'],
        'tracking_code' => normalize_tracking_code((string) $_SESSION['viewed_tracking_code']),
    ]);
    $authorized = $sessionQuery->fetchColumn() !== false
        && (int) $_SESSION['viewed_complaint_id'] === $complaintId;
}
if (!$authorized) {
    http_response_code(403);
    exit('Accès refusé.');
}

$query = db()->prepare('SELECT proof_path, proof_original_name, proof_mime FROM complaints WHERE id = :id LIMIT 1');
$query->execute(['id' => $complaintId]);
$proof = $query->fetch();
if (!$proof || !$proof['proof_path']) {
    http_response_code(404);
    exit('Fichier introuvable.');
}

$path = UPLOAD_DIR . DIRECTORY_SEPARATOR . basename((string) $proof['proof_path']);
if (!is_file($path) || !is_readable($path)) {
    http_response_code(404);
    exit('Fichier introuvable.');
}

$mime = (string) $proof['proof_mime'];
if (!in_array($mime, ['image/jpeg', 'image/png', 'application/pdf', 'video/mp4'], true)) {
    http_response_code(415);
    exit('Type de fichier non pris en charge.');
}
header('Content-Type: ' . $mime);
header('Content-Length: ' . (string) filesize($path));
header('Content-Disposition: inline; filename="preuve"; filename*=UTF-8\'\'' . rawurlencode((string) $proof['proof_original_name']));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($path);
