<?php

$user_login = 'admin';
$user_password = 'password123';

if (($_SERVER['PHP_AUTH_USER'] != $user_login || $_SERVER['PHP_AUTH_PW'] != $user_password) || !isset($_SERVER['PHP_AUTH_USER'])) {
    header('HTTP/1.1 401 Unauthorized');
    header('WWW-Authenticate: Basic realm="My Realm"');
    die("Not Authorized");
} else {
    echo "<p>Hello {$_SERVER['PHP_AUTH_USER']}.</p>";
    echo "<p>You entered {$_SERVER['PHP_AUTH_PW']} as your password.</p>";
    $authorized = true;
}

?>