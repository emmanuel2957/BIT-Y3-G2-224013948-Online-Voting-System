<?php
/**
 * File: views/layouts/header.php
 * Purpose: shared page start: <head>, modern top header, sidebar (when logged in), flash messages.
 * Included by: render() and show_error_page() in app/helpers/functions.php.
 */
$currentUser = auth_user();
$currentRole = auth_role();
$flashMessages = flash_get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? APP_NAME) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>

<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="<?= e(url($currentUser ? dashboard_path($currentRole) : 'index.php')) ?>">
            <span class="brand-mark" aria-hidden="true"><?= icon('ballot') ?></span>
            <span class="brand-text"><?= e(APP_NAME) ?><small>Secure digital elections</small></span>
        </a>

        <button class="nav-toggle" id="navToggle" type="button" aria-label="Toggle menu" aria-expanded="false" aria-controls="mainNav">
            <span></span><span></span><span></span>
        </button>

        <nav class="main-nav" id="mainNav" aria-label="Main navigation">
            <?php if (!$currentUser): ?>
                <a class="nav-link<?= nav_active(['/index.php', '/']) ?>" href="<?= e(url('index.php')) ?>"><?= icon('home') ?>Home</a>
                <a class="nav-link<?= nav_active(['/about.php']) ?>" href="<?= e(url('about.php')) ?>"><?= icon('info') ?>About</a>
                <a class="nav-link<?= nav_active(['/login.php']) ?>" href="<?= e(url('login.php')) ?>"><?= icon('login') ?>Login</a>
                <a class="btn btn-accent btn-sm" href="<?= e(url('register.php')) ?>">Register to vote</a>
            <?php else: ?>
                <div class="user-chip">
                    <span class="avatar" aria-hidden="true"><?= e(initials($currentUser['username'])) ?></span>
                    <span class="user-meta">
                        <strong><?= e($currentUser['username']) ?></strong>
                        <small><?= e(ucfirst($currentRole)) ?></small>
                    </span>
                </div>
                <form method="post" action="<?= e(url('logout.php')) ?>" class="inline-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-ghost btn-sm"><?= icon('logout') ?>Log out</button>
                </form>
            <?php endif; ?>
        </nav>
    </div>
</header>

<div class="shell<?= $currentUser ? ' has-sidebar' : '' ?>">
    <?php if ($currentUser) { require VIEW_PATH . '/layouts/sidebar.php'; } ?>

    <main id="main" class="content">
        <?php foreach ($flashMessages as $flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>" role="status">
                <span><?= e($flash['message']) ?></span>
                <button type="button" class="alert-close" aria-label="Dismiss message">&times;</button>
            </div>
        <?php endforeach; ?>
