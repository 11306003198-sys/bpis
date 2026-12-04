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

// ---------- 2. Read + check (only after Submit) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/includes/csrf_check.php'; // Week 9: CSRF token

    $studentNumber = trim($_POST['student_number']);
    $fullName      = trim($_POST['full_name']);
    $email         = trim($_POST['email']);
    $mobile        = trim($_POST['mobile']);
    $noContact     = isset($_POST['no_contact']);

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

    // ---------- 3. All checks passed? Save with a prepared statement ----------
    if ($numberError === '' && $nameError === '' && $emailError === ''
        && $mobileError === '' && $contactError === '') {

        $emailValue = $email;
        if ($emailValue === '') {
            $emailValue = null;          // NULL = not given
        }
        $mobileValue = $mobile;
        if ($mobileValue === '') {
            $mobileValue = null;
        }
        $noContactValue = 0;
        if ($noContact) {
            $noContactValue = 1;
        }

        $sql = 'INSERT INTO students
                (student_number, full_name, email, mobile, no_direct_contact)
                VALUES (:number, :name, :email, :mobile, :nocontact)';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':number', $studentNumber);
        $stmt->bindValue(':name', $fullName);
        $stmt->bindValue(':email', $emailValue);
        $stmt->bindValue(':mobile', $mobileValue);
        $stmt->bindValue(':nocontact', $noContactValue);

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

    <p><button type="submit">Save student</button></p>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
