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
    $sql = 'SELECT student_id, student_number, full_name, email, mobile, no_direct_contact, village_id, photo_file, created_at,
               enrollment, guardian, last_school, course, batch, start_date, end_date

            FROM students
            WHERE student_id = :id
            LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', (int) $_SESSION['student_id'], PDO::PARAM_INT);
    $stmt->execute();
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
    $sql = 'SELECT student_id, student_number, full_name, email, mobile, no_direct_contact, village_id, photo_file, created_at,
               enrollment, guardian, last_school, course, batch, start_date, end_date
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

// ---------- D. Week 11: the permanent address (village -> gewog -> dzongkhag)
$address = false;
if ($student !== false && $student['village_id'] !== null) {
    $sql = 'SELECT villages.village_name, gewogs.gewog_name, dzongkhags.dzongkhag_name
            FROM villages
            JOIN gewogs ON gewogs.gewog_id = villages.gewog_id
            JOIN dzongkhags ON dzongkhags.dzongkhag_id = gewogs.dzongkhag_id
            WHERE villages.village_id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $student['village_id']);
    $stmt->execute();
    $address = $stmt->fetch(PDO::FETCH_ASSOC);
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
                    <?php if (isset($_GET['photo'])): ?>
                        <div class="alert alert-success">Photo saved.</div>
                    <?php endif; ?>

<?php if (!empty($student['photo_file'])): ?>
    <div class="mb-4">
        <img class="rounded-circle shadow-sm border"
             style="width: 180px; height: 180px; object-fit: cover; object-position: top;"
             src="uploads/photos/<?= htmlspecialchars($student['photo_file']) ?>"
             alt="Photo of <?= htmlspecialchars($student['full_name']) ?>">
    </div>
<?php endif; ?>



                                                     <div class="mb-4">
                        <div class="d-flex py-2 border-bottom">
                            <span class="fw-semibold text-muted" style="width: 220px;">Student Number</span>
                            <span><?= htmlspecialchars($student['student_number']) ?></span>
                        </div>
                        <div class="d-flex py-2 border-bottom">
                            <span class="fw-semibold text-muted" style="width: 220px;">Full Name</span>
                            <span><?= htmlspecialchars($student['full_name']) ?></span>
                        </div>
                        <div class="d-flex py-2 border-bottom">
                            <span class="fw-semibold text-muted" style="width: 220px;">Email Address</span>
                            <span><?= htmlspecialchars($student['email'] ?? 'Not provided') ?></span>
                        </div>
                        <div class="d-flex py-2 border-bottom">
                            <span class="fw-semibold text-muted" style="width: 220px;">Mobile Number</span>
                            <span><?= htmlspecialchars($student['mobile'] ?? 'Not provided') ?></span>
                        </div>
                        <div class="d-flex py-2 border-bottom">
                            <span class="fw-semibold text-muted" style="width: 220px;">Direct Contact</span>
                            <span><?= (int) $student['no_direct_contact'] === 1 ? 'No direct contact available' : 'Available' ?></span>
                        </div>
                        <div class="d-flex py-2 border-bottom">
                            <span class="fw-semibold text-muted" style="width: 220px;">Permanent Address</span>
                            <span>
                                <?php if ($address !== false): ?>
                                    <?= htmlspecialchars($address['village_name']) ?>,
                                    <?= htmlspecialchars($address['gewog_name']) ?>,
                                    <?= htmlspecialchars($address['dzongkhag_name']) ?>
                                <?php else: ?>
                                    <span class="text-muted">Not recorded yet.</span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="d-flex py-2 border-bottom">
                            <span class="fw-semibold text-muted" style="width: 220px;">Enrollment</span>
                            <span><?= htmlspecialchars($student['enrollment'] ?? 'Not recorded yet.') ?></span>
                        </div>
                        <div class="d-flex py-2 border-bottom">
                            <span class="fw-semibold text-muted" style="width: 220px;">Guardian</span>
                            <span><?= htmlspecialchars($student['guardian'] ?? 'Not recorded yet.') ?></span>
                        </div>
                        <div class="d-flex py-2 border-bottom">
                            <span class="fw-semibold text-muted" style="width: 220px;">Last School</span>
                            <span><?= htmlspecialchars($student['last_school'] ?? 'Not recorded yet.') ?></span>
                        </div>
                                                                    <div class="d-flex py-2 border-bottom">
                            <span class="fw-semibold text-muted" style="width: 220px;">Batch</span>
                            <span><?= htmlspecialchars($student['batch'] ?? 'Not recorded yet.') ?></span>
                        </div>
                        <div class="d-flex py-2 border-bottom">
                            <span class="fw-semibold text-muted" style="width: 220px;">Start Date</span>
                            <span><?= htmlspecialchars($student['start_date'] ?? 'Not recorded yet.') ?></span>
                        </div>
                        <div class="d-flex py-2 border-bottom">
                            <span class="fw-semibold text-muted" style="width: 220px;">End Date</span>
                            <span><?= htmlspecialchars($student['end_date'] ?? 'Not recorded yet.') ?></span>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'Student'): ?>
                            <a href="request_correction.php" class="btn btn-primary">Request a correction</a>
                            <a href="my_corrections.php" class="btn btn-outline-secondary">My corrections</a>
                        <?php else: ?>
                            <?php if (in_array(strtolower($_SESSION['role'] ?? ''), ['registration', 'registrar'])): ?>
                                <a href="edit_student.php?number=<?= urlencode($student['student_number']) ?>" class="btn btn-warning">Edit student</a>
                            <?php endif; ?>
                            <a href="upload_photo.php?number=<?= urlencode($student['student_number']) ?>" class="btn btn-primary">Upload photo</a>
                            <a href="students.php" class="btn btn-outline-secondary">All students</a>
                        <?php endif; ?>
                    </div>

            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
