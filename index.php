<?php // index.php - SIRMS home page
require_once __DIR__ . '/includes/require_login.php';
$pageTitle = 'Home';
$activePage = 'home';
include __DIR__ . '/includes/header.php';

$isStudent = (($_SESSION['role'] ?? '') === 'Student');
?>

<section class="rounded-4 p-4 p-lg-5 mb-4 text-white shadow-sm"
         style="background: linear-gradient(135deg, var(--sirms-navy) 0%, var(--sirms-blue) 100%);">
    <span class="badge rounded-pill text-uppercase fw-semibold mb-3 px-3 py-2"
          style="background: rgba(255, 255, 255, 0.16); color: #eaf4f7;">
        Welcome to SIRMS
    </span>
    <h1 class="h2 fw-bold mb-2">Student Information and Registration Management System — classroom version.</h1>
    <p class="mb-3" style="color: #dceef3;">
        Register students and organize student, enrollment, and academic records.
    </p>
    <p class="small mb-4" style="color: #b8dce6;">Synthetic data only. Never type real personal details.</p>

    <div class="d-flex flex-wrap gap-2">
        <?php if ($isStudent): ?>
            <a class="btn btn-light fw-semibold" style="color: var(--sirms-navy);" href="view_student.php">My profile</a>
            <a class="btn btn-outline-light" href="my_corrections.php">My corrections</a>
            <a class="btn btn-outline-light" href="request_correction.php">Request a correction</a>
        <?php else: ?>
            <a class="btn btn-light fw-semibold" style="color: var(--sirms-navy);" href="students.php">Student list</a>
            <a class="btn btn-outline-light" href="add_student.php">Add a student (Registration)</a>
            <?php if (($_SESSION['role'] ?? '') === 'Admin'): ?>
                <a class="btn btn-outline-light" href="create_account.php">Create account</a>
            <?php endif; ?>
            <a class="btn btn-outline-light" href="registration.php">Register a student</a>
            <a class="btn btn-outline-light" href="search.php">Search students</a>
        <?php endif; ?>
    </div>
</section>

<div class="mb-3">
    <h2 class="h4 fw-bold mb-1" style="color: var(--sirms-navy);">
        <?= $isStudent ? 'My student portal' : 'Student management' ?>
    </h2>
    <p class="text-secondary mb-0">Choose a section to continue.</p>
</div>

<div class="row g-3">
    <?php if ($isStudent): ?>
        <div class="col-sm-6 col-lg-4" id="my-profile">
            <article class="card h-100 border-0 shadow-sm" style="border-top: 4px solid var(--sirms-blue) !important;">
                <div class="card-body p-4">
                    <h3 class="h5 fw-bold" style="color: var(--sirms-navy);">My Profile</h3>
                    <p class="text-secondary">View your personal and registration details stored in SIRMS.</p>
                    <a class="btn text-white" style="background: var(--sirms-blue);" href="view_student.php">Open my profile</a>
                </div>
            </article>
        </div>
        <div class="col-sm-6 col-lg-4" id="my-corrections">
            <article class="card h-100 border-0 shadow-sm" style="border-top: 4px solid var(--sirms-navy) !important;">
                <div class="card-body p-4">
                    <h3 class="h5 fw-bold" style="color: var(--sirms-navy);">Record Corrections</h3>
                    <p class="text-secondary">Check your correction drafts or submit a new request.</p>
                    <a class="btn text-white" style="background: var(--sirms-navy);" href="my_corrections.php">My corrections</a>
                    <a class="btn btn-outline-secondary ms-2" href="request_correction.php">Request correction</a>
                </div>
            </article>
        </div>
    <?php else: ?>
        <div class="col-sm-6 col-lg-4" id="admissions">
            <article class="card h-100 border-0 shadow-sm" style="border-top: 4px solid var(--sirms-blue) !important;">
                <div class="card-body p-4">
                    <h3 class="h5 fw-bold" style="color: var(--sirms-navy);">Student Registration</h3>
                    <p class="text-secondary">Add a student to the database or enter schooling details.</p>
                    <a class="btn text-white" style="background: var(--sirms-blue);" href="add_student.php">Add a student</a>
                    <a class="btn btn-outline-secondary ms-2" href="registration.php">Open registration</a>
                </div>
            </article>
        </div>
        <div class="col-sm-6 col-lg-4" id="student-records">
            <article class="card h-100 border-0 shadow-sm" style="border-top: 4px solid var(--sirms-navy) !important;">
                <div class="card-body p-4">
                    <h3 class="h5 fw-bold" style="color: var(--sirms-navy);">Student Records</h3>
                    <p class="text-secondary">View the full student list or search by student number.</p>
                    <a class="btn text-white" style="background: var(--sirms-navy);" href="students.php">Student list</a>
                    <a class="btn btn-outline-secondary ms-2" href="search.php">Search students</a>
                    <p class="small text-secondary mt-3 mb-0">
                        Search is currently a demonstration and is not connected to a student database.
                    </p>
                </div>
            </article>
        </div>
    <?php endif; ?>

    <div class="col-sm-6 col-lg-4" id="enrollment">
        <article class="card h-100 border-0 shadow-sm" style="border-top: 4px solid #6c8fa3 !important;">
            <div class="card-body p-4">
                <h3 class="h5 fw-bold" style="color: var(--sirms-navy);">Enrollment</h3>
                <p class="text-secondary mb-0">Manage student enrollment and registration status.</p>
                <span class="badge mt-3" style="background: #eaf4f7; color: var(--sirms-blue);">Coming soon</span>
            </div>
        </article>
    </div>
    <div class="col-sm-6 col-lg-4" id="programs-classes">
        <article class="card h-100 border-0 shadow-sm" style="border-top: 4px solid #6c8fa3 !important;">
            <div class="card-body p-4">
                <h3 class="h5 fw-bold" style="color: var(--sirms-navy);">Programs &amp; Classes</h3>
                <p class="text-secondary mb-0">Organize academic programs, classes, and sections.</p>
                <span class="badge mt-3" style="background: #eaf4f7; color: var(--sirms-blue);">Coming soon</span>
            </div>
        </article>
    </div>
    <div class="col-sm-6 col-lg-4" id="reports">
        <article class="card h-100 border-0 shadow-sm" style="border-top: 4px solid #6c8fa3 !important;">
            <div class="card-body p-4">
                <h3 class="h5 fw-bold" style="color: var(--sirms-navy);">Reports</h3>
                <p class="text-secondary mb-0">View student and enrollment summaries.</p>
                <span class="badge mt-3" style="background: #eaf4f7; color: var(--sirms-blue);">Coming soon</span>
            </div>
        </article>
    </div>
    <div class="col-sm-6 col-lg-4" id="help">
        <article class="card h-100 border-0 shadow-sm" style="border-top: 4px solid #6c8fa3 !important;">
            <div class="card-body p-4">
                <h3 class="h5 fw-bold" style="color: var(--sirms-navy);">Help &amp; Support</h3>
                <p class="text-secondary mb-0">Help and guidance for using the student management system.</p>
                <span class="badge mt-3" style="background: #eaf4f7; color: var(--sirms-blue);">Coming soon</span>
            </div>
        </article>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
