<?php 
declare(strict_types = 1);
require 'includes/database-connection.php';
require 'includes/functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    include 'page-not-found.php';
    die();
}
$sql = "SELECT forename, surname, joined, picture FROM member WHERE id = :id;";
$member = pdo($pdo, $sql, [$id])->fetch();
if (!$member) {
    include 'page-not-found.php';
    die();
}
$sql = "SELECT a.id, a.title, a.summary, a.category_id, a.member_id,
               c.name AS category,
               CONCAT(m.forename, ' ', m.surname) AS author,
               i.file AS image_file,
               i.alt AS image_alt
            FROM article AS a
            JOIN category AS c ON a.category_id = c.id
            JOIN member AS m ON a.member_id = m.id
            LEFT JOIN image AS i ON a.image_id = i.id
        WHERE a.member_id = :id AND a.published = 1
        ORDER BY a.id DESC;";
$articles = pdo($pdo, $sql, [$id])->fetchAll();
$sql = "SELECT id, name FROM category WHERE navigation = 1;";
$navigation = pdo($pdo, $sql)->fetchAll();
$section = '';
$title = $member['forename'] . ' ' . $member['surname'];
$description = $title . ' on Creative Folk';
$joined = $member['joined'];
$picture = $member['picture'];
?>
<?php include 'includes/header.php'; ?>
<main class="container" id="content">
    <section class="header">
        <h1><?php echo html_escape($title); ?></h1>
        <p class="member"><b>Member since:</b><?php echo format_date($joined); ?></p>
        <img src="uploads/<?php echo html_escape($picture); ?>"
             alt="<?php echo html_escape($title); ?>">
    </section>
    <section class="grid">
        <?php foreach ($articles as $article) : ?>
            <article class="summary">
                <a href="article.php?id=<?php echo $article['id']; ?>">
                    <img src="uploads/<?php echo html_escape($article['image_file'] ?? 'blank.png'); ?>"
                         alt="<?php echo html_escape($article['image_alt']); ?>">
                    <h2><?php echo html_escape($article['title']); ?></h2>
                    <p><?php echo html_escape($article['summary']); ?></p>
                </a>
                <p class="credit">
                    Posted in <a href="category.php?id=<?php echo $article['category_id']; ?>">
                    <?php echo html_escape($article['category']); ?></a>
                    by <a href="member.php?id=<?php echo $article['member_id']; ?>">
                    <?php echo html_escape($article['author']); ?></a>
                </p>
            </article>
        <?php endforeach; ?>
    </section>
</main>