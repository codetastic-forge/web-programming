<?php
require '../includes/database-connection.php';
require '../includes/functions.php';

$id = 1;
$sql = "SELECT forename, surname
        FROM member
        WHERE id = :id;";
$statement = $pdo->prepare($sql);
$statement->execute(['id' => $id]);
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