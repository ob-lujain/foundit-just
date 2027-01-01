<?php
require 'includes/init.php';
if (!$isPost) {
    header('Allow: POST');
    http_response_code(405);
    exit;
}
$_SESSION = [];
setcookie(session_name(), '', time() - 3600, session_get_cookie_params()['path']);
session_destroy();
redirect('index.php');
