<?php
declare(strict_types=1);
$pageTitle = $pageTitle ?? 'AnonShield — votre parole compte';
$currentPage = $currentPage ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <meta name="description" content="AnonShield permet de signaler des faits préoccupants et de suivre leur traitement sans créer de compte.">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(app_url('/assets/css/fontawesome.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('/assets/css/style.css?v=' . (string) filemtime(__DIR__ . '/../assets/css/style.css'))) ?>">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="<?= e(app_url('/index.php')) ?>" aria-label="AnonShield, accueil">
            <span class="brand-mark" aria-hidden="true"><i class="fa-solid fa-shield-halved"></i></span>
            <span>Anon<span class="brand-accent">Shield</span></span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">Menu</button>
        <nav class="primary-nav" id="primary-nav" aria-label="Navigation principale">
            <a class="<?= $currentPage === 'home' ? 'active' : '' ?>" href="<?= e(app_url('/index.php')) ?>">Accueil</a>
            <a class="<?= $currentPage === 'report' ? 'active' : '' ?>" href="<?= e(app_url('/deposer.php')) ?>">Signalement</a>
            <a class="<?= $currentPage === 'follow' ? 'active' : '' ?>" href="<?= e(app_url('/suivi.php')) ?>">Suivi</a>
            <a class="nav-admin" href="<?= e(app_url('/admin/login.php')) ?>">Administration</a>
            <a class="quick-exit" href="https://www.google.com/" rel="noopener noreferrer">Sortie rapide</a>
        </nav>
    </div>
</header>
<main>
