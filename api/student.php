<?php
// api/student.php?number=T001 — ONE student as JSON.
require_once __DIR__ . '/api_start.php';
require_once __DIR__ . '/api_login.php';
require_once __DIR__ . '/../includes/db_functions.php';

// ---------- A. Only GET is allowed (this endpoint only reads)
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    send_json(405, ['ok' => false, 'error' => 'Use GET for this endpoint.']);
}

// ---------- B. Read and check the parameter
$number = '';
if (isset($_GET['number'])) {
    $number = trim($_GET['number']);
}
if ($number === '') {
    send_json(400, ['ok' => false, 'error' => 'number is required: ?number=T001']);
}

// ---------- C. Find the student (prepared, as always)
$student = find_student($pdo, $number);
if ($student === false) {
    send_json(404, ['ok' => false, 'error' => 'No student has that number.']);
}

// ---------- D. Ownership: a student may only read their OWN record (Week 9)
if ($_SESSION['role'] === 'Student'
    && (int) $student['student_id'] !== (int) $_SESSION['student_id']) {
    send_json(403, ['ok' => false, 'error' => 'Only your own record.']);
}

// ---------- E. Choose the fields to share — never send the whole row
$data = [
    'student_number'    => $student['student_number'],
    'full_name'         => $student['full_name'],
    'email'             => $student['email'],
    'mobile'            => $student['mobile'],
    'no_direct_contact' => ((int) $student['no_direct_contact'] === 1),
];

send_json(200, ['ok' => true, 'data' => $data]);
