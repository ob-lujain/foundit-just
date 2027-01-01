<?php
function photoDirectory(): string
{
    return getenv('FOUND_UPLOAD_DIR') ?: dirname($_SERVER['DOCUMENT_ROOT']) . '/found_it_photos';
}

function savePhoto(array $file): string
{
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
        throw new InvalidArgumentException('Upload a photo up to 2 MiB.');
    }
    $tmp = $file['tmp_name'];
    $info = @getimagesize($tmp);
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    $types = ['image/png'=>'png', 'image/jpeg'=>'jpg'];
    if (!$info || !isset($types[$mime]) || $info['mime'] !== $mime || $info[0] * $info[1] > 20000000) {
        throw new InvalidArgumentException('Choose a PNG or JPEG up to 20 megapixels.');
    }
    $dir = photoDirectory();
    $name = bin2hex(random_bytes(16)) . '.' . $types[$mime];
    if ((!is_dir($dir) && !@mkdir($dir, 0700, true)) || !move_uploaded_file($tmp, "$dir/$name")) {
        throw new InvalidArgumentException('Photo could not be saved. Try again or submit without a photo.');
    }
    return 'photo.php?file=' . $name;
}

function removePhoto(?string $path): void
{
    if (preg_match('/^photo[.]php[?]file=([a-f0-9]{32}[.](jpg|png))$/D', $path ?? '', $parts)) {
        $file = photoDirectory() . '/' . $parts[1];
        if (is_file($file) && !@unlink($file)) error_log('FoundIt photo cleanup failed');
    }
}
