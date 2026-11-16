<?php
require '../includes/database-connection.php';
require '../includes/functions.php';

$sql = "SELECT forename, surname, email
        FROM member;";

$members = pdo($pdo, $sql)->fetchAll();

if (empty($members)) :
    include 'page-not-found.php';
else:
?>
<!DOCTYPE html>
<html>
    <body>
        <?php foreach($members as $member): ?>
        <p>
            <?php echo html_escape($member['forename']); ?>
            <?php echo html_escape($member['surname']); ?>
            <?php echo html_escape($member['email']); ?>
        </p>
        <?php endforeach; ?>
    </body>
</html>
<?php 
endif;
?>