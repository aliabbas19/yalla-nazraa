<?php
/*
 * الاتصال بقاعدة البيانات.
 * إذا لم تكن القاعدة موجودة ينشئها الموقع بنفسه من مجلد database،
 * فلا حاجة إلى فتح phpMyAdmin أو استيراد أي ملف.
 */

/** الاتصال المشترك بين كل الصفحات */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = db_connect();
        } catch (PDOException $error) {
            error_log((string) $error);
            show_setup_page(db_problem($error), $error->getMessage());
        }
    }
    return $pdo;
}

/** ينفّذ استعلاماً بقيم منفصلة عنه، وهذا ما يمنع حقن SQL */
function query(string $sql, array $values = []): PDOStatement
{
    $statement = db()->prepare($sql);
    $statement->execute($values);
    return $statement;
}

/** كل الصفوف */
function rows(string $sql, array $values = []): array
{
    return query($sql, $values)->fetchAll();
}

/** صف واحد، أو null إذا لم يوجد */
function row(string $sql, array $values = []): ?array
{
    return query($sql, $values)->fetch() ?: null;
}

/** قيمة واحدة، مثل نتيجة COUNT(*) */
function value(string $sql, array $values = [])
{
    return query($sql, $values)->fetchColumn();
}

// ------------------------------------------------------ الاتصال والإنشاء الأول

function db_connect(): PDO
{
    $name = config('db_name');
    try {
        $pdo = db_open($name);
    } catch (PDOException $error) {
        if (!db_error_is($error, 1049)) { // 1049 = القاعدة غير موجودة
            throw $error;
        }
        $pdo = db_open();
        $quoted = '`' . str_replace('`', '``', $name) . '`';
        $pdo->exec("CREATE DATABASE IF NOT EXISTS $quoted CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE $quoted");
    }

    // comments هو آخر جدول يُنشأ، فوجوده يعني أن الإنشاء اكتمل
    if (!$pdo->query("SHOW TABLES LIKE 'comments'")->fetch()) {
        db_install($pdo);
    }
    return $pdo;
}

function db_open(string $name = ''): PDO
{
    // على بعض أجهزة ماك ولينكس يقبل MySQL الاسم localhost ولا يقبل 127.0.0.1
    $hosts = [config('db_host')];
    if ($hosts[0] === '127.0.0.1' && DIRECTORY_SEPARATOR === '/') {
        $hosts[] = 'localhost';
    }

    $first = null;
    foreach ($hosts as $host) {
        $dsn = 'mysql:host=' . $host . ';port=' . (int) config('db_port') . ';charset=utf8mb4'
            . ($name !== '' ? ';dbname=' . $name : '');
        try {
            $pdo = new PDO($dsn, config('db_user'), config('db_pass'), [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            // نفس توقيت الموقع، ورفض البيانات الناقصة بدل حفظها مشوّهة
            $pdo->exec("SET time_zone = '" . date('P') . "', NAMES utf8mb4 COLLATE utf8mb4_unicode_ci,"
                . " SESSION sql_mode = 'STRICT_TRANS_TABLES,NO_ENGINE_SUBSTITUTION'");
            return $pdo;
        } catch (PDOException $error) {
            if (db_error_is($error, 1049)) {
                throw $error;
            }
            $first = $first ?? $error;
        }
    }
    throw $first;
}

function db_install(PDO $pdo): void
{
    // قفل حتى لا تُنشأ البيانات مرتين إذا فُتحت صفحتان معاً عند أول تشغيل
    $pdo->query("SELECT GET_LOCK('yalla_nazraa_install', 20)")->fetch();
    try {
        if (!$pdo->query("SHOW TABLES LIKE 'comments'")->fetch()) {
            db_run_file($pdo, ROOT . '/database/schema.sql');
            if (config('demo_data')) {
                $pdo->beginTransaction();
                db_run_file($pdo, ROOT . '/database/demo.sql');
                $pdo->commit();
            }
        }
    } finally {
        $pdo->query("SELECT RELEASE_LOCK('yalla_nazraa_install')")->fetch();
    }
}

function db_run_file(PDO $pdo, string $file): void
{
    $sql = preg_replace('/^\s*--.*$/m', '', file_get_contents($file));
    foreach (preg_split('/;\s*(\R|$)/', $sql) as $command) {
        if (trim($command) !== '') {
            $pdo->exec($command);
        }
    }
}

function db_error_is(PDOException $error, int $code): bool
{
    return (int) $error->getCode() === $code || strpos($error->getMessage(), "[$code]") !== false;
}

/** يترجم خطأ الاتصال إلى مشكلة تشرحها صفحة الإعداد */
function db_problem(PDOException $error): string
{
    foreach ([2002 => 'offline', 2003 => 'offline', 2006 => 'offline', 1045 => 'password', 1698 => 'password', 1044 => 'permission'] as $code => $problem) {
        if (db_error_is($error, $code)) {
            return $problem;
        }
    }
    return 'other';
}
