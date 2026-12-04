<?php
// view_student.php - one student's profile.
// Week 9: staff may view anyone; a student may view ONLY their own profile.
require_once __DIR__ . '/includes/require_login.php';
require_once __DIR__ . '/includes/db.php';

// ---------- A. Which student? ?number= ... or "My profile" (no number)
$number = '';
if (isset($_GET['number'])) {
    $number = trim($_GET['number']);
}

// ---------- B. Find them
if ($number === '' && isset($_SESSION['student_id']) && $_SESSION['student_id'] !== null) {
    $sql = 'SELECT student_id, student_number, full_name, email, mobile, no_direct_contact, created_at
            FROM students
            WHERE student_id = :id
            LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', (int) $_SESSION['student_id'], PDO::PARAM_INT);
    $stmt->execute();
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
    $sql = 'SELECT student_id, student_number, full_name, email, mobile, no_direct_contact, created_at
            FROM students
            WHERE student_number = :number
            LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':number', $number);
    $stmt->execute();
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
}

// ---------- C. Access control: students may ONLY view their own profile
if (isset($_SESSION['role']) && $_SESSION['role'] === 'Student') {
    if ($student === false || (int) $student['student_id'] !== (int) ($_SESSION['student_id'] ?? 0)) {
        http_response_code(403);
        exit('Sorry, you can only view your own profile.');
    }
}

if ($student === false) {
    http_response_code(404);
} else {
    $number = $student['student_number'];
}

$pageTitle = ($student !== false) ? $student['full_name'] : 'Student Not Found';
include __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <?php if ($student === false): ?>
            <div class="card shadow-sm border-0 mb-5">
                <div class="card-body p-5 text-center">
                    <h2 class="fw-bold mb-2">Student not found</h2>
                    <p class="text-muted mb-4">No verified student record matches that student number.</p>
                    <a href="<?= (($_SESSION['role'] ?? '') === 'Student') ? 'index.php' : 'students.php' ?>" class="btn btn-primary">
                        Back
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="card shadow-sm border-0 mb-5">
                <div class="card-header d-flex justify-content-between align-items-center" style="background: var(--sirms-navy); color: #fff;">
                    <h4 class="mb-0 fs-5"><?= htmlspecialchars($student['full_name']) ?></h4>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] !== 'Student'): ?>
                        <a href="students.php" class="btn btn-sm btn-outline-light">Back to student list</a>
                    <?php else: ?>
                        <a href="index.php" class="btn btn-sm btn-outline-light">Back to Home</a>
                    <?php endif; ?>
                </div>

                <div class="card-body p-4">
                    <table class="table table-bordered mb-4">
                        <tr>
                            <th style="width: 35%;">Student Number</th>
                            <td><?= htmlspecialchars($student['student_number']) ?></td>
                        </tr>
                        <tr>
                            <th>Full Name</th>
                            <td><?= htmlspecialchars($student['full_name']) ?></td>
                        </tr>
                        <tr>
                            <th>Email Address</th>
                            <td><?= htmlspecialchars($student['email'] ?? 'Not provided') ?></td>
                        </tr>
                        <tr>
                            <th>Mobile Number</th>
                            <td><?= htmlspecialchars($student['mobile'] ?? 'Not provided') ?></td>
                        </tr>
                        <tr>
                            <th>Direct Contact</th>
                            <td><?= (int) $student['no_direct_contact'] === 1 ? 'No direct contact available' : 'Available' ?></td>
                        </tr>
                    </table>

                    <div class="d-flex flex-wrap gap-2">
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'Student'): ?>
                            <a href="request_correction.php" class="btn btn-primary">Request a correction</a>
                            <a href="my_corrections.php" class="btn btn-outline-secondary">My corrections</a>
                        <?php else: ?>
                            <a href="students.php" class="btn btn-outline-secondary">All students</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
