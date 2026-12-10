<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');

function respond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, ['error' => 'Méthode non autorisée.']);
}

$raw = file_get_contents('php://input');
$data = json_decode($raw === false ? '' : $raw, true);
if (!is_array($data)) {
    respond(400, ['error' => 'Requête invalide.']);
}

try {
    require_valid_csrf($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
} catch (RuntimeException $exception) {
    respond(400, ['error' => $exception->getMessage()]);
}

$codeValue = $data['tracking_code'] ?? null;
if (!is_string($codeValue)) {
    respond(400, ['error' => 'Code de suivi invalide.']);
}
$code = normalize_tracking_code($codeValue);
if (!validate_tracking_code($code)) {
    respond(400, ['error' => 'Code de suivi invalide.']);
}

try {
    $pdo = db();
    $lookup = $pdo->prepare('SELECT id FROM complaints WHERE tracking_code = :tracking_code LIMIT 1');
    $lookup->execute(['tracking_code' => $code]);
    $complaintId = $lookup->fetchColumn();
    if (
        $complaintId === false
        || !isset($_SESSION['viewed_complaint_id'], $_SESSION['viewed_tracking_code'])
        || (int) $_SESSION['viewed_complaint_id'] !== (int) $complaintId
        || !hash_equals((string) $_SESSION['viewed_tracking_code'], $code)
    ) {
        respond(403, ['error' => 'Accès refusé. Consultez à nouveau le dossier avec son code de suivi.']);
    }

    $action = is_string($data['action'] ?? null) ? $data['action'] : '';
    if ($action === 'list') {
        $query = $pdo->prepare(
            'SELECT sender, body, created_at FROM messages WHERE complaint_id = :complaint_id ORDER BY created_at, id'
        );
        $query->execute(['complaint_id' => (int) $complaintId]);
        respond(200, ['messages' => $query->fetchAll()]);
    }
    if ($action !== 'send') {
        respond(400, ['error' => 'Action invalide.']);
    }

    if (!is_string($data['body'] ?? null)) {
        respond(422, ['error' => 'Le message doit être du texte.']);
    }
    $body = trim($data['body']);
    if ($body === '' || mb_strlen($body) > 5000) {
        respond(422, ['error' => 'Le message est obligatoire et ne peut pas dépasser 5 000 caractères.']);
    }
    $insert = $pdo->prepare(
        'INSERT INTO messages (complaint_id, sender, body) VALUES (:complaint_id, :sender, :body)'
    );
    $insert->execute(['complaint_id' => (int) $complaintId, 'sender' => 'reporter', 'body' => $body]);
    respond(201, ['sent' => true]);
} catch (PDOException $exception) {
    error_log('AnonShield chat database error: ' . $exception->getMessage());
    respond(500, ['error' => 'La messagerie est temporairement indisponible.']);
}
