<?php
/* أجزاء HTML تتكرر في أكثر من صفحة */

/** أيقونة من ملف assets/img/icons.svg */
function icon(string $name): string
{
    return '<svg class="icon" aria-hidden="true"><use href="' . asset('img/icons.svg') . '#' . $name . '"></use></svg>';
}

/** صورة المستخدم، أو أول حرف من اسمه إذا لم يرفع صورة */
function avatar(array $user, string $size = ''): string
{
    $class = 'avatar' . ($size !== '' ? ' avatar-' . $size : '');
    if (!empty($user['avatar_path'])) {
        return '<img class="' . $class . '" src="' . e($user['avatar_path']) . '" alt="" loading="lazy">';
    }
    $tone = crc32($user['full_name']) % 5 + 1;
    return '<span class="' . $class . ' tone-' . $tone . '" aria-hidden="true">'
        . e(mb_substr($user['full_name'], 0, 1)) . '</span>';
}

/** شريط الصورة والعنوان في أعلى الصفحات الداخلية */
function page_head(string $title, string $text, string $photo): void
{
    ?>
    <section class="page-head" style="background-image: url('<?= asset('img/bg/' . $photo) ?>')">
        <div class="wrap">
            <h1><?= e($title) ?></h1>
            <p><?= e($text) ?></p>
        </div>
    </section>
    <?php
}

function campaign_image(array $campaign): string
{
    return e($campaign['image_path'] ?: 'assets/img/gallery/3.jpg');
}

function volunteers_label(int $count): string
{
    return $count === 0 ? 'لا متطوعين بعد' : count_label($count, ['متطوع', 'متطوعان', 'متطوعين', 'متطوعاً']);
}

function trees_label(int $count): string
{
    return count_label($count, ['شجرة', 'شجرتان', 'أشجار', 'شجرة']);
}

/** زر التسجيل في الحملة أو الانسحاب منها، حسب حالة المستخدم */
function join_button(array $campaign): void
{
    if ($campaign['finished']) {
        echo '<span class="badge">انتهت الحملة</span>';
        return;
    }
    if (current_user() === null) {
        echo '<a class="btn btn-primary" href="login.php?next=' . urlencode('campaign.php?id=' . $campaign['id']) . '">سجّل الدخول للمشاركة</a>';
        return;
    }
    ?>
    <form action="actions/<?= $campaign['joined'] ? 'campaign-leave' : 'campaign-join' ?>.php" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="campaign_id" value="<?= (int) $campaign['id'] ?>">
        <input type="hidden" name="back" value="<?= e(current_page()) ?>">
        <?php if ($campaign['joined']): ?>
            <button class="btn btn-quiet" data-confirm="هل تريد الانسحاب من هذه الحملة؟"><?= icon('check') ?> أنت مسجّل</button>
        <?php else: ?>
            <button class="btn btn-primary">سجّل في الحملة</button>
        <?php endif; ?>
    </form>
    <?php
}

function campaign_card(array $campaign): void
{
    $time = strtotime($campaign['starts_on']);
    $link = 'campaign.php?id=' . (int) $campaign['id'];
    ?>
    <article class="card campaign<?= $campaign['finished'] ? ' is-finished' : '' ?>">
        <a class="campaign-photo" href="<?= $link ?>" tabindex="-1" aria-hidden="true">
            <img src="<?= campaign_image($campaign) ?>" alt="" loading="lazy">
            <span class="date-leaf">
                <b><?= date('j', $time) ?></b>
                <span><?= months()[(int) date('n', $time)] ?></span>
            </span>
        </a>
        <div class="card-body">
            <h3><a href="<?= $link ?>"><?= e($campaign['title']) ?></a></h3>
            <p class="clamp"><?= e($campaign['description']) ?></p>
            <ul class="facts">
                <li><?= icon('pin') ?> <?= e($campaign['city'] . '، ' . $campaign['area']) ?></li>
                <li><?= icon('users') ?> <?= volunteers_label((int) $campaign['volunteers']) ?></li>
            </ul>
            <div class="card-end"><?php join_button($campaign); ?></div>
        </div>
    </article>
    <?php
}

/** رسالة تظهر عندما لا توجد نتائج، مع الخطوة التالية المقترحة */
function empty_state(string $icon, string $text, string $link = '', string $link_text = ''): void
{
    ?>
    <div class="empty">
        <?= icon($icon) ?>
        <p><?= e($text) ?></p>
        <?php if ($link !== ''): ?>
            <a class="btn btn-primary" href="<?= e($link) ?>"><?= e($link_text) ?></a>
        <?php endif; ?>
    </div>
    <?php
}

/** رسالة صغيرة تظهر أسفل الشاشة. النوع: success أو error أو info */
function toast(string $message, string $type): void
{
    $icons = ['success' => 'check', 'error' => 'alert', 'info' => 'info'];
    ?>
    <div class="toast toast-<?= e($type) ?>">
        <?= icon($icons[$type]) ?>
        <span><?= e($message) ?></span>
        <button aria-label="إغلاق"><?= icon('close') ?></button>
    </div>
    <?php
}

/** حقل اختيار صورة مع معاينتها قبل الرفع */
function photo_picker(string $name, bool $required = false, string $text = 'اختر صورة'): void
{
    ?>
    <label class="photo-picker">
        <input type="file" name="<?= $name ?>" accept="image/jpeg,image/png,image/webp,image/gif"<?= $required ? ' required' : '' ?>>
        <span class="photo-hint"><?= icon('image') ?> <b><?= e($text) ?></b> <small>JPG أو PNG، حتى 10 ميغابايت</small></span>
        <img alt="معاينة الصورة المختارة" hidden>
    </label>
    <?php
}

/** خيارات قائمة منسدلة */
function options(array $values, string $selected): void
{
    foreach ($values as $value) {
        echo '<option' . ($value === $selected ? ' selected' : '') . '>' . e($value) . '</option>';
    }
}
