<?php
/* add_student.php - Week 6: Create (Registration adds a student)
   TOP HALF: logic only (prints nothing)
   BOTTOM HALF: HTML */
require_once __DIR__ . '/includes/require_staff.php';
require_once __DIR__ . '/includes/db.php';


// ---------- 1. Starting values ----------
$studentNumber = '';   $numberError  = '';
$fullName      = '';   $nameError    = '';
$email         = '';   $emailError   = '';
$mobile        = '';   $mobileError  = '';
$noContact     = false;
$contactError  = '';
$formError     = '';

// Week 11: permanent address (the three boxes)
$dzongkhagId = '';   $gewogId = '';   $villageId = '';
$addressError = '';

// New fields: Enrollment, Guardian, Last School, Course, Batch, Start & End
$enrollment   = '';   $enrollmentError = '';
$guardian     = '';   $guardianError   = '';
$lastSchool   = '';   $schoolError     = '';
$course       = '';   $courseError     = '';
$batch        = '';   $batchError      = '';
$startDate    = '';   $startError      = '';
$endDate      = '';   $endError        = '';


// ---------- 2. Read + check (only after Submit) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/includes/csrf_check.php'; // Week 9: CSRF token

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

    // Week 11: a LOCKED (disabled) box sends nothing, so check with isset()
    if (isset($_POST['dzongkhag_id'])) {
        $dzongkhagId = $_POST['dzongkhag_id'];
    }
    if (isset($_POST['gewog_id'])) {
        $gewogId = $_POST['gewog_id'];
    }
    if (isset($_POST['village_id'])) {
        $villageId = $_POST['village_id'];
    }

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

    // Week 11: the address — chosen, and the three really belong together?
    if ($villageId === '') {
        $addressError = 'Please choose the Dzongkhag, Gewog and Village.';
    } else {
        $sql = 'SELECT COUNT(*) FROM villages
                JOIN gewogs ON gewogs.gewog_id = villages.gewog_id
                WHERE villages.village_id = :village
                  AND gewogs.gewog_id = :gewog
                  AND gewogs.dzongkhag_id = :dzongkhag';
        $check = $pdo->prepare($sql);
        $check->bindValue(':village', $villageId);
        $check->bindValue(':gewog', $gewogId);
        $check->bindValue(':dzongkhag', $dzongkhagId);
        $check->execute();
        if ((int) $check->fetchColumn() === 0) {
            $addressError = 'That address does not exist. Please choose again.';
        }
    }

    // Validation for new fields
    if ($enrollment === '') {
        $enrollmentError = 'Please enter the enrollment details.';
    }
    if ($guardian === '') {
        $guardianError = 'Please enter the guardian name.';
    }
    if ($lastSchool === '') {
        $schoolError = 'Please enter the last school.';
    }
    if ($course === '') {
        $courseError = 'Please enter the course.';
    }
    if ($batch === '') {
        $batchError = 'Please enter the batch.';
    }
    if ($startDate === '') {
        $startError = 'Please choose a start date.';
    }
    if ($endDate === '') {
        $endError = 'Please choose an end date.';
    }

    // ---------- 3. All checks passed? Save with a prepared statement ----------
    if ($numberError === '' && $nameError === '' && $emailError === ''
        && $mobileError === '' && $contactError === '' && $addressError === ''
        && $enrollmentError === '' && $guardianError === '' && $schoolError === ''
        && $courseError === '' && $batchError === '' && $startError === '' && $endError === '') {

        $emailValue = ($email === '') ? null : $email;
        $mobileValue = ($mobile === '') ? null : $mobile;
        $noContactValue = $noContact ? 1 : 0;

        $sql = 'INSERT INTO students
                (student_number, full_name, email, mobile, no_direct_contact, village_id, enrollment, guardian, last_school, course, batch, start_date, end_date)
                VALUES (:number, :name, :email, :mobile, :nocontact, :village, :enrollment, :guardian, :last_school, :course, :batch, :start_date, :end_date)';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':number', $studentNumber);
        $stmt->bindValue(':name', $fullName);
        $stmt->bindValue(':email', $emailValue);
        $stmt->bindValue(':mobile', $mobileValue);
        $stmt->bindValue(':nocontact', $noContactValue);
        $stmt->bindValue(':village', $villageId);
        $stmt->bindValue(':enrollment', $enrollment);
        $stmt->bindValue(':guardian', $guardian);
        $stmt->bindValue(':last_school', $lastSchool);
        $stmt->bindValue(':course', $course);
        $stmt->bindValue(':batch', $batch);
        $stmt->bindValue(':start_date', $startDate);
        $stmt->bindValue(':end_date', $endDate);

        try {
            $stmt->execute();
            header('Location: students.php?added=1');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $numberError = 'That student number is already used.';
            } else {
                error_log($e->getMessage());
                $formError = 'Sorry, the student could not be saved.';
            }
        }
    }
}



// ---------- 4. Week 11: the choices for the three address boxes
$dzongkhags = $pdo->query('SELECT dzongkhag_id, dzongkhag_name
                           FROM dzongkhags ORDER BY dzongkhag_name');

// After an error, refill the Gewog and Village boxes with the old choices
$gewogs = false;
if ($dzongkhagId !== '') {
    $gewogs = $pdo->prepare('SELECT gewog_id, gewog_name FROM gewogs
                             WHERE dzongkhag_id = :id ORDER BY gewog_name');
    $gewogs->bindValue(':id', $dzongkhagId);
    $gewogs->execute();
}

$villages = false;
if ($gewogId !== '') {
    $villages = $pdo->prepare('SELECT village_id, village_name FROM villages
                               WHERE gewog_id = :id ORDER BY village_name');
    $villages->bindValue(':id', $gewogId);
    $villages->execute();
}

$pageTitle = 'Add a student';
include __DIR__ . '/includes/header.php';
?>
<h1>Add a student</h1>

<?php if ($formError !== ''): ?>
    <p class="error"><?= htmlspecialchars($formError) ?></p>
<?php endif; ?>

<form action="add_student.php" method="post" novalidate>
    <?php include __DIR__ . '/includes/csrf_field.php'; ?>
    <label for="student_number">Student number * <span class="hint">(e.g. T021)</span></label>
    <input type="text" id="student_number" name="student_number" value="<?= htmlspecialchars($studentNumber) ?>">
    <?php if ($numberError !== ''): ?>
        <p class="error"><?= htmlspecialchars($numberError) ?></p>
    <?php endif; ?>

    <label for="full_name">Full name *</label>
    <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($fullName) ?>">
    <?php if ($nameError !== ''): ?>
        <p class="error"><?= htmlspecialchars($nameError) ?></p>
    <?php endif; ?>

    <?php if ($contactError !== ''): ?>
        <p class="error"><?= htmlspecialchars($contactError) ?></p>
    <?php endif; ?>

    <label for="email">Email <span class="hint">(optional)</span></label>
    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
    <?php if ($emailError !== ''): ?>
        <p class="error"><?= htmlspecialchars($emailError) ?></p>
    <?php endif; ?>

    <label for="mobile">Mobile <span class="hint">(optional)</span></label>
    <input type="text" id="mobile" name="mobile" value="<?= htmlspecialchars($mobile) ?>">
    <?php if ($mobileError !== ''): ?>
        <p class="error"><?= htmlspecialchars($mobileError) ?></p>
    <?php endif; ?>

    <label>
        <input type="checkbox" name="no_contact" <?php if ($noContact): ?>checked<?php endif; ?>>
        No direct contact available
    </label>

    <!-- Week 11: permanent address — three boxes that depend on each other -->
    <fieldset>
        <legend>Permanent address *</legend>

        <label for="dzongkhag_id">Dzongkhag</label>
        <select id="dzongkhag_id" name="dzongkhag_id">
            <option value="">-- Choose a Dzongkhag --</option>
            <?php while ($row = $dzongkhags->fetch(PDO::FETCH_ASSOC)): ?>
                <?php $picked = ((string) $row['dzongkhag_id'] === $dzongkhagId); ?>
                <option value="<?= $row['dzongkhag_id'] ?>"
                    <?php if ($picked): ?>selected<?php endif; ?>>
                    <?= htmlspecialchars($row['dzongkhag_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="gewog_id">Gewog</label>
        <select id="gewog_id" name="gewog_id"
            <?php if ($gewogs === false): ?>disabled<?php endif; ?>>
            <option value="">-- Choose a Gewog --</option>
            <?php if ($gewogs !== false): ?>
                <?php while ($row = $gewogs->fetch(PDO::FETCH_ASSOC)): ?>
                    <?php $picked = ((string) $row['gewog_id'] === $gewogId); ?>
                    <option value="<?= $row['gewog_id'] ?>"
                        <?php if ($picked): ?>selected<?php endif; ?>>
                        <?= htmlspecialchars($row['gewog_name']) ?>
                    </option>
                <?php endwhile; ?>
            <?php endif; ?>
        </select>

        <label for="village_id">Village</label>
        <select id="village_id" name="village_id"
            <?php if ($villages === false): ?>disabled<?php endif; ?>>
            <option value="">-- Choose a Village --</option>
            <?php if ($villages !== false): ?>
                <?php while ($row = $villages->fetch(PDO::FETCH_ASSOC)): ?>
                    <?php $picked = ((string) $row['village_id'] === $villageId); ?>
                    <option value="<?= $row['village_id'] ?>"
                        <?php if ($picked): ?>selected<?php endif; ?>>
                        <?= htmlspecialchars($row['village_name']) ?>
                    </option>
                <?php endwhile; ?>
            <?php endif; ?>
        </select>

         <p id="address_message" class="hint"></p>
        <?php if ($addressError !== ''): ?>
            <p class="error"><?= htmlspecialchars($addressError) ?></p>
        <?php endif; ?>
    </fieldset>

    <label for="enrollment">Enrollment *</label>
    <input type="text" id="enrollment" name="enrollment" value="<?= htmlspecialchars($enrollment) ?>">
    <?php if ($enrollmentError !== ''): ?>
        <p class="error"><?= htmlspecialchars($enrollmentError) ?></p>
    <?php endif; ?>

    <label for="guardian">Guardian *</label>
    <input type="text" id="guardian" name="guardian" value="<?= htmlspecialchars($guardian) ?>">
    <?php if ($guardianError !== ''): ?>
        <p class="error"><?= htmlspecialchars($guardianError) ?></p>
    <?php endif; ?>

    <label for="last_school">Last School *</label>
    <input type="text" id="last_school" name="last_school" value="<?= htmlspecialchars($lastSchool) ?>">
    <?php if ($schoolError !== ''): ?>
        <p class="error"><?= htmlspecialchars($schoolError) ?></p>
    <?php endif; ?>

    <label for="course">Course *</label>
    <input type="text" id="course" name="course" value="<?= htmlspecialchars($course) ?>">
    <?php if ($courseError !== ''): ?>
        <p class="error"><?= htmlspecialchars($courseError) ?></p>
    <?php endif; ?>

    <label for="batch">Batch *</label>
    <input type="text" id="batch" name="batch" value="<?= htmlspecialchars($batch) ?>">
    <?php if ($batchError !== ''): ?>
        <p class="error"><?= htmlspecialchars($batchError) ?></p>
    <?php endif; ?>

        <label for="start_date">Batch Start Date *</label>
    <input type="date" id="start_date" name="start_date" value="<?= htmlspecialchars($startDate) ?>">
    <?php if ($startError !== ''): ?>
        <p class="error"><?= htmlspecialchars($startError) ?></p>
    <?php endif; ?>

    <label for="end_date">Batch End Date *</label>
    <input type="date" id="end_date" name="end_date" value="<?= htmlspecialchars($endDate) ?>">
    <?php if ($endError !== ''): ?>
        <p class="error"><?= htmlspecialchars($endError) ?></p>
    <?php endif; ?>

    <p class="mt-3"><button type="submit" class="btn btn-primary">Save student</button></p>
</form>

<script src="public/js/address.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>


