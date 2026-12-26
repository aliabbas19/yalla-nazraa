<?php
/* إنشاء حساب */
require __DIR__ . '/includes/bootstrap.php';
if (current_user()) {
    redirect('index.php');
}

$title = 'إنشاء حساب';
require __DIR__ . '/includes/header.php';
?>

<section class="photo-form" style="background-image: url('<?= asset('img/bg/auth.jpg') ?>')">
    <form class="glass form" action="actions/signup.php" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="next" value="<?= e(safe_page(old('next', input('next', 300)))) ?>">
        <h1>إنشاء حساب</h1>
        <label class="field">
            <span>الاسم الكامل</span>
            <input name="full_name" required minlength="3" maxlength="100" autocomplete="name" value="<?= e(old('full_name')) ?>">
        </label>
        <label class="field">
            <span>البريد الإلكتروني</span>
            <input type="email" name="email" required maxlength="150" autocomplete="email" dir="ltr" value="<?= e(old('email')) ?>">
        </label>
        <div class="field-row">
            <label class="field">
                <span>كلمة المرور</span>
                <input type="password" name="password" required minlength="8" autocomplete="new-password" dir="ltr">
            </label>
            <label class="field">
                <span>تأكيد كلمة المرور</span>
                <input type="password" name="password_confirm" required minlength="8" autocomplete="new-password" dir="ltr">
            </label>
        </div>
        <div class="field-row">
            <label class="field">
                <span>المدينة</span>
                <select name="city" required>
                    <option value="">اختر المدينة</option>
                    <?php options(array_keys(cities()), old('city')); ?>
                </select>
            </label>
            <label class="field">
                <span>رقم الهاتف <small>(اختياري)</small></span>
                <input type="tel" name="phone" maxlength="20" autocomplete="tel" dir="ltr" value="<?= e(old('phone')) ?>">
            </label>
        </div>
        <div class="field">
            <span>صورتك الشخصية <small>(اختياري)</small></span>
            <?php photo_picker('avatar'); ?>
        </div>
        <button class="btn btn-primary btn-big">إنشاء حساب</button>
        <p>لديك حساب بالفعل؟ <a href="login.php">سجّل الدخول</a></p>
    </form>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
