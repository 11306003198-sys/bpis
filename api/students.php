<?php
// api/students.php?q=ma&page=1 — search students, 10 per page, as JSON.
require_once __DIR__ . '/api_start.php';
require_once __DIR__ . '/api_login.php';

// ---------- A. GET only, staff only (Week 9 roles)
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    send_json(405, ['ok' => false, 'error' => 'Use GET for this endpoint.']);
}
if ($_SESSION['role'] !== 'Registration' && $_SESSION['role'] !== 'Admin') {
    send_json(403, ['ok' => false, 'error' => 'Staff only.']);
}

// ---------- B. Read and check the parameters
$q = '';
if (isset($_GET['q'])) {
    $q = trim($_GET['q']);
}
$page = 1;
if (isset($_GET['page'])) {
    if (!ctype_digit($_GET['page']) || (int) $_GET['page'] < 1) {
        send_json(400, ['ok' => false, 'error' => 'page must be 1 or more.']);
    }
    $page = (int) $_GET['page'];
}
$perPage = 10;

// ---------- C. Count the matches (same WHERE as students.php)
$where = ' WHERE 1 = 1';
if ($q !== '') {
    $where = $where . ' AND (student_number = :exact OR full_name LIKE :contains)';
}
$countStmt = $pdo->prepare('SELECT COUNT(*) FROM students' . $where);
if ($q !== '') {
    $countStmt->bindValue(':exact', $q);
    $countStmt->bindValue(':contains', '%' . $q . '%');
}
$countStmt->execute();
$total = (int) $countStmt->fetchColumn();
$totalPages = (int) ceil($total / $perPage);
$offset = ($page - 1) * $perPage;

// ---------- D. Get one page of rows
$sql = 'SELECT student_number, full_name FROM students' . $where
     . ' ORDER BY student_number LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
if ($q !== '') {
    $stmt->bindValue(':exact', $q);
    $stmt->bindValue(':contains', '%' . $q . '%');
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

// ---------- E. Build a LIST: one small object per student
$students = []; // an empty list
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $students[] = [ // [] = add to the end
        'student_number' => $row['student_number'],
        'full_name'      => $row['full_name'],
    ];
}

// ---------- F. Data plus "meta" (facts about the data)
send_json(200, [
    'ok'   => true,
    'data' => $students,
    'meta' => [
        'q'           => $q,
        'page'        => $page,
        'per_page'    => $perPage,
        'total'       => $total,
        'total_pages' => $totalPages,
    ],
]);
