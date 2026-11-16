<?php

/** Basic Database Connection */
try {

    // Define username, password.
    $user = "user";
    $password = "user";

    // set a new instance of PDO and enter the host and db name.
    $pdo = new PDO('mysql:host=db;dbname=training', $user, $password, array(PDO::ATTR_PERSISTENT => true));
    echo nl2br("Connection Successful!\n");
} catch(PDOException $e) {
    echo "Unable to connect: " . $e->getMessage();
}


/** Transactions and auto-commit */
try {

    // Set an exception error handler attribute.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Transactions and Auto Commit.
    $pdo->beginTransaction();
    $pdo->exec("DELETE FROM students WHERE name = 'Jessica'");
    $pdo->commit();

} catch(PDOException $e) {
    $pdo->rollBack();
    echo "Failed: " . $e->getMessage();
}