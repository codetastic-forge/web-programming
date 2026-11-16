<?php
// How to validate email addresses
$email_a = "johndoe123@gmail.com";
$email_b = "bogus";

if (filter_var($email_a, FILTER_VALIDATE_EMAIL)) {
    echo nl2br("Email address '$email_a' is considered valid.\n");
} 

if (filter_var($email_b, FILTER_VALIDATE_EMAIL)) {
    echo nl2br("Email address '$email_b' is considered valid.\n");
} else {
    echo nl2br("Email address '$email_b' is considered invalid.\n");
}

//

?>