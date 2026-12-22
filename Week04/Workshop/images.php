<?php
declare(strict_types=1);

const UPLOAD_DIR = __DIR__ . '/uploads/';
const IMAGE_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

function imageExists(?string $name): bool
{
    return $name !== null && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $name)
        && is_file(UPLOAD_DIR . $name);
}

function removeImage(?string $name): void
{
    if (imageExists($name) && !@unlink(UPLOAD_DIR . $name)) {
        error_log('Could not remove workshop image ' . $name);
    }
}

// Never use the browser's filename, extension or declared MIME type.
function saveUpload(?array $file): ?string
{
    if ($file === null || ($file['error'] ?? null) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $error = $file['error'] ?? null;
    if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
        throw new RuntimeException('The image exceeds the upload limit (maximum 2 MB).');
    }
    $temp = $file['tmp_name'] ?? null;
    if ($error !== UPLOAD_ERR_OK || !is_string($temp) || !is_uploaded_file($temp)) {
        throw new RuntimeException('Upload failed. Please select one image and try again.');
    }
    $size = filesize($temp);
    if (!$size || $size > 2 * 1024 * 1024) {
        throw new RuntimeException('Choose a non-empty image of at most 2 MB.');
    }
    if (!class_exists('finfo')) {
        throw new RuntimeException('The server needs the PHP Fileinfo extension to check images.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temp);
    $info = @getimagesize($temp);
    if (!isset(IMAGE_TYPES[$mime]) || !$info || $info['mime'] !== $mime
        || $info[0] < 1 || $info[1] < 1) {
        throw new RuntimeException('Only JPG, PNG or WebP images are allowed.');
    }

    // Use a decoder as an additional check when the server supports the format.
    $decoder = ['jpg' => 'imagecreatefromjpeg', 'png' => 'imagecreatefrompng', 'webp' => 'imagecreatefromwebp'][IMAGE_TYPES[$mime]];
    if (function_exists($decoder) && $info[0] * $info[1] <= 12000000 && !@$decoder($temp)) {
        throw new RuntimeException('The image could not be decoded. Choose a different file.');
    }

    $name = bin2hex(random_bytes(16)) . '.' . IMAGE_TYPES[$mime];
    if (!is_dir(UPLOAD_DIR) || !@move_uploaded_file($temp, UPLOAD_DIR . $name)) {
        throw new RuntimeException('Could not save the image. Check the uploads folder permissions.');
    }
    return $name;
}
