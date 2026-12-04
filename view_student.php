<?php
// view_student.php — one student's profile.
// Week 9: staff may view anyone; a student may view ONLY their own profile.
require_once __DIR__ . '/includes/require_login.php';
require_once __DIR__ . '/includes/db.php';

// ---------- A. Which student? ?number= ... or "My profile" (no number)
$number = '';
if (isset($_GET['number'])) {
    $number = trim($_GET['number']);
}

// ---------- B. Find them
if ($number === '' && isset($_SESSION['student_id']) && $_SESSION['student_id'] !== null) {
    $sql = 'SELECT student_id, student_number, full_name, email, mobile, no_direct_contact, created_at
            FROM students
            WHERE student_id = :id
            LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', (int) $_SESSION['student_id'], PDO::PARAM_INT);
    $stmt->execute();
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
    $sql = 'SELECT student_id, student_number, full_name, email, mobile, no_direct_contact, created_at
            FROM students
            WHERE student_number = :number
            LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':number', $number);
    $stmt->execute();
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
}

// ---------- C. Access control: students may ONLY view their own profile
if (isset($_SESSION['role']) && $_SESSION['role'] === 'Student') {
    if ($student === false || (int) $student['student_id'] !== (int) ($_SESSION['student_id'] ?? 0)) {
        http_response_code(403);
        exit('Sorry, you can only view your own profile.');
    }
}

if ($student === false) {
    http_response_code(404);
} else {
    $number = $student['student_number'];
}

$pageTitle = ($student !== false) ? $student['full_name'] : 'Student Not Found';
include __DIR__ . '/includes/header.php';
?>

<style>
    body {
        background-color: #f3f6ef;
        background-image:
            radial-gradient(circle at 8% 12%, rgba(166, 190, 151, 0.24), transparent 34%),
            radial-gradient(circle at 92% 86%, rgba(231, 183, 145, 0.22), transparent 32%),
            linear-gradient(135deg, #f7f8f2 0%, #edf3ec 52%, #f8f1e9 100%);
        background-attachment: fixed;
        background-repeat: no-repeat;
        background-size: cover;
        font-family: 'Segoe UI', Arial, sans-serif;
        color: #34443b;
    }

    .card {
        border: none !important;
        border-radius: 20px !important;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 12px 35px rgba(57, 78, 60, 0.10) !important;
    }

    .card-header {
        background: linear-gradient(115deg, #355b4b, #477b67, #668b70) !important;
        color: white !important;
        padding: 23px 28px !important;
        border: none !important;
    }

    .card-header h4 { color: white !important; font-weight: 700; }
    .card-header i { color: #f4d6b8; }

    .detail-box {
        background: linear-gradient(135deg, #f6faf5, #f0f5ef);
        border: 1px solid #dce8dc;
        border-radius: 14px;
        padding: 18px 22px;
    }

    .detail-label {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #68796d;
        margin-bottom: 4px;
    }

    .detail-value {
        font-size: 15px;
        font-weight: 600;
        color: #34443b;
    }

    .notice {
        background: #fff8eb;
        border-left: 4px solid #d69b6e;
        color: #8a5a36;
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
    }

    .btn-sirms {
        background: linear-gradient(110deg, #b86f48, #ca875b, #d69b6e) !important;
        color: white !important;
        border: none !important;
        border-radius: 11px !important;
        padding: 11px 22px !important;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .btn-sirms:hover {
        transform: translateY(-2px);
        color: white !important;
        filter: brightness(1.06);
    }

    .btn-sirms-secondary {
        background: #edf4ec;
        color: #355b4b;
        border: 1px solid #cfe0cf;
        border-radius: 11px;
        padding: 11px 22px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        transition: all 0.2s ease;
    }

    .btn-sirms-secondary:hover {
        background: #355b4b;
        color: #ffffff;
    }

    .btn-sirms-link {
        background: rgba(255, 255, 255, 0.16) !important;
        color: white !important;
        border: 1px solid rgba(255, 255, 255, 0.32) !important;
        border-radius: 10px !important;
        padding: 8px 16px !important;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-sirms-link:hover {
        background: rgba(255, 255, 255, 0.28) !important;
        color: white !important;
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-8">

        <?php if ($student === false): ?>

            <div class="card shadow-sm border-0 mb-5">
                <div class="card-body p-5 text-center">
                    <i class="fa-solid fa-user-slash fa-3x mb-3" style="color: #bd8055;"></i>
                    <h2 class="fw-bold mb-2">Student not found</h2>
                    <p class="text-muted mb-4">No verified student record matches that student number.</p>
                    <a href="<?= (($_SESSION['role'] ?? '') === 'Student') ? 'index.php' : 'students.php' ?>" class="btn-sirms">
                        <i class="fa-solid fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>

        <?php else: ?>

            <div class="card shadow-sm border-0 mb-5">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h4 class="mb-0 fs-5">
                        <i class="fa-solid fa-id-card me-2"></i>
                        <?= htmlspecialchars($student['full_name']) ?>
                    </h4>

                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] !== 'Student'): ?>
                        <a href="students.php" class="btn-sirms-link">
                            <i class="fa-solid fa-arrow-left me-1"></i> Back to student list
                        </a>
                    <?php else: ?>
                        <a href="index.php" class="btn-sirms-link">
                            <i class="fa-solid fa-house me-1"></i> Back to Home
                        </a>
                    <?php endif; ?>
                </div>

                <div class="card-body p-4">

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="detail-box h-100">
                                <div class="detail-label">Student Number</div>
                                <div class="detail-value"><?= htmlspecialchars($student['student_number']) ?></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-box h-100">
                                <div class="detail-label">Full Name</div>
                                <div class="detail-value"><?= htmlspecialchars($student['full_name']) ?></div>
                            </div>
                        </div>

                        <?php if ($student['email'] !== null): ?>
                            <div class="col-md-6">
                                <div class="detail-box h-100">
                                    <div class="detail-label">Email Address</div>
                                    <div class="detail-value"><?= htmlspecialchars($student['email']) ?></div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($student['mobile'] !== null): ?>
                            <div class="col-md-6">
                                <div class="detail-box h-100">
                                    <div class="detail-label">Mobile Number</div>
                                    <div class="detail-value"><?= htmlspecialchars($student['mobile']) ?></div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($student['created_at'])): ?>
                            <div class="col-md-6">
                                <div class="detail-box h-100">
                                    <div class="detail-label">Registered On</div>
                                    <div class="detail-value"><?= htmlspecialchars($student['created_at']) ?></div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ((int) $student['no_direct_contact'] === 1): ?>
                        <div class="notice mb-4">
                            <i class="fa-solid fa-circle-info me-2"></i>
                            No direct contact available for this student.
                        </div>
                    <?php endif; ?>

                    <div class="d-flex flex-wrap gap-2">
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'Student'): ?>
                            <a href="request_correction.php" class="btn-sirms">
                                <i class="fa-solid fa-pen-to-square me-1"></i> Request a correction
                            </a>
                            <a href="my_corrections.php" class="btn-sirms-secondary">
                                <i class="fa-solid fa-list-check me-1"></i> My corrections
                            </a>
                        <?php else: ?>
