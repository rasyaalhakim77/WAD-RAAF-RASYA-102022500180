
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/fungsi.php';

$ikonMenu = [
    'menu' => '☕',
    'meja' => '▦',
    'pegawai' => '♙',
    'supplier' => '▤'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($cfg['judul']) ?> - CafeKu</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">C</div>
            <div>
                <strong>CafeKu</strong>
                <small>Manajemen Restoran</small>
            </div>
        </div>

        <div class="nav-label">MENU UTAMA</div>

        <?php foreach ($konfigurasi as $key => $item): ?>
            <a
                class="nav <?= $modul === $key ? 'selected' : '' ?>"
                href="<?= e('index.php?modul=' . urlencode($key)) ?>"
            >
                <?= e($ikonMenu[$key] ?? '•') ?>
                &nbsp;
                <?= e($item['judul']) ?>
            </a>
        <?php endforeach; ?>

        <div class="side-footer">
            Sistem Informasi Restoran & Cafe
            <br>
        </div>
    </aside>

    <main class="main">
        <div class="topbar">
            <span>
                ADMINISTRASI / <?= e($cfg['judul']) ?>
            </span>

            <span class="env">
                ● ADMINISTRASI
            </span>
        </div>

        <section class="content">
