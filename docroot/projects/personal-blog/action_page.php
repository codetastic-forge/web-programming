<?php

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $valid_passwords = array ("User1" => "password@123");
    $valid_users = array_keys($valid_passwords);

    $user = $_POST['user_name'];
    $pass = $_POST['pass_word'];

    $validated = (in_array($user, $valid_users)) && ($pass == $valid_passwords[$user]);

    if (!$validated) {
        die ("Access Denied, please try again!");
    } elseif($validated) {
        echo("Welcome " . $user);
    }
}
?>