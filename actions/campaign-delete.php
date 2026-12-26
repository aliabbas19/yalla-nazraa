<?php
/* حذف حملة، لمن أنشأها فقط */
require dirname(__DIR__) . '/includes/bootstrap.php';
require_post('campaigns.php');
$user = require_login('campaigns.php');

$campaign = row('SELECT id, image_path FROM campaigns WHERE id = ? AND user_id = ?', [input_number('campaign_id'), $user['id']]);
if (!$campaign) {
    fail('لا يمكنك حذف هذه الحملة.', 'campaigns.php');
}

query('DELETE FROM campaigns WHERE id = ?', [$campaign['id']]);
delete_upload($campaign['image_path']);

flash('تم حذف الحملة.');
redirect('campaigns.php');
