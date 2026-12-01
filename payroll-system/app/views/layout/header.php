<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(Csrf::token()) ?>">
    <title><?= e($title ?? config('app.name')) ?> | <?= e(config('app.name')) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body id="top">
<header class="site-header">
    <div class="container bar">
        <a class="brand" href="<?= e(url('dashboard')) ?>"><?= e(config('app.name')) ?></a>
        <?php if ($user): ?>
        <button class="nav-toggle" type="button" aria-controls="main-nav" aria-expanded="false" aria-label="Toggle menu">&#9776;</button>
        <nav id="main-nav" aria-label="Main">
            <a href="<?= e(url('dashboard')) ?>">Dashboard</a>
            <?php if (in_array($user['role'], ['admin', 'hr'], true)): ?>
                <a href="<?= e(url('employees')) ?>">Employees</a>
                <a href="<?= e(url('salaries')) ?>">Salaries</a>
                <a href="<?= e(url('payslips')) ?>">Payslips</a>
            <?php else: ?>
                <a href="<?= e(url('payslips')) ?>">My payslips</a>
            <?php endif; ?>
            <?php if ($user['role'] === 'admin'): ?>
                <a href="<?= e(url('users')) ?>">Users</a>
            <?php endif; ?>
            <form method="post" action="<?= e(url('auth/logout')) ?>" class="inline">
                <?= csrf_field() ?>
                <button type="submit" class="link-btn">Sign out (<?= e($user['username']) ?>)</button>
            </form>
        </nav>
        <?php endif; ?>
    </div>
</header>
<main class="container">
<?php foreach ($flashes as $f): ?>
    <div class="alert <?= e($f['type']) ?>" role="status"><?= e($f['msg']) ?></div>
<?php endforeach; ?>
