<?php 
require_once __DIR__ ."/config.php";

$dsn = "mysql:host=$dbHost;port=$dbPort;dbname=$dbName;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,
                       PDO::ERRMODE_EXCEPTION);

}catch (PDOException $e) {
    error_log($e->getMessage());
    throw $e;
}

?>