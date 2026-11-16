<?php
require '../includes/database-connection.php';
require '../includes/functions.php';

$sql = "SELECT forename, surname
        FROM member
        WHERE id = 1;";
$statement = $pdo->query($sql);
$member = $statement->fetch();
?>
<!DOCTYPE html>
<html>
    <body>
        <p>
            <?php echo "Result set:" . nl2br("\n"); ?>
            <?php var_dump($member) . nl2br("\n"); ?>
            <?php echo html_escape($member['forename']); ?>
            <?php echo html_escape($member['surname']); ?>
        </p>
    </body>
</html>