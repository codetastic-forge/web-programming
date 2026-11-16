<?php
declare(strict_types = 1);
require 'includes/database-connection.php';
require 'includes/functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    include 'page-not-found.php';
    die();
}
$sql = "SELECT a.title, a.summary, a.content, a.created, a.category_id, a.member_id,
               c.name AS category,
               CONCAT(m.forename, ' ', m.surname) AS author,
               i.file AS image_file,
               i.alt AS image_alt
            FROM article AS a
            JOIN category AS c on a.category_id = c.id
            JOIN member AS m ON a.member_id = m.id
            LEFT JOIN image AS i ON a.image_id = i.id
        WHERE a.id = :id AND a.published = 1;";
$article = pdo($pdo, $sql, [$id])->fetch();
if (!$article) {
    include 'page-not-found.php';
    die();
}
$sql = "SELECT id, name FROM category WHERE navigation = 1;";
$navigation = pdo($pdo, $sql)->fetchAll();
$section = $article['category_id'];
$title = $article['title'];
$description = $article['summary'];
?>
<?php include 'includes/header.php'; ?>
    <main class="article container">
        <section class="image">
            <img src="uploads/<?php echo html_escape($article['image_file'] ?? 'blank.jpg'); ?>"
                 alt="<?php echo html_escape($article['image_alt']); ?>">
        </section>
        <section class="text">
            <h1><?php echo html_escape($article['title']); ?></h1>
            <div class="date"><?php echo format_date($article['created']); ?></div>
            <div class="content"><?php echo html_escape($article['content']); ?></div>
            <p class="credit">
                Posted in <a href="category.php?id=<?php echo $article['category_id']; ?>">
                    <?php echo html_escape($article['category']); ?></a>
                by <a href="member.php?id=<?php echo $article['member_id']; ?>">
                    <?php echo html_escape($article['author']); ?>
                </a>
            </p>
        </section>
    </main>
<?php include 'includes/footer.php'; ?>