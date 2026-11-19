<?php
// Student registration with server-side validation and database storage.
// Validate all input on the server, escape every printed value, and redirect after success.

$fullName = '';
$fullNameError = '';
$email = '';
$emailError = '';
$mobile = '';
$mobileError = '';
$noContact = false;
$contactError = '';
$year = '';
$yearError = '';
$yearUnknown = false;
$houseNumber = '';
$houseNumberError = '';
$houseUnavailable = false;
$houseContactError = '';
$databaseError = '';
$validationErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $noContact = isset($_POST['no_contact']);
    $year = trim($_POST['completion_year'] ?? '');
    $yearUnknown = isset($_POST['year_unknown']);
    $houseNumber = (string)($_POST['house_number'] ?? '');
    $houseUnavailable = isset($_POST['house_unavailable']);

    // Full name: required, 1–150 characters.
    if ($fullName === '') {
        $fullNameError = 'Please enter your full name.';
    } elseif (mb_strlen($fullName) > 150) {
        $fullNameError = 'Full name must be 150 characters or fewer.';
    }

    // Email: optional; validate only when supplied.
    if ($email !== '') {
        if (mb_strlen($email) > 254) {
            $emailError = 'Email must be 254 characters or fewer.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailError = 'Enter an email like name@example.com.';
        }
    }

    // Mobile: optional text, maximum 30 characters. Do not convert to a number.
    if (mb_strlen($mobile) > 30) {
        $mobileError = 'Mobile must be 30 characters or fewer.';
    }

    // Give an email/mobile OR declare that no direct contact is available.
    $hasContact = ($email !== '' || $mobile !== '');
    if (!$hasContact && !$noContact) {
        $contactError = 'Give an email or mobile, or tick the box.';
    } elseif ($hasContact && $noContact) {
        $contactError = 'You gave a contact, so untick the box.';
    }

    // Completion year: four digits, not in the future, OR "Not known".
    $thisYear = (int) date('Y');
    if ($yearUnknown && $year !== '') {
        $yearError = 'Enter a year OR tick Not known — not both.';
    } elseif (!$yearUnknown) {
        if (strlen($year) !== 4 || !ctype_digit($year)) {
            $yearError = 'Enter a four-digit year, e.g. 2023, or tick Not known.';
        } elseif ((int) $year > $thisYear) {
            $yearError = 'The year cannot be after ' . $thisYear . '.';
        }
    }

    // Stretch task: house number is text, maximum 50 characters, kept as typed.
    if (mb_strlen($houseNumber) > 50) {
        $houseNumberError = 'House number must be 50 characters or fewer.';
    }
    if ($houseUnavailable && $houseNumber !== '') {
        $houseContactError = 'Enter a house number OR tick Unavailable — not both.';
    }

    $validationErrors = array_filter([
        $fullNameError,
        $emailError,
        $mobileError,
        $contactError,
        $yearError,
        $houseNumberError,
        $houseContactError,
    ]);

    // Save valid registrations, then redirect to avoid resubmitting on refresh.
    if ($validationErrors === []) {
        try {
            require_once __DIR__ . '/includes/db.php';

            $studentNumber = 'STU-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(6)));
            $statement = $pdo->prepare(
                'INSERT INTO students (
                    student_number,
                    full_name,
                    email,
                    mobile,
                    no_direct_contact,
                    completion_year,
                    house_number,
                    house_unavailable
                ) VALUES (
                    :student_number,
                    :full_name,
                    :email,
                    :mobile,
                    :no_direct_contact,
                    :completion_year,
                    :house_number,
                    :house_unavailable
                )'
            );
            $statement->execute([
                'student_number' => $studentNumber,
                'full_name' => $fullName,
                'email' => $email !== '' ? $email : null,
                'mobile' => $mobile !== '' ? $mobile : null,
                'no_direct_contact' => $noContact ? 1 : 0,
                'completion_year' => $yearUnknown ? null : (int) $year,
                'house_number' => $houseUnavailable || $houseNumber === '' ? null : $houseNumber,
                'house_unavailable' => $houseUnavailable ? 1 : 0,
            ]);

            header('Location: registration.php?saved=1&student_number=' . rawurlencode($studentNumber));
            exit;
        } catch (PDOException $e) {
            error_log('Student registration insert failed: ' . $e->getMessage());
            $databaseError = 'The registration could not be saved. Please try again.';
        }
    }
}

// Get the latest students from the same database connection used by the form.
$students = [];
$studentListError = '';
try {
    require_once __DIR__ . '/includes/db.php';
    $listStatement = $pdo->query(
        'SELECT student_id, student_number, full_name, email, mobile, created_at
         FROM students
         ORDER BY student_id DESC'
    );
    $students = $listStatement->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Could not load registered students: ' . $e->getMessage());
    $studentListError = 'The registered student list could not be loaded.';
}
?>
<?php
$pageTitle = 'Student Registration';
$activePage = 'registration';
include __DIR__ . '/includes/header.php';
?>

<section class="bg-white border rounded-4 p-4 p-lg-5 mb-4">
    <h1 class="h2">Student Registration</h1>
    <p class="text-secondary">Enter the student's details and previous schooling information.</p>

    <?php if (isset($_GET['saved']) && $_GET['saved'] === '1'): ?>
        <p class="alert alert-success">
            Registration saved successfully.
            <?php if (isset($_GET['student_number']) && is_string($_GET['student_number'])): ?>
                Student number: <strong><?= htmlspecialchars($_GET['student_number'], ENT_QUOTES, 'UTF-8') ?></strong>
            <?php endif; ?>
        </p>
    <?php endif; ?>
    <?php if ($databaseError !== ''): ?>
        <p class="alert alert-danger" role="alert"><?= htmlspecialchars($databaseError, ENT_QUOTES, 'UTF-8') ?></p>
    <?php elseif ($validationErrors !== []): ?>
        <div class="alert alert-danger" role="alert" aria-labelledby="validation-summary-title">
            <h2 class="h6" id="validation-summary-title">Please correct the following before submitting:</h2>
            <ul class="mb-0">
                <?php foreach ($validationErrors as $validationError): ?>
                    <li><?= htmlspecialchars($validationError, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="registration.php" method="post" class="mt-4" novalidate>
        <label class="form-label mt-3" for="full_name">Full name *</label>
        <input class="form-control<?= $fullNameError !== '' ? ' is-invalid' : '' ?>" id="full_name" name="full_name" type="text" maxlength="150"
               aria-invalid="<?= $fullNameError !== '' ? 'true' : 'false' ?>"
               value="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>" required>
        <?php if ($fullNameError !== ''): ?>
            <div class="invalid-feedback d-block"><?= htmlspecialchars($fullNameError, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <label class="form-label mt-3" for="email">Email (optional)</label>
        <input class="form-control<?= $emailError !== '' ? ' is-invalid' : '' ?>" id="email" name="email" type="email" maxlength="254"
               aria-invalid="<?= $emailError !== '' ? 'true' : 'false' ?>"
               value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
        <?php if ($emailError !== ''): ?>
            <div class="invalid-feedback d-block"><?= htmlspecialchars($emailError, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <label class="form-label mt-3" for="mobile">Mobile (optional)</label>
        <input class="form-control<?= $mobileError !== '' ? ' is-invalid' : '' ?>" id="mobile" name="mobile" type="text" maxlength="30"
               aria-invalid="<?= $mobileError !== '' ? 'true' : 'false' ?>"
               value="<?= htmlspecialchars($mobile, ENT_QUOTES, 'UTF-8') ?>">
        <?php if ($mobileError !== ''): ?>
            <div class="invalid-feedback d-block"><?= htmlspecialchars($mobileError, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <div class="form-check mt-3">
            <input class="form-check-input<?= $contactError !== '' ? ' is-invalid' : '' ?>" id="no_contact" name="no_contact" type="checkbox"
                   <?= $noContact ? 'checked' : '' ?>>
            <label class="form-check-label" for="no_contact">No direct contact available</label>
        </div>
        <?php if ($contactError !== ''): ?>
            <div class="invalid-feedback d-block"><?= htmlspecialchars($contactError, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <label class="form-label mt-3" for="completion_year">School completion year</label>
        <input class="form-control<?= $yearError !== '' ? ' is-invalid' : '' ?>" id="completion_year" name="completion_year" type="text" maxlength="4"
               placeholder="e.g. 2023"
               aria-invalid="<?= $yearError !== '' ? 'true' : 'false' ?>"
               value="<?= htmlspecialchars($year, ENT_QUOTES, 'UTF-8') ?>">
        <div class="form-check mt-2">
            <input class="form-check-input" id="year_unknown" name="year_unknown" type="checkbox"
                   <?= $yearUnknown ? 'checked' : '' ?>>
