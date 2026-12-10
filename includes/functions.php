<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function input_string(mixed $value): string
{
    return is_string($value) ? $value : '';
}

function app_base_path(): string
{
    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/'));
    $script = preg_replace('#/(?:admin|api)/[^/]+$#', '', $script) ?? $script;
    $script = preg_replace('#/[^/]+\.php$#', '', $script) ?? $script;
    return rtrim($script, '/');
}

function app_url(string $path): string
{
    return app_base_path() . '/' . ltrim($path, '/');
}

function redirect(string $location): void
{
    header('Location: ' . $location);
    exit;
}

function generate_tracking_code(): string
{
    return 'AS-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(16)));
}

function is_admin(): bool
{
    return !empty($_SESSION['admin_authenticated']);
}

function require_admin(): void
{
    if (!is_admin()) {
        redirect(app_url('/admin/login.php'));
    }
}

function status_label(string $status): string
{
    return APP_STATUSES[$status] ?? 'Inconnu';
}

function complaint_categories(PDO $pdo, int $complaintId): array
{
    $query = $pdo->prepare(
        'SELECT category_key FROM complaint_categories WHERE complaint_id = :complaint_id ORDER BY category_key'
    );
    $query->execute(['complaint_id' => $complaintId]);
    return array_column($query->fetchAll(), 'category_key');
}

function validate_tracking_code(string $code): bool
{
    return (bool) preg_match('/\AAS-\d{4}-[A-F0-9]{32}\z/', strtoupper(trim($code)));
}

function normalize_tracking_code(string $code): string
{
    return strtoupper(trim($code));
}

function upload_error_message(int $code): string
{
    return match ($code) {
        UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Le fichier dépasse la taille maximale autorisée.',
        UPLOAD_ERR_PARTIAL => 'Le fichier n’a été que partiellement téléversé.',
        UPLOAD_ERR_NO_FILE => '',
        default => 'Le téléversement du fichier a échoué.',
    };
}
