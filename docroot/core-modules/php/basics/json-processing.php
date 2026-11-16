<?php

// Encode array as JSON data and print it out.
$array = array('a' => 1, 'b' => 2, 'c' => 3, 'd' => 4);
$json_data = json_encode($array);
print_r($json_data);

// Break a line!
echo nl2br("\n");

// Decode JSON data array and write it out.
$decoded = json_decode($json_data, true);
print_r($decoded);
?>