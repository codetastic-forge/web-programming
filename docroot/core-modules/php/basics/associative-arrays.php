<?php

// Simple phone number array
$phone_numbers = [
  "Alex" => "415-235-8573",
  "Jessica" => "415-492-4856",
];

// How to add an array|key value.
$phone_numbers['Michael'] = '415-955-3857';

// with the "array_key_exists()" we can check to see if a specific key exists within an array.
if (array_key_exists("Alex", $phone_numbers)) {
    echo nl2br("Alex's phone number is " . $phone_numbers["Alex"] . "\n");
} else {
    echo "Alex's phone number is not in the phone book!";
}

// Second example with our new array|key value that was previously added.
if (array_key_exists("Michael", $phone_numbers)) {
    echo nl2br("Michael's phone number is " . $phone_numbers["Michael"] . "\n");
} else {
    echo "Michael's phone number is not in the phone book!";
}

// Use "array_keys()" function to extract only the keys of the array.
echo nl2br("\nExtract only the keys of the array\n");
print_r(array_keys($phone_numbers));

// Use "array_values()" function to extract only the values of an array.
echo nl2br("\nExtract only the values of an array\n");
print_r(array_values($phone_numbers));

?>
