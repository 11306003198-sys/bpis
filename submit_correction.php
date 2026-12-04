<?php
// submit_correction.php
// Changes a Draft or Returned correction to Submitted.
// Only POST is allowed (the button sends POST).
require_once __DIR__ . '/includes/require_login.php';
require_once __DIR__ . '/includes/db.php';

// ---------- A. Refuse anything that is not POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Please use the button on the My corrections page.');
}
require __DIR__ . '/includes/csrf_check.php'; // Week 9: CSRF token

// ---------- B. Students only (Week 8–9: student comes from session, not hidden field)
if (($_SESSION['role'] ?? '') !== 'Student' || ($_SESSION['student_id'] ?? null) === null) {
    http_response_code(403);
    exit('Sorry, only students can submit a correction.');
}

// ---------- C. Read the revision ID
$revisionId = 0;
if (isset($_POST['revision_id']) && ctype_digit((string) $_POST['revision_id'])) {
    $revisionId = (int) $_POST['revision_id'];
}

// ---------- D. Change the row: the ownership rule is inside WHERE
$done = false;
$sql = "UPDATE profile_revisions
        SET status = 'Submitted'
        WHERE revision_id = :rid
          AND student_id = :sid
          AND status IN ('Draft', 'Returned')";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':rid', $revisionId, PDO::PARAM_INT);
$stmt->bindValue(':sid', (int) $_SESSION['student_id'], PDO::PARAM_INT);
$stmt->execute();
if ($stmt->rowCount() === 1) {       // 1 = changed, 0 = not allowed
    $done = true;
}

// ---------- E. Worked? Back to the list. Not allowed? Say so.
if ($done) {
    header('Location: my_corrections.php?submitted=1');
    exit;
}

$pageTitle = 'Not allowed';
include __DIR__ . '/includes/header.php';
?>
<h1>Not allowed</h1>
<p class="error">Only your own Draft or Returned correction can be submitted.</p>
<p><a href="my_corrections.php">Back to my corrections</a></p>
<?php include __DIR__ . '/includes/footer.php'; ?>
