<?php
/* edit_student.php - Update student details (Registrar only) */
require_once __DIR__ . '/includes/require_staff.php';
require_once __DIR__ . '/includes/db.php';

// STRICT ACCESS CONTROL: Allow Registrar ('Registration') only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Registration') {
    http_response_code(403);
    exit('Access denied: Only the Registrar can edit student details.');
}

// 1. Get student number from URL (?number=T040)
$number = trim($_GET['number'] ?? $_POST['original_number'] ?? '');
if ($number === '') {
    header('Location: students.php');
    exit;
}

// Fetch existing student record
$stmt = $pdo->prepare('
    SELECT s.*, g.dzongkhag_id, v.gewog_id
    FROM students s
    LEFT JOIN villages v ON v.village_id = s.village_id
    LEFT JOIN gewogs g ON g.gewog_id = v.gewog_id
    WHERE s.student_number = :number
    LIMIT 1
');
$stmt->bindValue(':number', $number);
$stmt->execute();
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    http_response_code(404);
    exit('Student not found.');
}

// Pre-fill variables with existing database values
$studentNumber = $student['student_number'];   $numberError     = '';
$fullName      = $student['full_name'];        $nameError       = '';
$email         = $student['email'] ?? '';      $emailError      = '';
$mobile        = $student['mobile'] ?? '';     $mobileError     = '';
$noContact     = ((int) $student['no_direct_contact'] === 1);
$contactError  = '';
$formError     = '';

$dzongkhagId   = (string) ($student['dzongkhag_id'] ?? '');
$gewogId       = (string) ($student['gewog_id'] ?? '');
$villageId     = (string) ($student['village_id'] ?? '');
$addressError  = '';

$enrollment    = $student['enrollment'] ?? '';   $enrollmentError = '';
$guardian      = $student['guardian'] ?? '';     $guardianError   = '';
$lastSchool    = $student['last_school'] ?? '';  $schoolError     = '';
$course        = $student['course'] ?? '';       $courseError     = '';
$batch         = $student['batch'] ?? '';        $batchError      = '';
$startDate     = $student['start_date'] ?? '';   $startError      = '';
$endDate       = $student['end_date'] ?? '';     $endError        = '';

// 2. Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/includes/csrf_check.php';

    $studentNumber = trim($_POST['student_number'] ?? '');
    $fullName      = trim($_POST['full_name'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $mobile        = trim($_POST['mobile'] ?? '');
    $noContact     = isset($_POST['no_contact']);

    $enrollment    = trim($_POST['enrollment'] ?? '');
    $guardian      = trim($_POST['guardian'] ?? '');
    $lastSchool    = trim($_POST['last_school'] ?? '');
    $course        = trim($_POST['course'] ?? '');
    $batch         = trim($_POST['batch'] ?? '');
    $startDate     = trim($_POST['start_date'] ?? '');
    $endDate       = trim($_POST['end_date'] ?? '');

    if (isset($_POST['dzongkhag_id'])) $dzongkhagId = $_POST['dzongkhag_id'];
    if (isset($_POST['gewog_id']))     $gewogId     = $_POST['gewog_id'];
    if (isset($_POST['village_id']))   $villageId   = $_POST['village_id'];

    if ($studentNumber === '') {
        $numberError = 'Please enter the student number.';
    } elseif (mb_strlen($studentNumber) > 30) {
        $numberError = 'Student number must be 30 characters or fewer.';
    }

    if ($fullName === '') {
        $nameError = 'Please enter the full name.';
    } elseif (mb_strlen($fullName) > 150) {
        $nameError = 'Full name must be 150 characters or fewer.';
    }

    if ($email !== '') {
        if (mb_strlen($email) > 254) {
            $emailError = 'Email must be 254 characters or fewer.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailError = 'Enter an email like name@example.com.';
        }
    }

    if (mb_strlen($mobile) > 30) {
        $mobileError = 'Mobile must be 30 characters or fewer.';
    }

    $hasContact = ($email !== '' || $mobile !== '');
    if (!$hasContact && !$noContact) {
        $contactError = 'Give an email or mobile, or tick "No direct contact available".';
    } elseif ($hasContact && $noContact) {
        $contactError = 'You gave a contact, so please untick the box.';
    }

    if ($villageId === '') {
        $addressError = 'Please choose the Dzongkhag, Gewog and Village.';
    } else {
        $check = $pdo->prepare('
            SELECT COUNT(*) FROM villages
            JOIN gewogs ON gewogs.gewog_id = villages.gewog_id
            WHERE villages.village_id = :village
              AND gewogs.gewog_id = :gewog
              AND gewogs.dzongkhag_id = :dzongkhag
        ');
        $check->execute([':village' => $villageId, ':gewog' => $gewogId, ':dzongkhag' => $dzongkhagId]);
        if ((int) $check->fetchColumn() === 0) {
            $addressError = 'That address does not exist. Please choose again.';
        }
    }

    if ($enrollment === '') $enrollmentError = 'Please enter the enrollment details.';
    if ($guardian === '')   $guardianError   = 'Please enter the guardian name.';
    if ($lastSchool === '') $schoolError     = 'Please enter the last school.';
    if ($course === '')     $courseError     = 'Please enter the course.';
    if ($batch === '')      $batchError      = 'Please enter the batch.';
    if ($startDate === '')  $startError      = 'Please choose a start date.';
    if ($endDate === '')    $endError        = 'Please choose an end date.';

    // 3. Save changes using UPDATE
    if ($numberError === '' && $nameError === '' && $emailError === ''
        && $mobileError === '' && $contactError === '' && $addressError === ''
        && $enrollmentError === '' && $guardianError === '' && $schoolError === ''
        && $courseError === '' && $batchError === '' && $startError === '' && $endError === '') {

        $sql = 'UPDATE students SET
                    student_number = :number,
                    full_name = :name,
                    email = :email,
                    mobile = :mobile,
                    no_direct_contact = :nocontact,
                    village_id = :village,
                    enrollment = :enrollment,
                    guardian = :guardian,
                    last_school = :last_school,
                    course = :course,
                    batch = :batch,
                    start_date = :start_date,
                    end_date = :end_date
                WHERE student_id = :id';

        $updateStmt = $pdo->prepare($sql);
        $updateStmt->bindValue(':number', $studentNumber);
        $updateStmt->bindValue(':name', $fullName);
        $updateStmt->bindValue(':email', ($email === '') ? null : $email);
        $updateStmt->bindValue(':mobile', ($mobile === '') ? null : $mobile);
        $updateStmt->bindValue(':nocontact', $noContact ? 1 : 0);
        $updateStmt->bindValue(':village', $villageId);
        $updateStmt->bindValue(':enrollment', $enrollment);
        $updateStmt->bindValue(':guardian', $guardian);
        $updateStmt->bindValue(':last_school', $lastSchool);
        $updateStmt->bindValue(':course', $course);
        $updateStmt->bindValue(':batch', $batch);
        $updateStmt->bindValue(':start_date', $startDate);
        $updateStmt->bindValue(':end_date', $endDate);
        $updateStmt->bindValue(':id', (int) $student['student_id'], PDO::PARAM_INT);

        try {
            $updateStmt->execute();
            header('Location: view_student.php?number=' . urlencode($studentNumber));
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $numberError = 'That student number is already used.';
            } else {
                error_log($e->getMessage());
                $formError = 'Sorry, the student details could not be updated.';
            }
        }
    }
}

// 4. Dropdown choices
$dzongkhags = $pdo->query('SELECT dzongkhag_id, dzongkhag_name FROM dzongkhags ORDER BY dzongkhag_name');

$gewogs = false;
if ($dzongkhagId !== '') {
    $gewogs = $pdo->prepare('SELECT gewog_id, gewog_name FROM gewogs WHERE dzongkhag_id = :id ORDER BY gewog_name');
    $gewogs->execute([':id' => $dzongkhagId]);
}

$villages = false;
if ($gewogId !== '') {
    $villages = $pdo->prepare('SELECT village_id, village_name FROM villages WHERE gewog_id = :id ORDER BY village_name');
    $villages->execute([':id' => $gewogId]);
}

$pageTitle = 'Edit student';
include __DIR__ . '/includes/header.php';
?>
<h1>Edit student: <?= htmlspecialchars($student['full_name']) ?></h1>

<?php if ($formError !== ''): ?>
    <p class="error"><?= htmlspecialchars($formError) ?></p>
<?php endif; ?>

<form action="edit_student.php?number=<?= urlencode($number) ?>" method="post" novalidate>
    <?php include __DIR__ . '/includes/csrf_field.php'; ?>
    <input type="hidden" name="original_number" value="<?= htmlspecialchars($number) ?>">

    <label for="student_number">Student number *</label>
    <input type="text" id="student_number" name="student_number" value="<?= htmlspecialchars($studentNumber) ?>">
    <?php if ($numberError !== ''): ?><p class="error"><?= htmlspecialchars($numberError) ?></p><?php endif; ?>

    <label for="full_name">Full name *</label>
    <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($fullName) ?>">
    <?php if ($nameError !== ''): ?><p class="error"><?= htmlspecialchars($nameError) ?></p><?php endif; ?>

    <?php if ($contactError !== ''): ?><p class="error"><?= htmlspecialchars($contactError) ?></p><?php endif; ?>

    <label for="email">Email <span class="hint">(optional)</span></label>
    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
    <?php if ($emailError !== ''): ?><p class="error"><?= htmlspecialchars($emailError) ?></p><?php endif; ?>

       <label for="mobile">Mobile <span class="hint">(optional)</span></label>
    <input type="text" id="mobile" name="mobile" value="<?= htmlspecialchars($mobile) ?>">
    <?php if ($mobileError !== ''): ?><p class="error"><?= htmlspecialchars($mobileError) ?></p><?php endif; ?>

    <label>
        <input type="checkbox" name="no_contact" <?php if ($noContact): ?>checked<?php endif; ?>>
        No direct contact available
    </label>

    <!-- Permanent address -->
    <fieldset>
        <legend>Permanent address *</legend>

        <label for="dzongkhag_id">Dzongkhag</label>
        <select id="dzongkhag_id" name="dzongkhag_id">
            <option value="">-- Choose a Dzongkhag --</option>
            <?php while ($row = $dzongkhags->fetch(PDO::FETCH_ASSOC)): ?>
                <?php $picked = ((string) $row['dzongkhag_id'] === $dzongkhagId); ?>
                <option value="<?= $row['dzongkhag_id'] ?>" <?php if ($picked): ?>selected<?php endif; ?>>
                    <?= htmlspecialchars($row['dzongkhag_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="gewog_id">Gewog</label>
        <select id="gewog_id" name="gewog_id" <?php if ($gewogs === false): ?>disabled<?php endif; ?>>
            <option value="">-- Choose a Gewog --</option>
            <?php if ($gewogs !== false): ?>
                <?php while ($row = $gewogs->fetch(PDO::FETCH_ASSOC)): ?>
                    <?php $picked = ((string) $row['gewog_id'] === $gewogId); ?>
                    <option value="<?= $row['gewog_id'] ?>" <?php if ($picked): ?>selected<?php endif; ?>>
                        <?= htmlspecialchars($row['gewog_name']) ?>
                    </option>
                <?php endwhile; ?>
            <?php endif; ?>
        </select>

        <label for="village_id">Village</label>
        <select id="village_id" name="village_id" <?php if ($villages === false): ?>disabled<?php endif; ?>>
            <option value="">-- Choose a Village --</option>
            <?php if ($villages !== false): ?>
                <?php while ($row = $villages->fetch(PDO::FETCH_ASSOC)): ?>
                    <?php $picked = ((string) $row['village_id'] === $villageId); ?>
                    <option value="<?= $row['village_id'] ?>" <?php if ($picked): ?>selected<?php endif; ?>>
                        <?= htmlspecialchars($row['village_name']) ?>
                    </option>
                <?php endwhile; ?>
            <?php endif; ?>
        </select>

        <?php if ($addressError !== ''): ?><p class="error"><?= htmlspecialchars($addressError) ?></p><?php endif; ?>
    </fieldset>

    <label for="enrollment">Enrollment *</label>
    <input type="text" id="enrollment" name="enrollment" value="<?= htmlspecialchars($enrollment) ?>">
    <?php if ($enrollmentError !== ''): ?><p class="error"><?= htmlspecialchars($enrollmentError) ?></p><?php endif; ?>

    <label for="guardian">Guardian *</label>
    <input type="text" id="guardian" name="guardian" value="<?= htmlspecialchars($guardian) ?>">
    <?php if ($guardianError !== ''): ?><p class="error"><?= htmlspecialchars($guardianError) ?></p><?php endif; ?>

    <label for="last_school">Last School *</label>
    <input type="text" id="last_school" name="last_school" value="<?= htmlspecialchars($lastSchool) ?>">
    <?php if ($schoolError !== ''): ?><p class="error"><?= htmlspecialchars($schoolError) ?></p><?php endif; ?>

    <label for="course">Course *</label>
    <input type="text" id="course" name="course" value="<?= htmlspecialchars($course) ?>">
    <?php if ($courseError !== ''): ?><p class="error"><?= htmlspecialchars($courseError) ?></p><?php endif; ?>

    <label for="batch">Batch *</label>
    <input type="text" id="batch" name="batch" value="<?= htmlspecialchars($batch) ?>">
    <?php if ($batchError !== ''): ?><p class="error"><?= htmlspecialchars($batchError) ?></p><?php endif; ?>

    <label for="start_date">Batch Start Date *</label>
    <input type="date" id="start_date" name="start_date" value="<?= htmlspecialchars($startDate) ?>">
    <?php if ($startError !== ''): ?><p class="error"><?= htmlspecialchars($startError) ?></p><?php endif; ?>

    <label for="end_date">Batch End Date *</label>
    <input type="date" id="end_date" name="end_date" value="<?= htmlspecialchars($endDate) ?>">
    <?php if ($endError !== ''): ?><p class="error"><?= htmlspecialchars($endError) ?></p><?php endif; ?>

    <p class="mt-3">
        <button type="submit" class="btn btn-primary">Save changes</button>
        <a href="view_student.php?number=<?= urlencode($number) ?>" class="btn btn-outline-secondary">Cancel</a>
    </p>
</form>

<script src="public/js/address.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
