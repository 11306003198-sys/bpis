<?php
// login.php — check a username and password, then remember the user.
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';

// ---------- A. Already logged in? Go to the home page
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$username = '';
$loginError = '';

// ---------- B. Form sent? Read it
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/includes/csrf_check.php'; // Week 9: CSRF token

    $username = trim($_POST['username']);
    $password = $_POST['password']; // never trim a password

    // ---------- C. Find an active account with this username
    $sql = 'SELECT * FROM users WHERE username = :username AND is_active = 1';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':username', $username);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC); // one row, or false

    // ---------- D. Check the password against the stored hash
    $passwordOk = false;
    if ($user !== false) {
        $passwordOk = password_verify($password, $user['password_hash']);
    }

    // ---------- E. Correct? New session ID, remember the user, go home
    if ($passwordOk) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['student_id'] = $user['student_id']; // null for staff

        header('Location: index.php');
        exit;
    }

    // ---------- F. Wrong? ONE message for every failure
    $loginError = 'Username or password is incorrect.';
}

$pageTitle = 'Log in';
include __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-12 col-md-8 col-lg-5">
<h1 class="h2 mb-4">Log in to SIRMS</h1>

<?php if (isset($_GET['loggedout'])): ?>
    <p class="alert alert-success" role="status">You have logged out.</p>
<?php endif; ?>

<?php if ($loginError !== ''): ?>
    <p class="alert alert-danger" role="alert"><?= htmlspecialchars($loginError) ?></p>
<?php endif; ?>

<form action="login.php" method="post">
    <?php include __DIR__ . '/includes/csrf_field.php'; ?>
    <div class="mb-3">
        <label class="form-label" for="username">Username</label>
        <input class="form-control" type="text" id="username" name="username"
               autocomplete="username" value="<?= htmlspecialchars($username) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <input class="form-control" type="password" id="password" name="password"
               autocomplete="current-password" required>
    </div>

    <button class="btn btn-primary" type="submit">Log in</button>
</form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
