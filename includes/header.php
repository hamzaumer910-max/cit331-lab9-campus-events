<?php
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'Campus Events Manager';
$activePage = $activePage ?? '';
$navigation = [
    'arrays.php' => 'Arrays',
    'events.php' => 'Events',
    'add.php' => 'Add Event',
    'live.html' => 'Live Demo',
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Campus Events Manager</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-content">
            <a class="brand" href="events.php">Campus Events Manager</a>
            <nav aria-label="Main navigation">
                <?php foreach ($navigation as $file => $label): ?>
                    <a href="<?= e($file) ?>" class="<?= $activePage === $file ? 'active' : '' ?>"<?= $activePage === $file ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>
    <main class="container">
        <h1><?= e($pageTitle) ?></h1>
