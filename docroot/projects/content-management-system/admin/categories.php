<?php
declare(strict_types = 1);
include '../includes/database-connection.php';
include '../includes/functions.php';

$success = $_GET['success'] ?? null;
$failure = $_GET['failure'] ?? null;

$sql = "SELECT id, name, navigation FROM category;";
$categories = pdo($pdo, $sql)->fetchAll();
?>
<?php include '../includes/admin-header.php'; ?>
<main class="container" id="content">
    <section class="header">
        <h1>Categories</h1>
        <?php if ($success) : ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
        <?php if ($failure) : ?><div class="alert alert-danger"><?php echo $failure; ?></div><?php endif; ?>
        <p><a href="category.php" class="btn btn-primary">Add new category</a></p>
    </section>

    <table class="categories">
        <tr><th>Name</th><th class="edit">Edit</th><th class="delete">Delete</th></tr>
        <?php foreach($categories as $category) : ?>
            <tr>
                <td><?php echo html_escape($category['name']); ?></td>
                <td><a href="category.php?id=<?php echo $category['id']; ?>"
                       class="btn btn-primary">Edit</a></td>
                <td><a href="category-delete.php?id=<?php echo $category['id']; ?>"
                       class="btn btn-danger">Delete</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
</main>
<?php include '../includes/admin-footer.php'; ?>