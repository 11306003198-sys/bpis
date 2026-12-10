<?php // includes/header.php
require_once __DIR__ . '/session.php';

// Each page sets $pageTitle BEFORE including this file.
if (!isset($pageTitle)) {
    $pageTitle = 'SIRMS';
}
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | SIRMS</title>
    <link rel="stylesheet" href="public/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css?v=2">

    <style>
        :root {
            --sirms-navy: #12304a;
            --sirms-blue: #176b87;
            --sirms-mist: #f2f7f9;
        }

        body {
            background: var(--sirms-mist);
            color: #203342;
        }

        .sirms-topbar {
            background: var(--sirms-navy);
            color: #eaf4f7;
            font-size: .875rem;
        }

        .sirms-brand {
            color: var(--sirms-navy);
            font-weight: 700;
            letter-spacing: .02em;
        }

        .sirms-brand:hover {
            color: var(--sirms-blue);
        }

        .sirms-brand-mark {
            align-items: center;
            background: var(--sirms-blue);
            border-radius: .65rem;
            color: #fff;
            display: inline-flex;
            height: 2.5rem;
            justify-content: center;
            margin-right: .65rem;
            width: 2.5rem;
        }

        .navbar .nav-link {
            border-radius: .5rem;
            color: #405563;
            font-weight: 500;
            padding-left: .85rem;
            padding-right: .85rem;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            background: #eaf4f7;
            color: var(--sirms-blue);
        }

        .sirms-page {
            min-height: 65vh;
        }
    </style>
</head>
<body>
<div class="sirms-topbar py-2">
    <div class="container d-flex justify-content-between">
        <span>Student Information and Registration Management System</span>
        <span class="d-none d-sm-inline">SIRMS</span>
    </div>
</div>
<header class="bg-white border-bottom">
    <nav class="navbar navbar-expand-lg container py-3" aria-label="Main navigation">
        <a class="navbar-brand sirms-brand d-flex align-items-center" href="index.php">
            <span class="sirms-brand-mark" aria-hidden="true">S</span>
            <span>SIRMS</span>
        </a>
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#bpisNavigation"
            aria-controls="bpisNavigation"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="bpisNavigation">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link<?= $activePage === 'home' ? ' active' : '' ?>"
                       <?= $activePage === 'home' ? 'aria-current="page"' : '' ?>
                       href="index.php">Dashboard</a>
                </li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] !== 'Student'): ?>
                        <li class="nav-item">
                            <a class="nav-link<?= $activePage === 'students' ? ' active' : '' ?>"
                               <?= $activePage === 'students' ? 'aria-current="page"' : '' ?>
                               href="students.php">Students</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link<?= $activePage === 'add_student' ? ' active' : '' ?>"
                               <?= $activePage === 'add_student' ? 'aria-current="page"' : '' ?>
                               href="add_student.php">Add student</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link<?= $activePage === 'live_search' ? ' active' : '' ?>"
                               <?= $activePage === 'live_search' ? 'aria-current="page"' : '' ?>
                               href="live_search.php">Live search</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link<?= $activePage === 'report' ? ' active' : '' ?>"
                               <?= $activePage === 'report' ? 'aria-current="page"' : '' ?>
                               href="report.php">Report</a>
                        </li>
                    <?php endif; ?>

                    <?php if ($_SESSION['role'] === 'Admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link<?= $activePage === 'create_account' ? ' active' : '' ?>"
                               <?= $activePage === 'create_account' ? 'aria-current="page"' : '' ?>
                               href="create_account.php">Create account</a>
                        </li>
                    <?php endif; ?>

                    <?php if (in_array(strtolower($_SESSION['role'] ?? ''), ['registration', 'registrar'])): ?>
    <li class="nav-item">
        <a class="nav-link" href="corrections.php">Corrections</a>
    </li>
<?php endif; ?>


                    <?php if (($_SESSION['student_id'] ?? null) !== null): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="view_student.php">My profile</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="my_corrections.php">My corrections</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="request_correction.php">Request a correction</a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <span class="nav-link text-primary fw-semibold">
                            Logged in as <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>
                            (<?= htmlspecialchars($_SESSION['role'], ENT_QUOTES, 'UTF-8') ?>)
                        </span>
                    </li>
                    <li class="nav-item">
                        <form action="logout.php" method="post" class="d-inline">
                            <?php include __DIR__ . '/csrf_field.php'; ?>
                            <button type="submit" class="nav-link btn btn-link">Log out</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Log in</a>
                    </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link" href="index.php#help">Help</a>
                </li>
            </ul>
        </div>
    </nav>
</header>
<main class="container sirms-page py-4 py-lg-5">
