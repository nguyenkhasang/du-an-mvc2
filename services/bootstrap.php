<?php

function getUrl($path = '')
{
    $basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    return rtrim($basePath, '/') . '/' . ltrim($path, '/');
}

function escapeHtml($value)
{
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrfToken()
{
    return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
}

function csrfField()
{
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

function actionForm($route, $id, $label, $class = 'btn btn-danger')
{
    return '<form class="d-inline" method="post" action="' . escapeHtml(getUrl($route)) . '">'
        . csrfField() . '<input type="hidden" name="id" value="' . (int) $id . '">'
        . '<button class="' . escapeHtml($class) . '" type="submit">' . escapeHtml($label) . '</button></form>';
}

function failRequest($status, $message)
{
    http_response_code($status);
    exit($message);
}

function saveUploadedImage($file)
{
    if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024
        || !is_uploaded_file($file['tmp_name'])) {
        failRequest(400, 'Tệp ảnh không hợp lệ hoặc lớn hơn 2 MB.');
    }
    $image = @getimagesize($file['tmp_name']);
    $formats = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
    $extension = $formats[$image[2] ?? null] ?? null;
    if (!$extension) {
        failRequest(400, 'Hãy chọn ảnh JPG, PNG, GIF hoặc WebP.');
    }
    $path = 'public/uploads/' . bin2hex(random_bytes(16)) . '.' . $extension;
    if (!move_uploaded_file($file['tmp_name'], dirname(__DIR__) . '/' . $path)) {
        failRequest(500, 'Không thể lưu ảnh.');
    }
    return $path;
}
