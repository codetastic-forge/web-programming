<?php
require '../includes/database-connection.php';
require '../includes/functions.php';

$sql = "SELECT id, forename, surname, joined, picture FROM member;";
$statement = $pdo->query($sql);
$members = $statement->fetchAll();
?>
<!DOCTYPE html>
<head>
    <link href="../css/styles.css" rel="stylesheet" type="text/css">
</head>
<body>
    <?php foreach ($members as $member): ?>
        <div class="member-summary">
            <img src="../uploads/<?php echo html_escape($member['picture'] ?? 'blank.png'); ?>" alt="<?php echo html_escape($member['forename']); ?>" class="profile">
            <h2><?php echo html_escape($member['forename']) . ' ' . html_escape($member['surname']); ?></h2>
            <p>Member since:<br><?php echo format_date($member['joined']); ?></p>
        </div>
    <?php endforeach; ?>
</body>