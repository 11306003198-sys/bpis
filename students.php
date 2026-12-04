<?php
/* students.php - Week 6 list (search arrives in Section 03) */
require_once __DIR__ . '/includes/require_staff.php';
require_once __DIR__ . '/includes/db.php';

// No user input in this SQL, so query() is fine.
$stmt = $pdo->query('SELECT student_number, full_name
                     FROM students
                     ORDER BY student_number');

$pageTitle = 'Students';
include __DIR__ . '/includes/header.php';
?>
<h1>Students</h1>

<?php if (isset($_GET['added'])): ?>
    <p class="success">Student added.</p>
<?php endif; ?>

<table>
    <tr><th>Number</th><th>Full name</th></tr>
    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
    <tr>
        <td><a href="view_student.php?number=<?= urlencode($row['student_number']) ?>"><?= htmlspecialchars($row['student_number']) ?></a></td>
        <td><?= htmlspecialchars($row['full_name']) ?></td>
    </tr>
    <?php endwhile; ?>
</table>
<?php include __DIR__ . '/includes/footer.php'; ?>

