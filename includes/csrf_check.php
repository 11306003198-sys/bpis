<?php
// includes/csrf_check.php — first line of the POST part of every handler.
// A form from another website cannot know our secret token, so it is refused.
$sentToken = '';
if (isset($_POST['csrf_token'])) {
    $sentToken = $_POST['csrf_token'];
}
if (!hash_equals($_SESSION['csrf_token'], $sentToken)) {
    http_response_code(403);
    exit('This form has expired. Go back, refresh the page and try again.');
}
