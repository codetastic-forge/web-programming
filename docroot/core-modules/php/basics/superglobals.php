<?php

// SERVER variables
echo('$_SERVER Variables');
echo $_SERVER['SERVER_NAME'];
echo nl2br("\n");
echo $_SERVER['SERVER_ADDR'];
echo nl2br("\n");
echo $_SERVER['SERVER_SOFTWARE'];
echo nl2br("\n");

// GET variables
echo('$_GET Variables');
echo nl2br("\n");
echo("Say if I pass the 'name' query variable through the URL and set a value to it.");
echo nl2br("\n");
echo("I can get a value like this...");
echo nl2br("\n");
$name = ($_GET["name"] && array_key_exists("name", $_GET)) ? $_GET["name"] : "";

if ($name) {
    echo "Hello " . htmlspecialchars($name) . '!';
} else {
    echo "Try adding a 'name' query in the URL and assign a name to it!";
}
?>