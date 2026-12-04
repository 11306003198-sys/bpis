<?php
// includes/db_functions.php

function find_student(PDO $pdo, string $number): array|false {
    $sql = 'SELECT student_id, student_number, full_name, email, mobile, no_direct_contact
            FROM students
            WHERE student_number = :number';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':number', $number);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function find_student_by_id(PDO $pdo, int|string $id): array|false {
    $sql = 'SELECT student_id, student_number, full_name, email, mobile, no_direct_contact
            FROM students
            WHERE student_id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

