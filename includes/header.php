<?php
/*
 * أعلى كل صفحة. تحدد الصفحة قبل تضمينه:
 *   $title  عنوان الصفحة
 *   $page   اسم القسم، لتمييزه في القائمة (اختياري)
 *   $styles و $scripts  ملفات إضافية تحتاجها الصفحة (اختياري)
 */
$user = current_user();
$messages = take_flashes();
$page = $page ?? '';
$menu = [
    'campaigns' => ['campaigns.php', 'الحملات'],
    'volunteer' => ['volunteer.php', 'التطوّع'],
    'donate'    => ['donate.php', 'التبرعات'],
    'community' => ['community.php', 'المجتمع'],
    'map'       => ['map.php', 'الخريطة'],
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <title><?= e($title === config('site_name') ? $title : $title . ' | ' . config('site_name')) ?></title>
    <link rel="icon" href="<?= asset('img/favicon.png') ?>">
    <?php foreach ($styles ?? [] as $style): ?>
        <link rel="stylesheet" href="<?= asset($style) ?>">
    <?php endforeach; ?>
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <script>
        // قبل رسم الصفحة، حتى لا يومض اللون الفاتح لمن اختار الوضع الداكن
        try { document.documentElement.dataset.theme = localStorage.getItem('yalla-theme') || 'light'; } catch (e) {}
    </script>
</head>
<body>
<a class="skip" href="#content">انتقل إلى المحتوى</a>

<header class="site-header">
    <div class="wrap bar">
        <a class="brand" href="index.php">
            <img src="<?= asset('img/logo.png') ?>" alt="" width="46" height="46">
            <span><?= e(config('site_name')) ?></span>
        </a>

        <div class="menu" id="menu">
            <nav class="nav" aria-label="القائمة الرئيسية">
                <?php foreach ($menu as $key => [$href, $label]): ?>
                    <a href="<?= $href ?>"<?= $key === $page ? ' aria-current="page"' : '' ?>><?= $label ?></a>
                <?php endforeach; ?>
            </nav>

            <form class="search" action="campaigns.php" role="search">
                <input type="search" name="q" placeholder="ابحث عن حملة أو مدينة" aria-label="ابحث عن حملة أو مدينة"
                       value="<?= $page === 'campaigns' ? e(input('q', 60)) : '' ?>">
                <button aria-label="بحث"><?= icon('search') ?></button>
            </form>

            <div class="account">
                <?php if ($user): ?>
                    <a class="me" href="profile.php"<?= $page === 'profile' ? ' aria-current="page"' : '' ?>>
                        <?= avatar($user) ?>
                        <span class="me-name"><?= e(explode(' ', $user['full_name'])[0]) ?></span>
                        <span class="drops"><?= icon('drop') ?> <b data-my-drops><?= (int) $user['water_drops'] ?></b></span>
                    </a>
                    <form action="actions/logout.php" method="post">
                        <?= csrf_field() ?>
                        <button class="icon-btn" title="تسجيل الخروج" aria-label="تسجيل الخروج"><?= icon('logout') ?></button>
                    </form>
                <?php else: ?>
                    <a class="btn btn-quiet" href="login.php">تسجيل الدخول</a>
                    <a class="btn btn-primary" href="signup.php">حساب جديد</a>
                <?php endif; ?>
            </div>
        </div>

        <button class="icon-btn" id="theme-toggle" aria-label="تبديل الوضع الداكن والفاتح" title="الوضع الداكن / الفاتح">
            <span class="when-light"><?= icon('moon') ?></span>
            <span class="when-dark"><?= icon('sun') ?></span>
        </button>
        <button class="icon-btn menu-toggle" id="menu-toggle" aria-label="القائمة" aria-expanded="false" aria-controls="menu">
            <span class="when-closed"><?= icon('menu') ?></span>
            <span class="when-open"><?= icon('close') ?></span>
        </button>
    </div>
</header>

<div class="toasts" role="status" aria-live="polite">
    <?php foreach ($messages as $message) toast($message['message'], $message['type']); ?>
</div>
<template id="error-template"><?php toast('', 'error'); ?></template>

<main id="content">
