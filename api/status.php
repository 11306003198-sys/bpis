<?php
// api/status.php - the smallest API: "Is SIRMS running?"
// No database and no login: anyone may ask.
header('Content-Type: application/json; charset=utf-8');

// An array with NAMES becomes a JSON object { "name": value }
$answer = [
    'ok'      => true,
    'service' => 'SIRMS',
    'version' => 'Week 10',
    'time'    => date('c'), // e.g. 2026-12-02T10:15:00+06:00
];

echo json_encode($answer, JSON_PRETTY_PRINT);
