<?php // includes/header.php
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
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="css/style.css">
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
                    <a class="nav-link<?= $activePage === 'registration' ? ' active' : '' ?>"
                       <?= $activePage === 'registration' ? 'aria-current="page"' : '' ?>
                       href="registration.php">Student Registration</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= $activePage === 'search' ? ' active' : '' ?>"
                       <?= $activePage === 'search' ? 'aria-current="page"' : '' ?>
                       href="search.php">Search Students</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="managementMenu"
                       role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Management
                    </a>
                    <ul class="dropdown-menu dropdown-menu-lg-end" aria-labelledby="managementMenu">
                        <li><a class="dropdown-item" href="index.php#admissions">Admissions</a></li>
                        <li><a class="dropdown-item" href="index.php#enrollment">Enrollment</a></li>
                        <li><a class="dropdown-item" href="index.php#student-records">Student Records</a></li>
                        <li><a class="dropdown-item" href="index.php#programs-classes">Programs &amp; Classes</a></li>
                        <li><a class="dropdown-item" href="index.php#reports">Reports</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#help">Help</a>
                </li>
            </ul>
        </div>
    </nav>
</header>
<main class="container sirms-page py-4 py-lg-5">

