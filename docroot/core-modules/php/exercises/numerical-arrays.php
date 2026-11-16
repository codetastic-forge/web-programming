<?php
// Exercise One

$even_numbers = [2, 4, 6, 8, 10];
echo nl2br("Even Numbers\n");
foreach($even_numbers as $number) {
    echo nl2br($number . "\n");
}

// Exercise Two

$male_names = ["James", "Mark", "Henry", "Alexander"];
$female_names = ["Madelyn", "Jessica", "Grace", "Luna"];
$all_names = array_merge($male_names, $female_names);
$count_names = count($all_names);

// Iterate through every name in the $all_names array.
echo nl2br("\nMale and Female Names\n");
for ($i = 0; $i < $count_names; $i++) {
    echo nl2br($i + 1 . ". $all_names[$i]\n"); 
}
?>
