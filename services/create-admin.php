<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../models/Use.php';

$email = $argv[1] ?? '';
$password = rtrim((string) fgets(STDIN), "\r\n");
if (!filter_var($email, FILTER_VALIDATE_EMAIL)
    || strlen($password) < 12 || strlen($password) > 72 || str_contains($password, chr(0))) {
    fwrite(STDERR, "Hãy nhập email hợp lệ và cung cấp mật khẩu từ 12 đến 72 ký tự qua stdin.\n");
    exit(1);
}

if (User::where(['email', '=', $email])->first()) {
    fwrite(STDERR, "Email đã được sử dụng.\n");
    exit(1);
}

(new User())->insert([
    'name' => 'Quản trị viên',
    'email' => $email,
    'password' => password_hash($password, PASSWORD_DEFAULT),
    'role' => 2,
    'avatar' => '',
    'phone' => '',
    'address' => '',
]);
echo "Đã tạo tài khoản quản trị.\n";
