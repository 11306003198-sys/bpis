<?php
// submit_correction.php
// Changes a Draft or Returned correction to Submitted.
// Only POST is allowed (the button sends POST).
require_once __DIR__ . '/includes/db.php';

// ---------- A. Refuse anything that is not POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Please use the button on the My corrections page.');
}

// ---------- B. Read the two hidden fields
$number = trim($_POST['number']);
$revisionId = 0;
if (ctype_digit($_POST['revision_id'])) {
    $revisionId = (int) $_POST['revision_id'];
}

// ---------- C. Find the student
$sql = 'SELECT * FROM students WHERE student_number = :number';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':number', $number);
$stmt->execute();
$student = $stmt->fetch(PDO::FETCH_ASSOC);   // one row, or false if not found

// ---------- D. Change the row: the rule is inside WHERE
$done = false;
if ($student !== false) {
    $sql = "UPDATE profile_revisions
            SET status = 'Submitted'
            WHERE revision_id = :rid
              AND student_id = :sid
              AND status IN ('Draft', 'Returned')";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':rid', $revisionId, PDO::PARAM_INT);
    $stmt->bindValue(':sid', $student['student_id'], PDO::PARAM_INT);
    $stmt->execute();
    if ($stmt->rowCount() === 1) {       // 1 = changed, 0 = not allowed
        $done = true;
    }
}

// ---------- E. Worked? Back to the list. Not allowed? Say so.
if ($done) {
    header('Location: my_corrections.php?number=' . urlencode($number)
           . '&submitted=1');
    exit;
}

$pageTitle = 'Not allowed';
include __DIR__ . '/includes/header.php';
?>
<h1>Not allowed</h1>
<p class="error">Only your own Draft or Returned correction can be submitted.</p>
<p><a href="my_corrections.php?number=<?= urlencode($number) ?>">
    Back to my corrections</a></p>
<?php include __DIR__ . '/includes/footer.php'; ?>
