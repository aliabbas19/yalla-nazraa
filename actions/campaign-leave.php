<?php
/* انسحاب المستخدم من حملة سجّل فيها */
require dirname(__DIR__) . '/includes/bootstrap.php';
$back = safe_page(input('back', 300), 'campaigns.php');
require_post($back);
$user = require_login($back);

query('DELETE FROM volunteers WHERE campaign_id = ? AND user_id = ?', [input_number('campaign_id'), $user['id']]);

flash('تم إلغاء تسجيلك في الحملة.', 'info');
redirect($back);
