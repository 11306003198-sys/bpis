<?php
// includes/require_admin.php - the most powerful pages: Admins only.
require_once __DIR__ . '/require_login.php';

if ($_SESSION['role'] !== 'Admin') {
    http_response_code(403);
    exit('Sorry, only an administrator can open this page.');
}
