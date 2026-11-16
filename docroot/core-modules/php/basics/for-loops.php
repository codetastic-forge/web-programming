<?php

# For loops

/* Iterating through array with standard for loop */

$odd_numbers = [1,3,5,7,9];
echo "<pre>";
for ($i = 0; $i < count($odd_numbers); $i++) {
    $odd_number = $odd_numbers[$i];
    echo $odd_number . "\n";
}
echo "</pre>";


/* 
* Iterating through array with foreach loop. 
* This accesses the values directly. 
*/

$odd_numbers = [1,3,5,7,9];
echo "<pre>";
foreach ($odd_numbers as $odd_number) {
  echo $odd_number . "\n";
}
echo "</pre>";


/*
* As you can see here we can access these values
* with the foreach loop when they have keys.
* Name being the key and phone number being the value.
*/

$phone_numbers = [
  "Alex" => "415-235-8573",
  "Jessica" => "415-492-4856",
];

echo "<pre>";
foreach ($phone_numbers as $name => $number) {
  echo "$name's number is $number.\n";
}
echo "</pre>";


?>
