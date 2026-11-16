<?php
require '../includes/database-connection.php';
require '../includes/functions.php';

$sql = "SELECT forename, surname
        FROM member
        WHERE id = 1;";
$statement = $pdo->query($sql);
$member = $statement->fetch();
if (!$member) :
    include 'page-not-found.php';
else:
?>
<!DOCTYPE html>
<html>
    <body>
        <p>
            <?php echo html_escape($member['forename']); ?>
            <?php echo html_escape($member['surname']); ?>
        </p>
    </body>
</html>
<?php 
endif;
?>