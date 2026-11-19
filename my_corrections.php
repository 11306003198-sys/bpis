<?php
// my_corrections.php?number=T001
// Lists one student's corrections, newest first, with action buttons.
require_once __DIR__ . '/includes/db.php';

// ---------- A. Which student?
$number = '';
if (isset($_GET['number'])) {
    $number = trim($_GET['number']);
}

// ---------- B. Find the student
$sql = 'SELECT * FROM students WHERE student_number = :number';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':number', $number);
$stmt->execute();
$student = $stmt->fetch(PDO::FETCH_ASSOC);   // one row, or false if not found

// ---------- C. Get this student's corrections, newest first
if ($student !== false) {
    $sql = 'SELECT * FROM profile_revisions
            WHERE student_id = :sid
            ORDER BY revision_id DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':sid', $student['student_id']);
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

    <h1>Corrections for <?= htmlspecialchars($number) ?></h1>

    <?php if (isset($_GET['saved'])): ?>
        <p class="success">Draft saved. It is not sent until you submit it.</p>
    <?php endif; ?>
    <?php if (isset($_GET['submitted'])): ?>
        <p class="success">Submitted. It is locked until Registration checks it.</p>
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
                        <input type="hidden" name="number"
                               value="<?= htmlspecialchars($number) ?>">
                        <input type="hidden" name="revision_id"
                               value="<?= htmlspecialchars($row['revision_id']) ?>">
                        <button type="submit">Submit</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <p><a href="request_correction.php?number=<?= urlencode($number) ?>">
        Request a correction</a></p>

<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
