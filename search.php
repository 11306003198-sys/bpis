<?php
$studentNumber = '';
$searchSubmitted = false;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['q']) && is_string($_GET['q'])) {
    $studentNumber = trim($_GET['q']);
    $searchSubmitted = true;
}

$pageTitle = 'Search Students';
$activePage = 'search';
include __DIR__ . '/includes/header.php';
?>

<section class="bg-white border rounded-4 p-4 p-lg-5">
    <h1 class="h2">Search Students</h1>
    <p class="text-secondary">
        Enter a student number to search student records.
    </p>

    <form method="get" action="search.php" class="row g-2 align-items-end">
        <div class="col-sm-8 col-md-6">
            <label class="form-label" for="q">Student number</label>
            <input
                id="q"
                name="q"
                type="search"
                class="form-control"
                value="<?= htmlspecialchars($studentNumber, ENT_QUOTES, 'UTF-8') ?>"
                maxlength="50"
                required
            >
        </div>
        <div class="col-sm-auto">
            <button class="btn btn-primary" type="submit">Search</button>
        </div>
    </form>

    <?php if ($searchSubmitted && $studentNumber !== ''): ?>
        <div class="alert alert-info mt-4 mb-0" role="status">
            Search for student number
            <strong><?= htmlspecialchars($studentNumber, ENT_QUOTES, 'UTF-8') ?></strong>.
            Student database lookup is not connected yet.
        </div>
    <?php elseif ($searchSubmitted): ?>
        <div class="alert alert-warning mt-4 mb-0" role="status">
            Enter a student number to search.
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
