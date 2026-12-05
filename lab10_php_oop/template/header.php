<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> - Aplikasi Modular</title>
    <link rel="stylesheet" href="<?= url("assets/style.css") ?>">
</head>
<body>
<header>
    <h1>Aplikasi Modular PHP</h1>
    <p>Praktikum 10 - PHP OOP | Angger Cakra Wicaksono (312510054)</p>
</header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
<?php if ($pesan = ambilPesan()): ?>
    <div class="pesan <?= e($pesan["jenis"]) ?>"><?= e($pesan["teks"]) ?></div>
<?php endif; ?>
