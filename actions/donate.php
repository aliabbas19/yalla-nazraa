<?php
/* تسجيل تبرع بأشجار من مشتل. الموقع يسجّل التبرع فقط ولا يستلم أي مبلغ. */
require dirname(__DIR__) . '/includes/bootstrap.php';
$back = safe_page(input('back', 300), 'donate.php');
require_post($back);
$user = require_login($back);

$tree     = input('tree', 50);
$quantity = input_number('quantity');
$nursery  = row(
    'SELECT n.id, n.name FROM nurseries n
     JOIN nursery_trees t ON t.nursery_id = n.id
     WHERE n.id = ? AND t.tree_type = ?',
    [input_number('nursery_id'), $tree]
);

if (!$nursery) {
    fail('هذه الشجرة غير متوفرة في المشتل المختار.', $back);
}
if ($quantity < 1 || $quantity > 100) {
    fail('اختر عدداً من 1 إلى 100 شجرة.', $back);
}

query(
    'INSERT INTO donations (user_id, nursery_id, tree_type, quantity) VALUES (?, ?, ?, ?)',
    [$user['id'], $nursery['id'], $tree, $quantity]
);

flash('شكراً لك! سجّلنا تبرعك: ' . trees_label($quantity) . ' (' . $tree . ') من ' . $nursery['name'] . '.');
redirect($back);
