<?php

require_once __DIR__ ."/includes/dbs.php";
$stmt = $pdo->query('SELECT COUNT(*) FROM students');
$count = $stmt->fetchColumn();
echo 'Connected! Students in the table: ' . $count;

?>