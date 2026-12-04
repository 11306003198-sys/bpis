<?php
// api/submit_correction.php — POST revision_id=7 — Draft/Returned -> Submitted.
require_once __DIR__ . '/api_start.php';
require_once __DIR__ . '/api_login.php';

// ---------- A. POST only (it changes data)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    send_json(405, ['ok' => false, 'error' => 'Use POST for this endpoint.']);
}

// ---------- B. CSRF: same protection as a form (Week 9), in a header
$sentToken = '';
if (isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
    $sentToken = $_SERVER['HTTP_X_CSRF_TOKEN'];
}
if (!hash_equals($_SESSION['csrf_token'], $sentToken)) {
    send_json(403, ['ok' => false, 'error' => 'Missing or wrong CSRF token.']);
}

// ---------- C. Read and check revision_id
$revisionId = 0;
if (isset($_POST['revision_id']) && ctype_digit($_POST['revision_id'])) {
    $revisionId = (int) $_POST['revision_id'];
}
if ($revisionId < 1) {
    send_json(400, ['ok' => false, 'error' => 'revision_id must be a number.']);
}

// ---------- D. Same rule as Week 7: right revision, right owner, right status
$sql = "UPDATE profile_revisions
        SET status = 'Submitted'
        WHERE revision_id = :rid
          AND student_id  = :sid
          AND status IN ('Draft', 'Returned')";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':rid', $revisionId, PDO::PARAM_INT);
$stmt->bindValue(':sid', $_SESSION['student_id'], PDO::PARAM_INT);
$stmt->execute();

// ---------- E. 200 if it changed, 409 Conflict if it could not
if ($stmt->rowCount() === 1) {
    $data = ['revision_id' => $revisionId, 'status' => 'Submitted'];
    send_json(200, ['ok' => true, 'data' => $data]);
}

$message = 'Only your own Draft or Returned correction can be submitted.';
send_json(409, ['ok' => false, 'error' => $message]);
