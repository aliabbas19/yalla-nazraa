<?php
/* المجتمع: صور الأعضاء، الإعجاب بقطرات الماء، والتعليقات */
require __DIR__ . '/includes/bootstrap.php';

const POSTS_PER_PAGE = 8;
$number = max(1, input_number('page'));
$posts = find_posts(POSTS_PER_PAGE + 1, ($number - 1) * POSTS_PER_PAGE); // منشور إضافي لنعرف هل توجد صفحة تالية
$has_next = count($posts) > POSTS_PER_PAGE;
$posts = array_slice($posts, 0, POSTS_PER_PAGE);

// تعليقات كل المنشورات الظاهرة باستعلام واحد
$comments = [];
if ($posts) {
    $ids = implode(',', array_map('intval', array_column($posts, 'id')));
    foreach (rows(
        "SELECT c.*, u.full_name, u.avatar_path FROM comments c
         JOIN users u ON u.id = c.user_id
         WHERE c.post_id IN ($ids) ORDER BY c.commented_at, c.id"
    ) as $comment) {
        $comments[$comment['post_id']][] = $comment;
    }
}

$top_posts = rows(
    'SELECT p.id, u.full_name, u.avatar_path, COUNT(*) * ? AS drops
     FROM posts p
     JOIN users u ON u.id = p.user_id
     JOIN likes l ON l.post_id = p.id
     WHERE p.created_at >= CURDATE() - INTERVAL 7 DAY
     GROUP BY p.id, u.full_name, u.avatar_path
     ORDER BY drops DESC, p.id DESC LIMIT 3',
    [DROPS_PER_LIKE]
);

$title = 'المجتمع';
$page = 'community';
require __DIR__ . '/includes/header.php';
page_head('المجتمع', 'انشر صورة ما زرعته، واسقِ منشورات غيرك بقطرات الماء.', 'community.jpg');
?>

<div class="wrap section community">
    <div class="feed">
        <?php if ($user): ?>
            <form class="card form new-post" action="actions/post-create.php" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <?php photo_picker('image', true, 'اختر صورة لنشرها'); ?>
                <div class="inline-form">
                    <input name="description" required minlength="3" maxlength="500" placeholder="وصف الصورة" aria-label="وصف الصورة" value="<?= e(old('description')) ?>">
                    <button class="btn btn-primary">نشر</button>
                </div>
            </form>
        <?php else: ?>
            <p class="card note">
                <?= icon('camera') ?>
                <span><a href="login.php?next=community.php">سجّل الدخول</a> لتنشر صورك وتعلّق وتجمع قطرات الماء.</span>
            </p>
        <?php endif; ?>

        <?php foreach ($posts as $post): $id = (int) $post['id']; $own = $user && $post['user_id'] === $user['id']; $back = current_page() . '#post-' . $id; ?>
            <article class="card post" id="post-<?= $id ?>">
                <header class="by">
                    <?= avatar($post) ?>
                    <span><b><?= e($post['full_name']) ?></b><br><small><?= time_ago($post['created_at']) ?></small></span>
                    <?php if ($own): ?>
                        <form action="actions/post-delete.php" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="post_id" value="<?= $id ?>">
                            <button class="icon-btn" data-confirm="هل تريد حذف هذا المنشور؟" aria-label="حذف المنشور" title="حذف المنشور"><?= icon('trash') ?></button>
                        </form>
                    <?php endif; ?>
                </header>
                <img class="post-photo" src="<?= e($post['image_path']) ?>" alt="<?= e($post['description']) ?>" loading="lazy">
                <div class="card-body">
                    <p><?= nl2br(e($post['description'])) ?></p>

                    <form class="like-form" action="actions/like.php" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="post_id" value="<?= $id ?>">
                        <input type="hidden" name="back" value="<?= e($back) ?>">
                        <button class="like<?= $post['liked'] ? ' is-liked' : '' ?>"<?= $post['liked'] || $own ? ' disabled' : '' ?>
                                title="<?= $own ? 'منشورك' : ($post['liked'] ? 'أعطيته قطراتك' : 'أعطِ هذا المنشور ' . DROPS_PER_LIKE . ' قطرات') ?>">
                            <?= icon('drop') ?> <b data-post-drops><?= $post['likes'] * DROPS_PER_LIKE ?></b> قطرة
                        </button>
                    </form>

                    <?php if (!empty($comments[$id])): ?>
                        <ul class="comments">
                            <?php foreach ($comments[$id] as $comment): ?>
                                <li>
                                    <?= avatar($comment, 'small') ?>
                                    <div>
                                        <b><?= e($comment['full_name']) ?></b>
                                        <p><?= nl2br(e($comment['comment'])) ?></p>
                                    </div>
                                    <?php if ($user && ($own || $comment['user_id'] === $user['id'])): ?>
                                        <form action="actions/comment-delete.php" method="post">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="comment_id" value="<?= (int) $comment['id'] ?>">
                                            <input type="hidden" name="back" value="<?= e($back) ?>">
                                            <button class="icon-btn" data-confirm="هل تريد حذف هذا التعليق؟" aria-label="حذف التعليق" title="حذف التعليق"><?= icon('close') ?></button>
                                        </form>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if ($user): ?>
                        <form class="inline-form" action="actions/comment-create.php" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="post_id" value="<?= $id ?>">
                            <input type="hidden" name="back" value="<?= e($back) ?>">
                            <input name="comment" required maxlength="500" placeholder="أضف تعليقك" aria-label="أضف تعليقك">
                            <button class="icon-btn" aria-label="إرسال التعليق" title="إرسال"><?= icon('send') ?></button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>

        <?php if (!$posts): ?>
            <?php empty_state('camera', $number > 1 ? 'لا توجد منشورات أخرى.' : 'لا توجد صور بعد. انشر أول صورة.', $number > 1 ? 'community.php' : '', 'العودة إلى أحدث الصور'); ?>
        <?php endif; ?>

        <?php if ($number > 1 || $has_next): ?>
            <nav class="pager" aria-label="صفحات المنشورات">
                <?php if ($number > 1): ?><a class="btn btn-quiet" href="community.php?page=<?= $number - 1 ?>">الأحدث</a><?php endif; ?>
                <?php if ($has_next): ?><a class="btn btn-quiet" href="community.php?page=<?= $number + 1 ?>">الأقدم</a><?php endif; ?>
            </nav>
        <?php endif; ?>
    </div>

    <aside class="community-side">
        <?php if ($user): ?>
            <div class="card tank">
                <?= icon('drop') ?>
                <b data-my-drops><?= (int) $user['water_drops'] ?></b>
                <span>قطرات الماء لديك</span>
                <small>تحصل على <?= DROPS_PER_DAY ?> قطرات كل يوم، وعلى <?= DROPS_PER_LIKE ?> من كل إعجاب بمنشورك.</small>
            </div>
        <?php endif; ?>
        <div class="card top-week">
            <h2 class="small-title"><?= icon('trophy') ?> الأعلى هذا الأسبوع</h2>
            <?php if ($top_posts): ?>
                <ol>
                    <?php foreach ($top_posts as $top): ?>
                        <li>
                            <?= avatar($top) ?>
                            <a href="community.php#post-<?= (int) $top['id'] ?>"><?= e($top['full_name']) ?></a>
                            <span class="drops"><?= icon('drop') ?> <?= (int) $top['drops'] ?></span>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php else: ?>
                <p class="soft">لا توجد قطرات على منشورات هذا الأسبوع بعد.</p>
            <?php endif; ?>
        </div>
    </aside>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
