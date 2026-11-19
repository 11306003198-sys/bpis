<?php // index.php - SIRMS home page
$pageTitle = 'Home';
$activePage = 'home';
include __DIR__ . '/includes/header.php';
?>

<section class="bg-white border rounded-4 p-4 p-lg-5 mb-4">
    <p class="text-uppercase text-primary fw-semibold small mb-2">Welcome to SIRMS</p>
    <h1 class="h2 mb-2">Student Information and Registration Management System — classroom version.</h1>
    <p class="text-secondary mb-3">
        Register students and organize student, enrollment, and academic records.
    </p>
    <p class="hint text-muted small mb-4">Synthetic data only. Never type real personal details.</p>
    <a class="btn btn-primary" href="students.php">Student list</a>
    <a class="btn btn-outline-primary ms-2" href="add_student.php">Add a student (Registration)</a>
    <a class="btn btn-outline-secondary ms-2" href="registration.php">Register a student</a>
    <a class="btn btn-outline-secondary ms-2" href="search.php">Search students</a>
</section>

<div class="mb-3">
    <h2 class="h4 mb-1">Student management</h2>
    <p class="text-secondary mb-0">Choose a section to continue.</p>
</div>

<div class="row g-3">
    <div class="col-sm-6 col-lg-4" id="admissions">
        <article class="card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <h3 class="h5">Student Registration</h3>
                <p class="text-secondary">Add a student to the database or enter schooling details.</p>
                <a class="btn btn-primary" href="add_student.php">Add a student</a>
                <a class="btn btn-outline-primary ms-2" href="registration.php">Open registration</a>
            </div>
        </article>
    </div>
    <div class="col-sm-6 col-lg-4" id="student-records">
        <article class="card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <h3 class="h5">Student Records</h3>
                <p class="text-secondary">View the full student list or search by student number.</p>
                <a class="btn btn-primary" href="students.php">Student list</a>
                <a class="btn btn-outline-primary ms-2" href="search.php">Search students</a>
                <p class="small text-secondary mt-3 mb-0">
                    Search is currently a demonstration and is not connected to a student database.
                </p>
            </div>
        </article>
    </div>
    <div class="col-sm-6 col-lg-4" id="enrollment">
        <article class="card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <h3 class="h5">Enrollment</h3>
                <p class="text-secondary mb-0">Manage student enrollment and registration status.</p>
                <span class="badge text-bg-light mt-3">Coming soon</span>
            </div>
        </article>
    </div>
    <div class="col-sm-6 col-lg-4" id="programs-classes">
        <article class="card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <h3 class="h5">Programs &amp; Classes</h3>
                <p class="text-secondary mb-0">Organize academic programs, classes, and sections.</p>
                <span class="badge text-bg-light mt-3">Coming soon</span>
            </div>
        </article>
    </div>
    <div class="col-sm-6 col-lg-4" id="reports">
        <article class="card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <h3 class="h5">Reports</h3>
                <p class="text-secondary mb-0">View student and enrollment summaries.</p>
                <span class="badge text-bg-light mt-3">Coming soon</span>
            </div>
        </article>
    </div>
    <div class="col-sm-6 col-lg-4" id="help">
        <article class="card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <h3 class="h5">Help &amp; Support</h3>
                <p class="text-secondary mb-0">Help and guidance for using the student management system.</p>
                <span class="badge text-bg-light mt-3">Coming soon</span>
            </div>
        </article>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
