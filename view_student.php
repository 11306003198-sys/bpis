<?php
/* view_student.php?number=T001 - Week 6: Read one student */
require_once __DIR__ . '/includes/db.php';

$number = '';
if (isset($_GET['number'])) {
    $number = trim($_GET['number']);
}

$sql = 'SELECT student_number, full_name, email, mobile, no_direct_contact
        FROM students
        WHERE student_number = :number';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':number', $number);
$stmt->execute();
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if ($student === false) {
    http_response_code(404);
}

$pageTitle = 'Student';
include __DIR__ . '/includes/header.php';
?>
<?php if ($student === false): ?>
    <h1>Student not found</h1>
    <p><a href="students.php">Back to the student list</a></p>
<?php else: ?>
    <h1><?= htmlspecialchars($student['full_name']) ?></h1>
    <p>Student number: <?= htmlspecialchars($student['student_number']) ?></p>
    <?php if ($student['email'] !== null): ?>
        <p>Email: <?= htmlspecialchars($student['email']) ?></p>
    <?php endif; ?>
    <?php if ($student['mobile'] !== null): ?>
        <p>Mobile: <?= htmlspecialchars($student['mobile']) ?></p>
    <?php endif; ?>
    <?php if ((int) $student['no_direct_contact'] === 1): ?>
        <p class="notice">No direct contact available (declared).</p>
    <?php endif; ?>
    <p><a href="request_correction.php?number=<?= urlencode($number) ?>">
        Request a correction</a></p>
    <p><a href="my_corrections.php?number=<?= urlencode($number) ?>">
        My corrections</a></p>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
