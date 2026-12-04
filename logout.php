<?php
// logout.php — clear session data, destroy the session, and go back to login.php.
require_once __DIR__ . '/includes/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}
require __DIR__ . '/includes/csrf_check.php'; // Week 9: CSRF token

// 1. Clear all session variables
$_SESSION = [];

// 2. Delete the session cookie in the browser
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// 3. Destroy the session on the server and redirect to login.php
session_destroy();
header('Location: login.php?loggedout=1');
exit;
