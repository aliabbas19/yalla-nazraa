<?php
/* دوال عامة تستخدمها كل الصفحات */

// ---------------------------------------------------------------- الإعدادات

function config(string $key)
{
    static $config = null;
    if ($config === null) {
        $config = require ROOT . '/config.php';
    }
    return $config[$key] ?? null;
}

// ------------------------------------------------------------ النصوص والروابط

/** يجهّز أي نص قادم من المستخدم للعرض داخل HTML بأمان */
function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/**
 * كل روابط الموقع نسبية، فيعمل مهما كان اسم مجلده أو مكانه.
 * هذه بداية الرابط إلى مجلد الموقع: فارغة للصفحات، و "../" للملفات داخل actions
 */
function root_link(): string
{
    return basename(dirname($_SERVER['SCRIPT_NAME'] ?? '')) === 'actions' ? '../' : '';
}

/** رابط ملف من مجلد assets، مع رقم يتغيّر عند تعديل الملف حتى يظهر التعديل فوراً */
function asset(string $file): string
{
    $path = ROOT . '/assets/' . $file;
    return 'assets/' . $file . (is_file($path) ? '?v=' . filemtime($path) : '');
}

/** يقص الأطراف ويوحّد الأسطر ويحدد أقصى طول لنص قادم من نموذج */
function input(string $key, int $max = 255): string
{
    $value = $_POST[$key] ?? $_GET[$key] ?? '';
    if (!is_string($value) || !mb_check_encoding($value, 'UTF-8')) {
        return '';
    }
    return mb_substr(trim(str_replace("\r\n", "\n", $value)), 0, $max);
}

/** رقم من نموذج أو رابط، حتى لو كُتب بالأرقام العربية ٠١٢٣ */
function input_number(string $key): int
{
    return max(0, (int) western_digits(input($key, 10)));
}

function western_digits(string $text): string
{
    return str_replace(['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'], range(0, 9), $text);
}

// ------------------------------------------------------------------- التنقل

function redirect(string $page): void
{
    header('Location: ' . root_link() . $page, true, 303);
    exit;
}

/** يقبل صفحة من صفحات الموقع فقط، حتى لا يُستخدم الموقع لتحويل الزائر إلى موقع آخر */
function safe_page(string $page, string $default = 'index.php'): string
{
    return preg_match('~^[a-z][a-z-]*\.php(\?[^\s\\\\#]*)?(#[\w-]+)?$~', $page) ? $page : $default;
}

/** الصفحة الحالية مع بحثها، لاستخدامها في الرجوع إليها بعد تنفيذ أمر */
function current_page(): string
{
    $query = $_SERVER['QUERY_STRING'] ?? '';
    return basename($_SERVER['SCRIPT_NAME']) . ($query !== '' ? '?' . $query : '');
}

function wants_json(): bool
{
    return strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false;
}

function send_json(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// ---------------------------------------------------------- الجلسة والرسائل

function start_session(): void
{
    // في نسخة XAMPP المحمولة قد يشير المسار إلى مجلد غير موجود
    $path = session_save_path();
    $path = $path === '' ? '' : substr($path, (int) strrpos(';' . $path, ';'));
    if ($path !== '' && !is_writable($path)) {
        session_save_path(sys_get_temp_dir());
    }

    session_name('yalla_nazraa');
    session_set_cookie_params([
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/** رسالة تظهر مرة واحدة في الصفحة التالية. النوع: success أو error أو info */
function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'][] = ['message' => $message, 'type' => $type];
}

function take_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

/** يحفظ ما كتبه المستخدم حتى لا يعيد كتابته إذا كان في النموذج خطأ */
function remember_input(array $except = ['password', 'password_confirm', 'current_password', 'csrf']): void
{
    $_SESSION['old'] = array_filter(array_diff_key($_POST, array_flip($except)), 'is_string');
}

function old(string $key, string $default = ''): string
{
    static $old = null;
    if ($old === null) {
        $old = $_SESSION['old'] ?? [];
        unset($_SESSION['old']);
    }
    return $old[$key] ?? $default;
}

// ------------------------------------------------------ حماية النماذج (CSRF)

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

/** تبدأ به كل ملفات actions: يقبل الطلبات القادمة من نماذج الموقع فقط */
function require_post(string $back = 'index.php'): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        redirect($back);
    }

    // إذا تجاوز الملف المرفوع حد السيرفر يصل الطلب فارغاً تماماً
    if (!$_POST && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        fail('حجم الصورة أكبر من المسموح. اختر صورة أصغر.', $back);
    }

    $sent = $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        fail('انتهت صلاحية الصفحة. أعد المحاولة من فضلك.', $back);
    }
}

/** يوقف التنفيذ ويعرض رسالة خطأ للمستخدم */
function fail(string $message, string $back): void
{
    if (wants_json()) {
        send_json(['ok' => false, 'message' => $message], 422);
    }
    flash($message, 'error');
    redirect($back);
}

// ----------------------------------------------------------- الأرقام والتواريخ

/**
 * يكتب العدد مع المعدود بصيغته الصحيحة: متطوع واحد، متطوعان، 3 متطوعين، 11 متطوعاً، 100 متطوع
 * $forms = [المفرد، المثنى، الجمع، التمييز المنصوب]
 */
function count_label(int $n, array $forms): string
{
    [$one, $two, $few, $many] = $forms;
    if ($n === 1) {
        return $one . ' ' . (mb_substr($one, -1) === 'ة' ? 'واحدة' : 'واحد');
    }
    if ($n === 2) {
        return $two;
    }
    $rest = $n % 100;
    if ($rest >= 3 && $rest <= 10) {
        return $n . ' ' . $few;
    }
    if ($rest >= 11) {
        return $n . ' ' . $many;
    }
    return $n . ' ' . $one;
}

function months(): array
{
    return [1 => 'كانون الثاني', 'شباط', 'آذار', 'نيسان', 'أيار', 'حزيران',
        'تموز', 'آب', 'أيلول', 'تشرين الأول', 'تشرين الثاني', 'كانون الأول'];
}

function format_date(string $date): string
{
    $days = ['الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'];
    $time = strtotime($date);
    return $days[(int) date('w', $time)] . ' ' . date('j', $time) . ' ' . months()[(int) date('n', $time)]
        . (date('Y', $time) !== date('Y') ? ' ' . date('Y', $time) : '');
}

function time_ago(string $date): string
{
    $seconds = max(0, time() - strtotime($date));
    if ($seconds < 60) {
        return 'الآن';
    }
    if ($seconds < 3600) {
        return 'قبل ' . count_label(intdiv($seconds, 60), ['دقيقة', 'دقيقتين', 'دقائق', 'دقيقة']);
    }
    if ($seconds < 86400) {
        return 'قبل ' . count_label(intdiv($seconds, 3600), ['ساعة', 'ساعتين', 'ساعات', 'ساعة']);
    }
    if ($seconds < 30 * 86400) {
        return 'قبل ' . count_label(intdiv($seconds, 86400), ['يوم', 'يومين', 'أيام', 'يوماً']);
    }
    return format_date($date);
}

// --------------------------------------------------------------- صفحات الخطأ

function show_error_page(Throwable $error): void
{
    error_log((string) $error);
    if (wants_json()) {
        send_json(['ok' => false, 'message' => 'حدث خطأ غير متوقع. حاول مرة أخرى.'], 500);
    }
    http_response_code(500);
    $details = config('debug') ? (string) $error : '';
    require ROOT . '/includes/error-page.php';
    exit;
}

function show_setup_page(string $problem, string $details = ''): void
{
    http_response_code(503);
    require ROOT . '/includes/setup-page.php';
    exit;
}
