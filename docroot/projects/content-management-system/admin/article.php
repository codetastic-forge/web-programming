<?php
// Part A: Setup
declare(strict_types = 1);
include '../includes/database-connection.php';
include '../includes/functions.php';
include '../includes/validate.php';
$uploads = dirname(__DIR__, 1) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;
$file_types = ['image/jpeg', 'image/png', 'image/gif',];
$file_exts = ['jpg', 'jpeg', 'png', 'gif',];
$max_size = 5343880;

// Initialize variables that the HTML page needs.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_URL);
$temp = $_FILES['image']['tmp_name'] ?? '';
$destination = '';

// Initialize variables that the HTML page needs
$article = [
    'id'            => $id,  'title'         => '',
    'summary'       => '',   'content'       => '',
    'member_id'     => 0,    'category_id'   => 0,
    'image_id'      => null, 'published'     => false,
    'image_file'    => '',   'image_alt'     => '',
];
$errors = [
    'warning' => '', 'title'    => '', 'summary'    => '', 'content'    => '',
    'author'  => '', 'category' => '', 'image_file' => '', 'image_alt'  => '',
];

// If there was an ID, page is editing an article
if ($id) {
    $sql = "SELECT a.id, a.title, a.summary, a.content,
                   a.category_id, a.member_id, a.image_id, a.published,
                   i.file   AS image_file,
                   i.alt    AS image_alt
                FROM article AS a
                LEFT JOIN image AS i ON a.image_id = i.id
              WHERE a.id = :id;";
    $article = pdo($pdo, $sql, [$id])->fetch();
    if (!$article) {
        redirect('articles.php', ['failure' => 'Article not found']);
    }
}
$saved_image = $article['image_file'] ? true : false;

// Get all members and all categories
$sql = "SELECT id, forename, surname FROM member;";
$authors = pdo($pdo, $sql)->fetchAll();
$sql = "SELECT id, name FROM category;";
$categories = pdo($pdo, $sql)->fetchAll();

// Part B: Get and validate form data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // if file bigger than limit in php.ini or .htaccess store error message
    $errors['image_file'] = ($_FILES['images']['error'] === 1) ? 'File too big ' : '';

    // If image was uploaded, get image data and validate it
    if ($temp and $_FILES['image']['error'] === 0) {
        $article['image_alt'] = $_POST['image_alt'];

        // validate image file
        $errors['image_file'] .= in_array(mime_content_type($temp), $file_types)
            ? '' : 'Wrong file type. ';
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $errors['image_file'] .= in_array($ext, $file_exts)
            ? '' : 'Wrong file extension';
        $errors['image_file'] .= ($_FILES['image']['size'] <= $max_size)
            ? '' : 'File too big. ';
        $errors['image_alt'] = (is_text($article['image_alt'], 1, 254))
            ? '' : 'Alt text must be 1-254 characters';

        if ($errors['image_file'] === '' and $errors['image_alt'] === '') {
            $article['image_file'] = create_filename($_FILES['image']['name'], $uploads);
            $destination = $uploads . $article['image_file'];
        }
    }

    // Get article data
    $article['title']       = $_POST['title'];
    $article['summary']     = $_POST['summary'];
    $article['content']     = $_POST['content'];
    $article['member_id']   = $_POST['member_id'];
    $article['category_id'] = $_POST['category_id'];
    $article['published']   = (isset($_POST['published']) 
        and ($_POST['published'] == 1)) ? 1 : 0;

    // Validate article data and create error messages if it is invalid
    $errors['title']    = is_text($article['title'], 1, 80)
        ? '' : 'Title must be 1-80 characters';   
    $errors['summary']  = is_text($article['summmary'], 1, 254)
        ? '' : 'Summary must be 1-254 characters';
    $errors['content']  = is_text($article['content'], 1, 100000)
        ? '' : 'Article must be 1-100,000 characters';
    $errors['member']   = is_member_id($article['member_id'], $authors)
        ? '' : 'Please select an author';
    $errors['category'] = is_category_id($article['category_id'], $categories)
        ? '' : 'Please select a category';
    $invalid = implode($errors);

    // Part C: Check if data is valid, if so update database
    if ($invalid) {
        $errors['warning'] = 'Please correct the errors below';
    } else {
        $arguments = $article;
        try {
            $pdo->beginTransaction();
            if ($destination) {
                $imagick = new \Imagick($temp);
                $imagick->cropThumbnailImage(1200, 700);
                $imagick->writeImage($destination);
                $sql = "INSERT INTO image (file, alt)
                        VALUES (:file, :alt);";
                pdo($pdo, $sql, [$arguments['image_file'], $arguments['image_alt'],]);
                $arguments['image_id'] = $pdo->lastInsertId();
            }
            unset($arguments['image_file'], $arguments['image_alt']);
            if ($id) {
                $sql = "UPDATE article
                           SET title = :title, summary = :summary, content = :content,
                               category_id = :category_id, member_id = :member_id,
                               image_id = :image_id, published = :published
                        WHERE id = :id;";
            } else {
                unset($arguments['id']);
                $sql = "INSERT INTO article (title, summary, content, category_id,
                                    member_id, image_id, published)
                            VALUES (:title, :summary, :content, :category_id, :member_id,
                                    :image_id, :published);";
            }
            pdo($pdo, $sql, $arguments);
            $pdo->commit();
            redirect('articles.php', ['success' => 'Article saved']);
        } catch (PDOException $e) {
            $pdo->rollBack();
            if (file_exists($destination)) {
                unlink($destination);
            }
            if ($e->errorInfo[1] == 1062) {
                $errors['warning'] = 'Article title already used';
            } else {
                throw $e;
            }
        }
    }
    $article['image_file'] = $saved_image ? $article['image_file'] : '';
}
?>
<!-- Part D - Display form -->
 <?php include '../includes/admin-header.php'; ?>
<form action="article.php?id=<?php echo $id ?>" method="post" enctype="multipart/form-data">
    <h2>Edit Articles</h2>
    <?php if ($errors['warning']) : ?>
        <div class="alert alert-danger"><?php echo $errors['warning']; ?></div>
    <?php endif; ?>

    <?php if (!$article['image_file']) : ?>
        <label for="image">Upload image: </label>
        <input type="file" name="image" class="form-control-file" id="image" />
        <span class="errors"><?php echo $errors['image_file']; ?></span>
        <label for="image_alt">Alt text: </label>
        <input type="text" name="image_alt" />
        <span class="errors"><?php echo $errors['image_alt']; ?></span>
    <?php else: ?>
        <label>Image:</label>
        <img src="../uploads/<?php echo html_escape($article['file']); ?>" 
             alt="<?php echo html_escape($article['image_alt']); ?>" />
        <p class="alt"><strong>Alt text:</strong><?php echo html_escape($article['image_alt']); ?></p>
        <a href="alt-text-edit.php?id=<?php echo $article['id']; ?>">Edit alt text</a>
        <a href="image-delete.php?id=<?php echo $id; ?>">Delete image</a><br><br>
    <?php endif; ?>
    <br>
    <label for="title">Title: </label>
    <input type="text" name="title" value="<?php echo html_escape($article['title']); ?>"/>
    <span class="errors"><?php echo $errors['title']; ?></span>
    <br>
    <label for="summary">Summary: </label>
    <textarea name="summary"><?php echo html_escape($article['summary']); ?></textarea>
    <span class="errors"><?php echo $errors['summary']; ?></span>
    <br>
    <label for="content">Content: </label>
    <textarea name="content"><?php echo html_escape($article['content']); ?></textarea>
    <span class="errors"><?php echo $errors['content']; ?></span>
    <br>
    <label for="member_id">Author: </label>
    <select name="member_id">
        <?php foreach($authors as $author) : ?>
            <option value="<?php echo $author['id']; ?>">
                <?php ($article['member_id'] == $author['id']) ? 'selected' : ''; ?>
                <?php echo html_escape($author['forename'] . ' ' . $author['surname']); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <span class="errors"><?php echo $errors['author']; ?></span>
    <label for="category_id">Category: </label>
    <select name="category_id">
        <?php foreach($categories as $category): ?>
            <option value="<?php echo $category['id']; ?>">
                <?php echo ($article['category_id'] == $category['id']) ? 'selected' : ''; ?>
                <?php echo html_escape($category['name']); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <span class="errors"><?php echo $errors['category']; ?></span>
    <input type="checkbox" name="published" value="1"
            <?php echo ($article['published'] == 1) ? 'checked' : ''; ?>> published
    <input type="submit" name="create" value="save" class="btn btn-primary">
</form>
<?php include '../includes/admin-footer.php'; ?>