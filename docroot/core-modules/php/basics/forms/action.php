<?php
// Print out information submitted from 'form.html'
echo nl2br("Hello " . htmlspecialchars($_POST['name']) . "!\n");
echo "You are " . (int) $_POST['age'] . " years old.";
?>