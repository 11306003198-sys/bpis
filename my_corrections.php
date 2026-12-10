<?php
// my_corrections.php
// Lists the logged-in student's corrections, newest first, with action buttons.
require_once __DIR__ . '/includes/require_login.php';
require_once __DIR__ . '/includes/db.php';

// ---------- A. Students only (Week 8–9: student comes from session, not URL)
if (($_SESSION['role'] ?? '') !== 'Student' || ($_SESSION['student_id'] ?? null) === null) {
    http_response_code(403);
    exit('Sorry, only students can view their corrections.');
}

// ---------- B. Find the student
$sql = 'SELECT * FROM students WHERE student_id = :id';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', (int) $_SESSION['student_id'], PDO::PARAM_INT);
$stmt->execute();
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// ---------- C. Get this student's corrections, newest first
if ($student !== false) {
    $sql = 'SELECT * FROM profile_revisions
            WHERE student_id = :sid
            ORDER BY revision_id DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':sid', (int) $student['student_id'], PDO::PARAM_INT);
    $stmt->execute();
} else {
    http_response_code(404);
}

$pageTitle = 'My corrections';
include __DIR__ . '/includes/header.php';
?>
<?php if ($student === false): ?>

    <h1>Student not found</h1>

<?php else: ?>

    <h1>Corrections for <?= htmlspecialchars($student['student_number']) ?></h1>

    <?php if (isset($_GET['saved'])): ?>
        <p class="success">Draft saved. It is not sent until you submit it.</p>
    <?php endif; ?>
    <?php if (isset($_GET['submitted'])): ?>
        <p class="success">Submitted. It is locked until Registration checks it.</p>
    <?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?>
        <p class="success">Draft deleted.</p>
    <?php endif; ?>

    <table>
        <tr>
            <th>#</th><th>Full name</th><th>Mobile</th><th>Status</th><th>Action</th>
        </tr>
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <?php $status = $row['status']; ?>
        <tr>
            <td><?= htmlspecialchars($row['revision_id']) ?></td>
            <td><?= htmlspecialchars($row['full_name']) ?></td>
            <td><?= htmlspecialchars((string) $row['mobile']) ?></td>
            <td><?= htmlspecialchars($status) ?></td>
            <td>
                <?php if ($status === 'Draft' || $status === 'Returned'): ?>
                    <form class="inline" action="submit_correction.php" method="post">
                        <?php include __DIR__ . '/includes/csrf_field.php'; ?>
                        <input type="hidden" name="revision_id"
                               value="<?= htmlspecialchars($row['revision_id']) ?>">
                        <button type="submit">Submit</button>
                    </form>
                <?php endif; ?>
                <?php if ($status === 'Draft'): ?>
                    <form class="inline" action="delete_draft.php" method="post">
                        <?php include __DIR__ . '/includes/csrf_field.php'; ?>
                        <input type="hidden" name="revision_id"
                               value="<?= htmlspecialchars($row['revision_id']) ?>">
                        <button type="submit">Delete draft</button>
                    </form>
                <?php endif; ?>
                <?php if ($status === 'Submitted'): ?>
                    <span class="text-muted">Waiting for Registrar</span>
                <?php elseif ($status === 'Approved' || $status === 'Rejected'): ?>
                    <span class="text-muted">Completed</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <p><a href="request_correction.php">Request a correction</a></p>

<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
