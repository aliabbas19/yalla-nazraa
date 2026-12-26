<?php
/* تسجيل الدخول والمستخدم الحالي */

/** بيانات المستخدم المسجّل، أو null إذا كان زائراً */
function current_user(): ?array
{
    static $user = false;
    if ($user === false) {
        $user = null;
        if (!empty($_SESSION['user_id'])) {
            grant_daily_drops((int) $_SESSION['user_id']);
            $user = row('SELECT * FROM users WHERE id = ?', [$_SESSION['user_id']]);
        }
    }
    return $user;
}

/** للصفحات والأوامر التي تحتاج إلى حساب */
function require_login(string $back = ''): array
{
    $user = current_user();
    if ($user === null) {
        if (wants_json()) {
            send_json(['ok' => false, 'message' => 'سجّل الدخول أولاً.'], 401);
        }
        flash('سجّل الدخول أولاً للمتابعة.', 'info');
        redirect('login.php?next=' . urlencode($back !== '' ? $back : current_page()));
    }
    return $user;
}

function log_in(int $user_id): void
{
    session_regenerate_id(true); // رقم جلسة جديد حتى لا تُستغل الجلسة القديمة
    $_SESSION['user_id'] = $user_id;
}

function log_out(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
}

/** 10 قطرات ماء لكل عضو مرة واحدة في اليوم، حتى لو خرج ودخل من جديد */
function grant_daily_drops(int $user_id): void
{
    $granted = query(
        'UPDATE users SET water_drops = water_drops + ?, last_drops_on = CURDATE()
         WHERE id = ? AND (last_drops_on IS NULL OR last_drops_on < CURDATE())',
        [DROPS_PER_DAY, $user_id]
    )->rowCount();

    if ($granted) {
        flash('حصلت على ' . DROPS_PER_DAY . ' قطرات ماء جديدة لهذا اليوم 💧', 'info');
    }
}
