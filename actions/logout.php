<?php
/* تسجيل الخروج */
require dirname(__DIR__) . '/includes/bootstrap.php';
require_post();

log_out();
flash('تم تسجيل الخروج.', 'info');
redirect('index.php');
