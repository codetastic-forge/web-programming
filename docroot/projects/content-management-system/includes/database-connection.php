<?php
$type = 'mysql';       // Type of database
$server = 'db';        // Server the database is on
$db = 'phpbook-1';     // Name of the database
$port = '3306';        // Port is usually 8889 in MAMP and 3306 in XAMPP
$charset = 'utf8mb4';  // UTF-8 encoding using 4 bytes of data per character

$username = 'testuser';    // Enter YOUR username here
$password = 'L[h838A*n[hE*.(r';    // Enter YOUR password here

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// DO NOT CHANGE ANYTHING BENEATH THIS LINE
$dsn = "$type:host=$server;dbname=$db;port=$port;charset=$charset";

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    throw new PDOException($e->getMessage(), $e->getCode());
}