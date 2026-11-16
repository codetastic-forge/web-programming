<?php
$file = 'data.txt';
$current = file_get_contents($file);
$current .= "New Data.\n";
file_put_contents($file, $current);

if (is_writable($file)) {

}
?>