<?php /* تظهر عند حدوث خطأ غير متوقع (انظر show_error_page) */ ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>حدث خطأ</title>
    <link rel="stylesheet" href="<?= root_link() . asset('css/style.css') ?>">
</head>
<body class="message-page">
    <main class="message-box">
        <h1>حدث خطأ غير متوقع</h1>
        <p>لم نتمكن من إكمال طلبك. ارجع إلى الصفحة السابقة وحاول مرة أخرى.</p>
        <p><a class="btn btn-primary" href="<?= root_link() ?>index.php">الصفحة الرئيسية</a></p>
        <?php if ($details !== ''): ?>
            <pre dir="ltr"><?= e($details) ?></pre>
        <?php endif; ?>
    </main>
</body>
</html>
