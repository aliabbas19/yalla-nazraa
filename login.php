<?php
/* تسجيل الدخول */
require __DIR__ . '/includes/bootstrap.php';
$next = safe_page(input('next', 300));
if (current_user()) {
    redirect($next);
}

$title = 'تسجيل الدخول';
require __DIR__ . '/includes/header.php';
?>

<section class="photo-form" style="background-image: url('<?= asset('img/bg/auth.jpg') ?>')">
    <form class="glass form" action="actions/login.php" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="next" value="<?= e($next) ?>">
        <h1>تسجيل الدخول</h1>
        <label class="field">
            <span>البريد الإلكتروني</span>
            <input type="email" name="email" required autocomplete="email" dir="ltr" value="<?= e(old('email')) ?>">
        </label>
        <label class="field">
            <span>كلمة المرور</span>
            <input type="password" name="password" required autocomplete="current-password" dir="ltr">
        </label>
        <button class="btn btn-primary btn-big">تسجيل الدخول</button>
        <p>ليس لديك حساب؟ <a href="signup.php?next=<?= urlencode($next) ?>">أنشئ حساباً جديداً</a></p>
    </form>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
