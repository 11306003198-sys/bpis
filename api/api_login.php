<?php
// api/api_login.php - like require_login.php, but it answers in JSON.
// A browser page sends you to login.php; an API answers 401 instead.
require_once __DIR__ . '/api_start.php';

if (!isset($_SESSION['user_id'])) {
    send_json(401, ['ok' => false, 'error' => 'Please log in first.']);
}
