<?php
require '../includes/database-connection.php';
require '../includes/functions.php';

$sql = "SELECT forename, surname
        FROM member;";
$statement = $pdo->query($sql);
?>
<!DOCTYPE html>
<html>
    <body>
      <?php while ($member = $statement->fetch()): ?>
        <p>
            <?php echo html_escape($member['forename']); ?>
            <?php echo html_escape($member['surname']); ?>
        </p>
      <?php endwhile; ?>
    </body>
</html>