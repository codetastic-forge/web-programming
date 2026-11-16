<?php

// Exercise One
echo nl2br("With standard for loop\n");
$even_numbers = [2,4,6,8,10,12,14,16,18,20];
for ($i = 0; $i < count($even_numbers); $i++) {
    echo nl2br($even_numbers[$i] . "\n");
}
echo nl2br("\n");

// Exercise Two
echo nl2br("With foreach loop including keys\n");
$ages = [
    "Alex" => 24,
    "Joshua" => 21,
    "Mutu" => 19,
    "Saliba" => 22,
    "Owobi" => 20,
];

foreach ( $ages as $name => $age) {
    echo nl2br($name."'s age is " . $age . "\n");
}

?>