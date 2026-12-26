<?php
/* الاستعلامات المشتركة بين أكثر من صفحة */

/**
 * الحملات مع عدد المتطوعين وهل المستخدم الحالي مسجّل فيها.
 * القادمة أولاً (الأقرب فالأبعد)، ثم المنتهية.
 * $where يُكتب في الكود فقط، وقيم المستخدم تمر دائماً عبر $values.
 */
function find_campaigns(string $where = '1', array $values = [], int $limit = 200): array
{
    $user = current_user();
    return rows(
        "SELECT c.*, u.full_name AS owner_name,
                c.starts_on < CURDATE() AS finished,
                (SELECT COUNT(*) FROM volunteers v WHERE v.campaign_id = c.id) AS volunteers,
                EXISTS (SELECT 1 FROM volunteers v WHERE v.campaign_id = c.id AND v.user_id = ?) AS joined
         FROM campaigns c
         LEFT JOIN users u ON u.id = c.user_id
         WHERE $where
         ORDER BY finished, ABS(DATEDIFF(c.starts_on, CURDATE())), c.id DESC
         LIMIT $limit",
        array_merge([$user['id'] ?? 0], $values)
    );
}

/** منشورات المجتمع مع صاحبها وعدد القطرات والتعليقات، الأحدث أولاً */
function find_posts(int $limit, int $skip = 0): array
{
    $user = current_user();
    return rows(
        "SELECT p.*, u.full_name, u.avatar_path,
                (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id) AS likes,
                (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) AS comments,
                EXISTS (SELECT 1 FROM likes l WHERE l.post_id = p.id AND l.user_id = ?) AS liked
         FROM posts p
         JOIN users u ON u.id = p.user_id
         ORDER BY p.created_at DESC, p.id DESC
         LIMIT $limit OFFSET $skip",
        [$user['id'] ?? 0]
    );
}
