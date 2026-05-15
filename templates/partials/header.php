<?php
declare(strict_types=1);
use App\Helpers\Helper;
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = '/PROJEKT_PHP';
?>
<!DOCTYPE html>
<html lang="sk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= Helper::e($pageTitle ?? 'Útulok Labky') ?> – Útulok pre zvieratá</title>
  <meta name="description" content="<?= Helper::e($pageDesc ?? 'Útulok Labky – pomáhame opusteným zvieratám nájsť nový domov.') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🐾</text></svg>">
</head>
<body>

<nav class="navbar">
  <div class="container">
    <div class="nav-inner">
      <a href="<?= $base ?>/" class="nav-brand">
        <span class="paw">🐾</span> Útulok Labky
      </a>
      <div class="nav-links" id="navLinks">
        <a href="<?= $base ?>/" <?= $currentPath === $base . '/' ? 'class="active"' : '' ?>>Domov</a>
        <a href="<?= $base ?>/zvierata" <?= str_contains($currentPath, '/zvierata') ? 'class="active"' : '' ?>>Zvieratá</a>
        <a href="<?= $base ?>/novinky" <?= str_contains($currentPath, '/novinky') ? 'class="active"' : '' ?>>Novinky</a>
        <a href="<?= $base ?>/kontakt">Kontakt</a>
        <a href="<?= $base ?>/zvierata" class="btn btn-primary btn-sm nav-cta">Adoptovať</a>
      </div>
      <button class="nav-toggle" id="navToggle" aria-label="Menu">☰</button>
    </div>
  </div>
</nav>