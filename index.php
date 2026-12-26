<?php
/* الصفحة الرئيسية */
require __DIR__ . '/includes/bootstrap.php';

$stats = row(
    'SELECT (SELECT COUNT(*) FROM campaigns) AS campaigns,
            (SELECT COUNT(DISTINCT user_id) FROM volunteers) AS volunteers,
            (SELECT COALESCE(SUM(quantity), 0) FROM donations) AS trees,
            (SELECT COUNT(*) FROM posts) AS posts'
);
$campaigns = find_campaigns('c.starts_on >= CURDATE()', [], 3);
$posts = find_posts(3);

$title = config('site_name');
$page = 'home';
require __DIR__ . '/includes/header.php';
?>

<section class="hero" style="background-image: url('<?= asset('img/bg/hero.jpg') ?>')">
    <div class="wrap hero-grid">
        <div class="hero-text">
            <h1>لجعل الكوكب مكانًا أفضل</h1>
            <p>اختر حملة تشجير قريبة منك وسجّل بها، أو تبرّع بشجرة من مشتل في مدينتك.</p>
            <div class="actions">
                <a class="btn btn-primary btn-big" href="volunteer.php">تطوّع</a>
                <a class="btn btn-glass btn-big" href="donate.php">تبرّع بشجرة</a>
            </div>
        </div>

        <div class="ring-stage" aria-hidden="true">
            <div class="ring">
                <?php for ($i = 1; $i <= 8; $i++): ?>
                    <img src="<?= asset("img/ring/$i.jpg") ?>" alt="" style="--i: <?= $i ?>" width="280" height="200">
                <?php endfor; ?>
            </div>
        </div>
    </div>
</section>

<section class="wrap" aria-label="إحصائيات الموقع">
    <div class="stats">
        <a href="campaigns.php"><?= icon('sprout') ?><b><?= (int) $stats['campaigns'] ?></b><span>عدد الحملات</span></a>
        <a href="volunteer.php"><?= icon('users') ?><b><?= (int) $stats['volunteers'] ?></b><span>عدد المتطوعين</span></a>
        <a href="donate.php"><?= icon('tree') ?><b><?= (int) $stats['trees'] ?></b><span>الأشجار المتبرَّع بها</span></a>
        <a href="community.php"><?= icon('camera') ?><b><?= (int) $stats['posts'] ?></b><span>صور المجتمع</span></a>
    </div>
</section>

<section class="wrap section">
    <div class="section-head">
        <h2>أقرب الحملات</h2>
        <a class="more" href="campaigns.php">كل الحملات <?= icon('next') ?></a>
    </div>
    <?php if ($campaigns): ?>
        <div class="grid">
            <?php foreach ($campaigns as $campaign) campaign_card($campaign); ?>
        </div>
    <?php else: ?>
        <?php empty_state('sprout', 'لا توجد حملات قادمة الآن. ابدأ أنت الحملة الأولى.', 'campaign-new.php', 'أنشئ حملة'); ?>
    <?php endif; ?>
</section>

<section class="band">
    <div class="wrap band-grid">
        <div>
            <h2>انضم إلى المتطوّعين</h2>
            <p>اختر مدينتك، وشاهد الحملات القادمة فيها، وسجّل بضغطة واحدة. وإذا لم تجد حملة في منطقتك فأنشئها أنت.</p>
            <div class="actions">
                <a class="btn btn-primary" href="volunteer.php">اختر مدينتك</a>
                <a class="btn btn-glass" href="campaign-new.php">أنشئ حملة</a>
            </div>
        </div>
        <div class="gallery">
            <?php for ($i = 1; $i <= 3; $i++): ?>
                <img src="<?= asset("img/gallery/$i.jpg") ?>" alt="متطوعون يزرعون الشتلات" width="900" height="600" loading="lazy">
            <?php endfor; ?>
        </div>
    </div>
</section>

<?php if ($posts): ?>
<section class="wrap section">
    <div class="section-head">
        <h2>من صور المجتمع</h2>
        <a class="more" href="community.php">كل الصور <?= icon('next') ?></a>
    </div>
    <div class="grid">
        <?php foreach ($posts as $post): ?>
            <a class="card snap" href="community.php#post-<?= (int) $post['id'] ?>">
                <img src="<?= e($post['image_path']) ?>" alt="" loading="lazy">
                <div class="card-body">
                    <p class="clamp"><?= e($post['description']) ?></p>
                    <div class="by">
                        <?= avatar($post) ?>
                        <span><?= e($post['full_name']) ?></span>
                        <span class="drops"><?= icon('drop') ?> <?= $post['likes'] * DROPS_PER_LIKE ?></span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="about" id="about">
    <div class="wrap about-grid">
        <div>
            <h2>عن <?= e(config('site_name')) ?></h2>
            <p>مهمتنا هي جعل العالم مكانًا أكثر اخضرارًا من خلال الممارسات المستدامة والمشاركة المجتمعية. نجمع في مكان واحد حملات التشجير والمتطوعين والمشاتل، حتى تصل الشتلة إلى من يزرعها ويسقيها.</p>
        </div>
        <ol class="steps">
            <li>
                <h3>أنشئ حسابك</h3>
                <p>اسمك وبريدك ومدينتك تكفي للبداية.</p>
            </li>
            <li>
                <h3>ازرع أو تبرّع</h3>
                <p>سجّل في حملة تشجير، أو تبرّع بأشجار من مشتل في مدينتك.</p>
            </li>
            <li>
                <h3>شارك واجمع القطرات</h3>
                <p>انشر صورة ما زرعته. تحصل على <?= DROPS_PER_DAY ?> قطرات ماء كل يوم، وكل إعجاب ينقل <?= DROPS_PER_LIKE ?> قطرات إلى صاحب المنشور.</p>
            </li>
        </ol>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
