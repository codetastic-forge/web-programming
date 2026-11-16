<?php
require '../includes/database-connection.php';
require '../includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    include 'page-not-found.php';
    die();
}


$sql = "SELECT forename, surname, email
        FROM member
        WHERE id = :id;";

$member = pdo($pdo, $sql, [$id])->fetch();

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