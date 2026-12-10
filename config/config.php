<?php
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));
define('UPLOAD_DIR', APP_ROOT . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'uploads');
define('MAX_UPLOAD_BYTES', 10 * 1024 * 1024);
define('DB_HOST', getenv('ANONSHIELD_DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('ANONSHIELD_DB_NAME') ?: 'anonshield');
define('DB_USER', getenv('ANONSHIELD_DB_USER') ?: 'root');
define('DB_PASS', getenv('ANONSHIELD_DB_PASS') ?: '');
define('ADMIN_SETUP_KEY', getenv('ANONSHIELD_ADMIN_SETUP_KEY') ?: '');

define('APP_CATEGORIES', [
    'corruption' => 'Corruption',
    'harassment' => 'Harcèlement',
    'financial_fraud' => 'Fraude financière',
    'cybercrime' => 'Cybercriminalité',
    'abuse' => 'Abus de pouvoir',
    'other' => 'Autre',
]);

define('APP_STATUSES', [
    'received' => 'Reçue',
    'reviewing' => 'En cours d’analyse',
    'investigating' => 'Action en cours',
    'resolved' => 'Résolue',
    'closed' => 'Classée',
]);

define('APP_URGENCIES', [
    'low' => 'Faible',
    'normal' => 'Normale',
    'high' => 'Élevée',
    'critical' => 'Critique',
]);
