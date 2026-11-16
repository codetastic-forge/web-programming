<?php
// Part A: setup
declare(strict_types = 1);
include '../includes/database-connection.php';
include '../includes/functions.php';
include '../includes/validate.php';

// Initialize variables
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Initialize category array
$category = [
    'id' => $id,
    'name' => '',
    'description' => '',
    'navigation' => false,
];

// Initialize errors array
$errors = [
    'warning' => '',
    'name' => '',
    'description' => '',
];

// If there was an id, page is editing the category, so get current category
if ($id) {
    $sql = "SELECT id, name, description, navigation
                FROM category
              WHERE id = :id;";
    $category = pdo($pdo, $sql, [$id])->fetch();

    // If no category was found, show an error
    if (!$category) {
        redirect('categories.php', ['failure' => 'Category not found']);
    }
}

// Part B: Get and validate form data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // If form submitted, get name, description, and whether or not it will appear in the navigation.
    $category['name'] = $_POST['name'];
    $category['description'] = $_POST['description'];
    $category['navigation'] = (isset($_POST['navigation']) 
        and ($_POST['navigation'] == 1)) ? 1 : 0;

    // Check if all data is valid and create error messages if it is invalid.
    $errors['name'] = (is_text($category['name'], 1, 24))
        ? '' : 'Name should be 1-24 characters.';
    $errors['description'] = (is_text($category['description'], 1, 254))
        ? '' : 'Description should be 1-254 characters.';

    $invalid = implode($errors);

    // Part C: Check if data is valid, if so update database.
    if ($invalid) {
        $errors['warning'] = 'Please correct errors';
    } else {
        $arguments = $category;

        if ($id) {
            $sql = "UPDATE category
                      SET name = :name, description = :description,
                          navigation = :navigation
                     WHERE id = :id;";
        } else {
            unset($arguments['id']);
            $sql = "INSERT INTO category (name, description, navigation)
                         VALUES (:name, :description, :navigation);";
        }

        // When running the SQL, three things can happen
        // Category saved | Name already in use | Exception thrown for other reason
        try {
            pdo($pdo, $sql, $arguments);
            redirect('categories.php', ['success' => 'Category saved']);
        } catch (PDOException $e) {
            if ($e->errorInfo[1] === 1062) {
                $errors['warning'] = 'Category name already in use';
            } else {
                throw $e;
            }
        }
    }
}
?>
<?php include '../includes/admin-header.php'; ?>
    <main class="container admin" id="content">
        <form action="category.php?id=<?php echo $id; ?>" method="POST" class="narrow">

        <?php echo "<h2>Edit Category</h2><br>"; ?>
        <?php if ($errors['warning']) : ?>
            <div class="alert alert-danger"><?php echo $errors['warning']; ?></div>
        <?php endif; ?>

        <div class="form-group">
            <label for="name">Name: </label>
            <input for="name" id="name" value="<?php echo html_escape($category['name']); ?>" class="form-control">
        
            <span class="errors"><?php echo $errors['name']; ?></span>
        </div>

        <div class="form-group">
            <label for="description">Description: </label>
            <textarea for="description" id="description" class="form-control">
                <?php echo html_escape($category['description']); ?>
            </textarea>
            <span class="errors"><?php echo $errors['description']; ?></span>
        </div>

        <div class="form-check">
            <input type="checkbox" name="navigation" id="navigation" 
                   value="1" class="form-check-input" />
                   <?php echo ($category['navigation'] === 1) ? 'checked' : ''; ?>
            <label class="form-check-label" for="navigation">Navigation</label>
        </div>

        <input type="submit" value="save" class="btn btn-primary btn-save" />

        </form>
    </main>
<?php include '../includes/admin-footer.php'; ?>