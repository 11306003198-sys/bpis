<?php
/* corrections.php - Registrar reviews student profile_revisions */
require_once __DIR__ . '/includes/require_staff.php';
require_once __DIR__ . '/includes/db.php';

// STRICT ACCESS CONTROL: Allow Registrar ('Registration') only
if (!in_array(strtolower($_SESSION['role'] ?? ''), ['registration', 'registrar'])) {
    http_response_code(403);
    exit('Access denied: Only the Registrar can review student corrections.');
}

$message = '';

// Handle Approve / Return / Reject actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/includes/csrf_check.php';

    $revisionId = (int) ($_POST['revision_id'] ?? 0);
    $action     = $_POST['action'] ?? '';

    if ($revisionId > 0 && in_array($action, ['approve', 'return', 'reject'], true)) {
        // Fetch the submitted revision
        $revStmt = $pdo->prepare('SELECT * FROM profile_revisions WHERE revision_id = :id AND status = "Submitted" LIMIT 1');
        $revStmt->execute([':id' => $revisionId]);
        $rev = $revStmt->fetch(PDO::FETCH_ASSOC);

        if ($rev) {
            if ($action === 'approve') {
                // 1. Update the student's actual record in students table
                $updStudent = $pdo->prepare('
                    UPDATE students
                    SET full_name = :full_name,
                        email = :email,
                        mobile = :mobile,
                        no_direct_contact = :no_direct_contact
                    WHERE student_id = :student_id
                ');
                $updStudent->execute([
                    ':full_name'         => $rev['full_name'],
                    ':email'             => $rev['email'],
                    ':mobile'            => $rev['mobile'],
                    ':no_direct_contact' => $rev['no_direct_contact'] ?? 0,
                    ':student_id'        => (int) $rev['student_id'],
                ]);

                // 2. Mark revision as Approved
                $updRev = $pdo->prepare('UPDATE profile_revisions SET status = "Approved" WHERE revision_id = :id');
                $updRev->execute([':id' => $revisionId]);
                $message = 'Correction approved and student profile updated.';
            } elseif ($action === 'return') {
                $updRev = $pdo->prepare('UPDATE profile_revisions SET status = "Returned" WHERE revision_id = :id');
                $updRev->execute([':id' => $revisionId]);
                $message = 'Correction returned to student for editing.';
            } elseif ($action === 'reject') {
                $updRev = $pdo->prepare('UPDATE profile_revisions SET status = "Rejected" WHERE revision_id = :id');
                $updRev->execute([':id' => $revisionId]);
                $message = 'Correction rejected.';
            }
        }
    }
}

// Fetch all non-draft correction requests joined with student number
$sql = 'SELECT r.*, s.student_number, s.full_name AS current_name
        FROM profile_revisions r
        JOIN students s ON s.student_id = r.student_id
        WHERE r.status != "Draft"
        ORDER BY (r.status = "Submitted") DESC, r.revision_id DESC';
$revisions = $pdo->query($sql);

$pageTitle = 'Student corrections';
include __DIR__ . '/includes/header.php';
?>

<h1>Student Correction Requests</h1>

<?php if ($message !== ''): ?>
    <p class="success"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Student #</th>
            <th>Requested Name</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $revisions->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= htmlspecialchars($row['revision_id']) ?></td>
                <td>
                    <a href="view_student.php?number=<?= urlencode($row['student_number']) ?>">
                        <?= htmlspecialchars($row['student_number']) ?>
                    </a>
                </td>
                <td><?= htmlspecialchars($row['full_name']) ?></td>
                <td><?= htmlspecialchars((string) ($row['email'] ?? '')) ?></td>
                <td><?= htmlspecialchars((string) ($row['mobile'] ?? '')) ?></td>
                <td><strong><?= htmlspecialchars($row['status']) ?></strong></td>
                <td>
                    <?php if ($row['status'] === 'Submitted'): ?>
                        <form class="d-inline" action="corrections.php" method="post">
                            <?php include __DIR__ . '/includes/csrf_field.php'; ?>
                            <input type="hidden" name="revision_id" value="<?= (int) $row['revision_id'] ?>">
                            <button type="submit" name="action" value="approve" class="btn btn-sm btn-success">Approve</button>
                            <button type="submit" name="action" value="return" class="btn btn-sm btn-warning">Return</button>
                            <button type="submit" name="action" value="reject" class="btn btn-sm btn-danger">Reject</button>
                        </form>
                    <?php else: ?>
                        <span class="text-muted">Reviewed</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include __DIR__ . '/includes/footer.php'; ?>
