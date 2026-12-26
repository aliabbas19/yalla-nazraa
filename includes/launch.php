<?php
/*
 * يشغّل الموقع على هذا الجهاز ويفتحه في المتصفح، من غير Apache.
 * لا يُستخدم مباشرة: يستدعيه start.bat في ويندوز و start.sh في ماك ولينكس.
 * رسائله بالإنجليزية لأن نافذة الأوامر في ويندوز لا تعرض العربية بشكل صحيح.
 */
if (PHP_SAPI !== 'cli') {
    exit;
}

$root = dirname(__DIR__);
$config = require $root . '/config.php';
$php = realpath(PHP_BINARY) ?: PHP_BINARY;
$is_windows = DIRECTORY_SEPARATOR === '\\';

function is_open(string $host, int $port): bool
{
    $connection = @fsockopen($host, $port, $code, $message, 1);
    if ($connection) {
        fclose($connection);
    }
    return (bool) $connection;
}

function run_in_background(string $command): void
{
    pclose(popen($command, 'r'));
}

echo "\n  Yalla Nazraa\n\n";

// ------------------------------------------------------------ 1. قاعدة البيانات

$is_mysql_on = is_open($config['db_host'], (int) $config['db_port']);

// في XAMPP نشغّل MySQL بأنفسنا إذا كان متوقفاً، بنفس الأمر الموجود في ملفه mysql_start.bat.
// ونجعله يستقبل الاتصال من هذا الجهاز فقط، حتى لا يسأل جدار الحماية في ويندوز عن السماح له.
$xampp = dirname($php, 2);
$mysql = $xampp . '\mysql\bin\mysqld.exe';
if (!$is_mysql_on && $is_windows && is_file($mysql)) {
    echo '  Starting MySQL ';
    run_in_background("start \"MySQL\" /MIN /D \"$xampp\" \"$mysql\" --defaults-file=mysql\\bin\\my.ini --standalone --bind-address=127.0.0.1");
    for ($try = 0; $try < 40 && !$is_mysql_on; $try++) {
        echo '.';
        usleep(500000);
        $is_mysql_on = is_open($config['db_host'], (int) $config['db_port']);
    }
    echo $is_mysql_on ? " ready\n" : "\n";
}
if (!$is_mysql_on) {
    echo "  MySQL is not running. Open XAMPP, press Start next to MySQL,\n  then refresh the page in the browser.\n\n";
}

// ---------------------------------------------------------------- 2. إعدادات PHP

$options = ['upload_max_filesize=12M', 'post_max_size=16M', 'output_buffering=4096'];

// إضافات موجودة مع PHP لكنها غير مفعّلة، مثل gd التي تصغّر الصور
foreach (['pdo_mysql', 'mbstring', 'gd', 'gd2', 'exif'] as $extension) {
    $file = dirname($php) . "/ext/php_$extension.dll";
    if ($is_windows && !extension_loaded(rtrim($extension, '2')) && is_file($file)) {
        $options[] = 'extension="' . str_replace('\\', '/', $file) . '"';
    }
}

// --------------------------------------------------------------- 3. تشغيل الموقع

$port = 8000;
while ($port < 8100 && (is_open('127.0.0.1', $port) || !@stream_socket_server("tcp://127.0.0.1:$port"))) {
    $port++;
}

$command = [$php];
foreach ($options as $option) {
    array_push($command, '-d', $option);
}
array_push($command, '-S', "127.0.0.1:$port", '-t', $root, __DIR__ . '/router.php');

$log = sys_get_temp_dir() . "/yalla-nazraa-$port.log";
$server = proc_open($command, [STDIN, ['file', $log, 'w'], ['redirect', 1]], $pipes, dirname($php));

for ($try = 0; $try < 50 && !is_open('127.0.0.1', $port); $try++) {
    if (!proc_get_status($server)['running']) {
        echo "  The site could not start:\n\n" . file_get_contents($log) . "\n";
        exit(1);
    }
    usleep(100000);
}

$url = "http://127.0.0.1:$port/";
if ($is_windows) {
    run_in_background("start \"\" \"$url\"");
} else {
    run_in_background((PHP_OS_FAMILY === 'Darwin' ? 'open' : 'xdg-open') . " '$url' > /dev/null 2>&1 &");
}

echo "  The site is open at:  $url\n\n";
echo "  Keep this window open while you use the site.\n  Close it when you finish.\n";

proc_close($server); // ينتظر هنا حتى تُغلق النافذة
