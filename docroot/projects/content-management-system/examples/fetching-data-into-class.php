<?php
require '../includes/database-connection.php';
require '../includes/functions.php';
require 'classes/Member.php';
$sql = "SELECT forename, surname
          FROM member
         WHERE id = 1;";
$statement = $pdo->query($sql);
$statement->setFetchMode(PDO::FETCH_CLASS, 'Member');
$member = $statement->fetch();
?>
<!DOCTYPE html>
<html>
    <p><?php echo html_escape($member->getFullName()); ?></p>
</html>