<?php
// api/me.php — who am I? Also hands out the CSRF token for POST requests.
require_once __DIR__ . '/api_start.php';
require_once __DIR__ . '/api_login.php';

send_json(200, [
    'ok'   => true,
    'data' => [
        'username'   => $_SESSION['username'],
        'role'       => $_SESSION['role'],
        'csrf_token' => $_SESSION['csrf_token'],   // send it back in X-CSRF-Token
    ],
]);
