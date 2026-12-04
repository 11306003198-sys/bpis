<?php
// create_account.php — an ADMINISTRATOR creates a login for someone.
// SIRMS has no public sign-up page: accounts are created by an administrator.
require_once __DIR__ . '/includes/require_admin.php';
require_once __DIR__ . '/includes/db.php';


// ---------- A. Administrators only: done by require_admin.php above

// ---------- B. Starting values
$username      = '';
$role          = 'Student';
$number        = '';
$usernameError = '';
$passwordError = '';
$roleError     = '';
$numberError   = '';
$studentId     = null;

// ---------- C. Form sent? Read and check it
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/includes/csrf_check.php'; // Week 9: CSRF token

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role     = $_POST['role'];
    $number   = trim($_POST['student_number']);

    if (!ctype_alnum($username) || mb_strlen($username) < 3
        || mb_strlen($username) > 50) {
        $usernameError = 'Username: 3 to 50 letters or digits, no spaces.';
    }
    if (mb_strlen($password) < 8) {
        $passwordError = 'Password must be at least 8 characters.';
    }
    if ($role !== 'Student' && $role !== 'Registration' && $role !== 'Admin') {
        $roleError = 'Choose a role from the list.';
    }

    // ---------- D. A Student account must point at a real student
    if ($role === 'Student') {
        $sql = 'SELECT student_id FROM students WHERE student_number = :number';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':number', $number);
        $stmt->execute();
        $studentId = $stmt->fetchColumn();      // the id, or false
        if ($studentId === false) {
            $numberError = 'No student has that number.';
            $studentId = null;
        }
    }

    // ---------- E. No errors? Save with a HASH, never the password
    $noErrors = ($usernameError === '' && $passwordError === ''
                 && $roleError === '' && $numberError === '');
    if ($noErrors) {
        $sql = 'INSERT INTO users (username, password_hash, role, student_id)
                VALUES (:username, :hash, :role, :sid)';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':username', $username);
        $stmt->bindValue(':hash', password_hash($password, PASSWORD_DEFAULT));
        $stmt->bindValue(':role', $role);
        $stmt->bindValue(':sid', $studentId);
        try {
            $stmt->execute();
            header('Location: create_account.php?created=1');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $usernameError = 'That username is already taken.';
            } else {
                throw $e;
            }
        }
    }
}

$pageTitle = 'Create account';
include __DIR__ . '/includes/header.php';
?>
<h1>Create an account</h1>

<?php if (isset($_GET['created'])): ?>
    <p class="success">Account created. Give the user their password in person.</p>
<?php endif; ?>

<form action="create_account.php" method="post" novalidate>
    <?php include __DIR__ . '/includes/csrf_field.php'; ?>
    <label for="username">Username *</label>
    <input type="text" id="username" name="username"
           value="<?= htmlspecialchars($username) ?>">
    <?php if ($usernameError !== ''): ?>
        <p class="error"><?= htmlspecialchars($usernameError) ?></p>
    <?php endif; ?>

    <label for="password">Starting password * (at least 8 characters)</label>
    <input type="password" id="password" name="password">
    <?php if ($passwordError !== ''): ?>
        <p class="error"><?= htmlspecialchars($passwordError) ?></p>
    <?php endif; ?>

    <label for="role">Role *</label>
    <select id="role" name="role">
        <option value="Student"
            <?php if ($role === 'Student'): ?>selected<?php endif; ?>>
            Student</option>
        <option value="Registration"
            <?php if ($role === 'Registration'): ?>selected<?php endif; ?>>
            Registration</option>
        <option value="Admin"
            <?php if ($role === 'Admin'): ?>selected<?php endif; ?>>
            Admin</option>
    </select>
    <?php if ($roleError !== ''): ?>
        <p class="error"><?= htmlspecialchars($roleError) ?></p>
    <?php endif; ?>

    <label for="student_number">Student number (Student accounts only)</label>
    <input type="text" id="student_number" name="student_number"
           value="<?= htmlspecialchars($number) ?>">
    <?php if ($numberError !== ''): ?>
        <p class="error"><?= htmlspecialchars($numberError) ?></p>
    <?php endif; ?>

    <p><button type="submit">Create account</button></p>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
