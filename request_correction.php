<?php
// request_correction.php?number=T001
// Saves a correction as a DRAFT in profile_revisions.
// The students table (the verified profile) is NOT changed.
require_once __DIR__ . '/includes/db.php';

// ---------- A. Which student? (from the URL until Week 8 login)
$number = '';
if (isset($_GET['number'])) {
    $number = trim($_GET['number']);
}

// ---------- B. Find the verified profile
$sql = 'SELECT * FROM students WHERE student_number = :number';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':number', $number);
$stmt->execute();
$student = $stmt->fetch(PDO::FETCH_ASSOC);   // one row, or false if not found

// ---------- C. Starting values: empty boxes, no errors
$fullName = '';
$email = '';
$mobile = '';
$noContact = false;

$nameError = '';
$emailError = '';
$mobileError = '';
$contactError = '';

$openCount = 0;

if ($student !== false) {
    // ---------- D. Only ONE open correction per student (case rule)
    $sql = "SELECT COUNT(*) FROM profile_revisions
            WHERE student_id = :id
              AND status IN ('Draft', 'Submitted', 'Returned')";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $student['student_id']);
    $stmt->execute();
    $openCount = (int) $stmt->fetchColumn();   // 0 means none open

    // ---------- E. First visit: copy the verified values into the boxes
    $fullName = $student['full_name'];
    if ($student['email'] !== null) {
        $email = $student['email'];
    }
    if ($student['mobile'] !== null) {
        $mobile = $student['mobile'];
    }
    if ((int) $student['no_direct_contact'] === 1) {
        $noContact = true;
    }
}

// ---------- F. Form sent? Read it and check it (same rules as Week 6)
$canSave = ($student !== false && $openCount === 0);

if ($canSave && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName  = trim($_POST['full_name']);
    $email     = trim($_POST['email']);
    $mobile    = trim($_POST['mobile']);
    $noContact = isset($_POST['no_contact']);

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
        $contactError = 'Give an email or mobile, or tick "No direct contact".';
    } elseif ($hasContact && $noContact) {
        $contactError = 'You gave a contact, so please untick the box.';
    }

    // ---------- G. No errors? Save the Draft
    $noErrors = ($nameError === '' && $emailError === ''
                 && $mobileError === '' && $contactError === '');

    if ($noErrors) {
        // An empty box is saved as NULL (unknown), not as ''
        $emailValue = null;
        if ($email !== '') {
            $emailValue = $email;
        }
        $mobileValue = null;
        if ($mobile !== '') {
            $mobileValue = $mobile;
        }
        $noContactValue = 0;
        if ($noContact) {
            $noContactValue = 1;
        }

        $sql = 'INSERT INTO profile_revisions
                (student_id, full_name, email, mobile, no_direct_contact)
                VALUES (:id, :name, :email, :mobile, :nocontact)';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $student['student_id']);
        $stmt->bindValue(':name', $fullName);
        $stmt->bindValue(':email', $emailValue);
        $stmt->bindValue(':mobile', $mobileValue);
        $stmt->bindValue(':nocontact', $noContactValue);
        $stmt->execute();          // status is 'Draft' by DEFAULT

        // Post/Redirect/Get: go to the list, so a refresh cannot save twice
        header('Location: my_corrections.php?number=' . urlencode($number)
               . '&saved=1');
        exit;
    }
}

// ---------- H. Start the page
if ($student === false) {
    http_response_code(404);
}
$pageTitle = 'Request a correction';
include __DIR__ . '/includes/header.php';
?>
<?php if ($student === false): ?>

    <h1>Student not found</h1>
    <p><a href="students.php">Back to the student list</a></p>

<?php elseif ($openCount > 0): ?>

    <h1>Request a correction</h1>
    <p class="notice">You already have an open correction.</p>
    <p><a href="my_corrections.php?number=<?= urlencode($number) ?>">
        See my corrections</a></p>

<?php else: ?>

    <h1>Request a correction</h1>
    <p>Change only what is wrong. Registration checks it later.</p>

    <form action="request_correction.php?number=<?= urlencode($number) ?>"
          method="post" novalidate>

        <label for="full_name">Full name *</label>
        <input type="text" id="full_name" name="full_name"
               value="<?= htmlspecialchars($fullName) ?>">
        <?php if ($nameError !== ''): ?>
            <p class="error"><?= htmlspecialchars($nameError) ?></p>
        <?php endif; ?>

        <?php if ($contactError !== ''): ?>
            <p class="error"><?= htmlspecialchars($contactError) ?></p>
        <?php endif; ?>

        <label for="email">Email (optional)</label>
        <input type="email" id="email" name="email"
               value="<?= htmlspecialchars($email) ?>">
        <?php if ($emailError !== ''): ?>
            <p class="error"><?= htmlspecialchars($emailError) ?></p>
        <?php endif; ?>

        <label for="mobile">Mobile (optional)</label>
        <input type="text" id="mobile" name="mobile"
               value="<?= htmlspecialchars($mobile) ?>">
        <?php if ($mobileError !== ''): ?>
            <p class="error"><?= htmlspecialchars($mobileError) ?></p>
        <?php endif; ?>

        <label>
            <input type="checkbox" name="no_contact"
                   <?php if ($noContact): ?>checked<?php endif; ?>>
            No direct contact available
        </label>

        <p><button type="submit">Save draft</button></p>
    </form>

<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
