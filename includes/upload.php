<?php
/* رفع الصور وحفظها بأمان */

const UPLOAD_MAX_BYTES = 10 * 1024 * 1024;

/** هل اختار المستخدم صورة في هذا الحقل؟ */
function has_upload(string $field): bool
{
    return isset($_FILES[$field]['error']) && $_FILES[$field]['error'] !== UPLOAD_ERR_NO_FILE;
}

/**
 * يتأكد أن الملف صورة فعلاً ثم يحفظه في uploads باسم عشوائي، ويرجع مساره.
 * الاسم والامتداد لا يأتيان من المستخدم أبداً، لذلك لا يمكن رفع ملف PHP.
 *
 * $square: يقص الصورة مربعة (للصور الشخصية)
 */
function save_upload(string $field, string $folder, int $max_side = 1600, bool $square = false): string
{
    $file = $_FILES[$field] ?? [];
    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;

    if (is_array($error) || $error === UPLOAD_ERR_NO_FILE) {
        throw new UploadProblem('اختر صورة أولاً.');
    }
    if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE || ($file['size'] ?? 0) > UPLOAD_MAX_BYTES) {
        throw new UploadProblem('حجم الصورة أكبر من المسموح (10 ميغابايت).');
    }
    if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        throw new UploadProblem('لم يكتمل رفع الصورة. حاول مرة أخرى.');
    }

    // النوع الحقيقي من محتوى الملف، وليس من اسمه
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif'];
    $info = @getimagesize($file['tmp_name']);
    if (!$info || !isset($types[$info[2]])) {
        throw new UploadProblem('الملف ليس صورة. الأنواع المقبولة: JPG و PNG و WEBP و GIF.');
    }
    [$width, $height, $type] = $info;
    if ($width < 1 || $height < 1 || $width * $height > 60000000) {
        throw new UploadProblem('أبعاد الصورة كبيرة جداً.');
    }

    $dir = 'uploads/' . $folder;
    if (!is_dir(ROOT . '/' . $dir) && !@mkdir(ROOT . '/' . $dir, 0775, true) && !is_dir(ROOT . '/' . $dir)) {
        throw new UploadProblem('لا يمكن الحفظ في مجلد uploads. تأكد من صلاحيات الكتابة عليه.');
    }
    $name = $dir . '/' . bin2hex(random_bytes(12));

    // إذا كانت مكتبة GD مفعّلة نصغّر الصورة ونحذف منها البيانات المخفية مثل موقع التصوير
    $smaller = shrink_image($file['tmp_name'], $type, $max_side, $square);
    if ($smaller !== null) {
        if (@file_put_contents(ROOT . "/$name.jpg", $smaller) === false) {
            throw new UploadProblem('لا يمكن الحفظ في مجلد uploads. تأكد من صلاحيات الكتابة عليه.');
        }
        return "$name.jpg";
    }

    $path = $name . '.' . $types[$type];
    if (!@move_uploaded_file($file['tmp_name'], ROOT . '/' . $path)) {
        throw new UploadProblem('لا يمكن الحفظ في مجلد uploads. تأكد من صلاحيات الكتابة عليه.');
    }
    return $path;
}

/** يرجع الصورة بصيغة JPEG بحجم مناسب، أو null إذا كانت GD غير مفعّلة */
function shrink_image(string $path, int $type, int $max_side, bool $square): ?string
{
    $readers = [IMAGETYPE_JPEG => 'imagecreatefromjpeg', IMAGETYPE_PNG => 'imagecreatefrompng',
        IMAGETYPE_WEBP => 'imagecreatefromwebp', IMAGETYPE_GIF => 'imagecreatefromgif'];
    if (!function_exists('imagecreatetruecolor') || !function_exists($readers[$type])) {
        return null;
    }

    // صور الهواتف الحديثة تحتاج إلى ذاكرة أكثر أثناء التصغير
    $limit = ini_get('memory_limit');
    if (substr($limit, -1) === 'M' && (int) $limit < 512) {
        @ini_set('memory_limit', '512M');
    }

    $source = @$readers[$type]($path);
    if (!$source) {
        throw new UploadProblem('الصورة تالفة ولا يمكن قراءتها.');
    }

    // صور الهاتف تُحفظ مائلة مع ملاحظة بالاتجاه الصحيح: نطبّق الملاحظة على الصورة نفسها
    if ($type === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
        $turn = [3 => 180, 6 => 270, 8 => 90][@exif_read_data($path)['Orientation'] ?? 0] ?? 0;
        if ($turn) {
            $source = imagerotate($source, $turn, 0);
        }
    }

    $width = imagesx($source);
    $height = imagesy($source);
    $x = $y = 0;
    if ($square) {
        $side = min($width, $height);
        $x = intdiv($width - $side, 2);
        $y = intdiv($height - $side, 2);
        $width = $height = $side;
    }
    $scale = min(1, $max_side / max($width, $height));
    $new_width = max(1, (int) round($width * $scale));
    $new_height = max(1, (int) round($height * $scale));

    $image = imagecreatetruecolor($new_width, $new_height);
    imagefill($image, 0, 0, imagecolorallocate($image, 255, 255, 255)); // خلفية بيضاء للصور الشفافة
    imagecopyresampled($image, $source, 0, 0, $x, $y, $new_width, $new_height, $width, $height);

    ob_start();
    imagejpeg($image, null, 82);
    return ob_get_clean();
}

/** يحذف صورة رفعها مستخدم. لا يلمس صور الموقع نفسه الموجودة في assets */
function delete_upload(?string $path): void
{
    if ($path && preg_match('~^uploads/[a-z]+/[a-f0-9]{24}\.(jpg|png|webp|gif)$~', $path)) {
        @unlink(ROOT . '/' . $path);
    }
}

/** خطأ في الصورة المرفوعة، رسالته مكتوبة لتظهر للمستخدم */
class UploadProblem extends Exception
{
}
