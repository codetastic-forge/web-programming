<?php

// How to do a simple database connection with PHP.
$servername = "db";
$username = "user";
$password = "user";
$dbname = "training";

// Create a connection
$connection = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($connection->connect_error) {
    die ("Connection failed: " . $connection->connect_error);
} else {
    echo "Connection Successful!";
}

?>