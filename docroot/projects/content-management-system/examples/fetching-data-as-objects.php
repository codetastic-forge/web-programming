<?php
require '../includes/database-connection.php';
require '../includes/functions.php';
$sql = "SELECT id, forename, surname
          FROM member;";
$statement = $pdo->query($sql);
$statement->setFetchMode(PDO::FETCH_OBJ);
$members = $statement->fetchAll();
?>
<!DOCTYPE html>
<html>
    <body>
        <?php foreach ($members as $member) :?>
            <p>
                <?php echo html_escape($member->forename); ?>
                <?php echo html_escape($member->surname); ?>
            </p>
        <?php endforeach; ?>
    </body>
</html>