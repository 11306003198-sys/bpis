<?php
require_once __DIR__ . '/require_login.php';

if ($_SESSION['role'] !== 'Registration' && $_SESSION['role'] !== 'Admin') {
    http_response_code(403);
    exit('Sorry, only Registration staff can open this page.');
}

