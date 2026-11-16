<?php

require realpath(__DIR__ . '/../includes/functions.php');
require realpath(__DIR__ . '/../includes/database-connection.php');
require realpath(__DIR__ . '/../includes/validate.php');

/**
 * Steps to build createBlogPosts function
 * 
 * 1. Convert content from JSON to PHP.
 * 2. Pull content from JSON Array.
 * 3. Validate the data given.
 * 4. If the data is valid and there are NO errors, go ahead and create the blog.
 * 5. Exit the program.
 */
function createBlogPosts(PDO $pdo, array $values) {

    // Pull content from the submitted JSON array.
    $title         = filter_var($values['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $content       = filter_var($values['content'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $category_name = filter_var($values['category'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $blog_tags     = filter_var_array($values['tags'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    $errors = array(
        'warning' => ""
    );
    
    // Pull the category id based on the category name if given.
    $category = 0;
    if (!empty($category_name)) {
        $assigned_category = "SELECT categories.category_id FROM categories
                              WHERE category_name LIKE '%{$category_name}%';";
        $category = pdo($pdo, $assigned_category)->fetch(PDO::FETCH_OBJ)->category_id;
    }
    
    $tags_to_verify = array();
    if (!empty($blog_tags)) {
        foreach ($blog_tags as $tag) {
            $assigned_tags = "SELECT tags.tag_id FROM tags
                              WHERE tag_name LIKE '%{$tag}%';";
            $tag_id = pdo($pdo, $assigned_tags)->fetch(PDO::FETCH_OBJ)->tag_id;
            if ($tag_id) {
                $tags_to_verify[$tag] = $tag_id;
            }            
        }
    }
    

    // Get all the categories.
    $sql        = "SELECT category_id, category_name FROM categories;";
    $categories = pdo($pdo, $sql)->fetchAll();
    
    // Get all the tags.
    $sql        = "SELECT tag_name, tag_id FROM tags;";
    $all_tags   = pdo($pdo, $sql)->fetchAll(PDO::FETCH_KEY_PAIR);
    

    // Perform validation checks on the given arguments.
    $errors["title"]        = is_text($title, 1, 100)
        ? '' : 'Title must be 1-100 characters';
    $errors["content"]      = is_text($content, 1, 100000)
        ? '' : 'Article must be 1-100,000 characters';
    $errors["category_id"]  = is_category_id($category, $categories)
        ? '' : 'Please select a category';
    $errors["tags_id"]      = is_tag_id($tags_to_verify, $all_tags)
        ? '' : 'This tag either has been misspelled or does not exist'; 
    $invalid = implode($errors);


    // If there are errors, print them out. Else, prepare the arguments to create the blog.
    if ($invalid) {
        $errors["warning"] = 'Please correct the errors below';
        $errors = array_filter($errors);
        echo json_encode($errors);
    } else {

        try {
            $pdo->beginTransaction();

            // Take the content pulled from the JSON array and include it in the query.
            if (!empty($title) && !empty($content) && $category != 0 && empty($tags_to_verify)) {
                $add_new_blog = "INSERT INTO posts (title, content, category_id) 
                                 VALUES (:title, :content, :category_id);";

                pdo($pdo, $add_new_blog, [$title, $content, $category]);
                
            } elseif (isset($title) && isset($content) && $category != 0 && !empty($tags_to_verify)) {
                $add_new_blog = "INSERT INTO posts (title, content, category_id) 
                                 VALUES (:title, :content, :category_id);";

                pdo($pdo, $add_new_blog, [$title, $content, $category]);
                $post_id = $pdo->lastInsertId();

                // For each and every tag, assign them to the current blog.
                foreach($tags_to_verify as $tag_id) {
                    $tag_id = $tag_id;

                    $add_post_tags = "INSERT INTO post_tags (post_id, tag_id)
                                      VALUES (:post_id, :tag_id);";
                    pdo($pdo, $add_post_tags, [$post_id, $tag_id]);
                }
            }
            $pdo->commit();
            echo json_encode(array(
                'success' => 'Blog created',
            ));
        } catch(PDOException $e) {
            $pdo->rollBack();
            if ($e->errorInfo[1] == 1062) {
                $errors['warning'] = 'Article title already used';
                $errors = array_filter($errors);
                echo json_encode($errors);
            } else {
                echo json_encode(array(
                    'error' => array(
                        'message' => $e->getMessage(),
                        'code' => $e->getCode(),
                    ),
                ));
            }
        }
    }
    exit;
}
    
function readBlogPosts(PDO $pdo, int $id) {
    // Build the query to pull all the blogs and it's details
    $query = "SELECT p.post_id, 
                     p.title, 
                     p.content, 
                     c.category_name,  
                     CASE
                        WHEN COUNT(t.tag_id) = 0 THEN JSON_ARRAY()
                        ELSE JSON_ARRAYAGG(t.tag_name)
                     END AS tags, 
                     p.created_at, 
                     p.updated_at
                       FROM posts          AS p
                       JOIN categories     AS c  ON c.category_id = p.category_id
                       LEFT JOIN post_tags AS pt ON p.post_id = pt.post_id
                       LEFT JOIN tags      AS t ON pt.tag_id = t.tag_id
                       WHERE p.post_id = :id
                       GROUP BY
                        p.post_id,
                        p.title,    
                        p.content,
                        c.category_name,
                        p.created_at, 
                        p.updated_at;";
    $blog = pdo($pdo, $query, [$id])->fetch();
    $json = json_encode($blog);
    echo $json;
    exit;
}

/**
 * Steps to build updateBlogPosts function
 * 
 * Step 1: Locate the existing blog with a given ID.
 * Step 2: Pull the current blog if it exists and validate it.
 * Step 3: Pull the values the user has given to update the current blog.
 * Step 4: Validate ALL new values.
 * Step 5: If everything looks good, go ahead and set the new values.
 * Step 6: Notify the user whether or not the update has been successful.
 */
function updateBlogPosts(PDO $pdo, array $values) {

    // Pull the blog ID and run a check to see if it exists.
    $id = filter_var($values['post_id'], FILTER_VALIDATE_INT);
    if (!$id) {
        echo json_encode(array(
            'Blog' => 'Blog not found',
        ));
        exit;
    }
    

    // If there is a blog ID, go ahead and find the blog associated with the given ID.
    $blog_found = false;
    $sql = "SELECT p.post_id, p.title, p.content, c.category_name,  
                CASE
                  WHEN COUNT(t.tag_id) = 0 THEN JSON_ARRAY()
                    ELSE JSON_ARRAYAGG(t.tag_name)
                  END AS tags, p.created_at, p.updated_at
                  FROM posts              AS p
                    JOIN categories       AS c  ON c.category_id = p.category_id
                      LEFT JOIN post_tags AS pt ON p.post_id = pt.post_id
                      LEFT JOIN tags      AS t ON pt.tag_id = t.tag_id
                      WHERE p.post_id = :id;";
    
    $blog_found = pdo($pdo, $sql, [$id])->fetch();
    if (!$blog_found) {
        echo json_encode(array(
            'Blog' => "Blog not found",
        ));
        exit;
    }

    // Pull content from the submitted JSON array.
    $title         = filter_var($values['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $content       = filter_var($values['content'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $category_name = filter_var($values['category'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $blog_tags     = filter_var_array($values['tags'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    $errors = array(
        'warning' => ""
    );
    
    // Pull the category id based on the category name if given.
    $category = 0;
    if (!empty($category_name)) {
        $assigned_category = "SELECT categories.category_id FROM categories
                              WHERE category_name LIKE '%{$category_name}%';";
        $category = pdo($pdo, $assigned_category)->fetch(PDO::FETCH_OBJ)->category_id;
    }
    
    // Pull the new tags and the new tag IDs.
    $tags_to_verify = array();
    if (!empty($blog_tags)) {
        foreach ($blog_tags as $tag) {
            $assigned_tags = "SELECT tags.tag_id FROM tags
                              WHERE tag_name LIKE '%{$tag}%';";
            $tag_id = pdo($pdo, $assigned_tags)->fetch(PDO::FETCH_OBJ)->tag_id;
            if ($tag_id) {
                $tags_to_verify[$tag] = $tag_id;
            }            
        }
    }
    

    // Get all the categories.
    $sql        = "SELECT category_id, category_name FROM categories;";
    $categories = pdo($pdo, $sql)->fetchAll();
    
    // Get all the tags.
    $sql        = "SELECT tag_name, tag_id FROM tags;";
    $all_tags   = pdo($pdo, $sql)->fetchAll(PDO::FETCH_KEY_PAIR);
    

    // Perform validation checks on the given arguments.
    $errors["title"]        = is_text($title, 1, 100)
        ? '' : 'Title must be 1-100 characters';
    $errors["content"]      = is_text($content, 1, 100000)
        ? '' : 'Article must be 1-100,000 characters';
    $errors["category_id"]  = is_category_id($category, $categories)
        ? '' : 'Please select a category';
    $errors["tags_id"]      = is_tag_id($tags_to_verify, $all_tags)
        ? '' : 'This tag either has been misspelled or does not exist'; 
    $invalid = implode($errors);

    // If there are errors, print them out. Else, prepare the arguments to create the blog.
    if ($invalid) {
        $errors["warning"] = 'Please correct the errors below';
        $errors = array_filter($errors);
        echo json_encode($errors);
    } else {

        try {
            $pdo->beginTransaction();

            // Take the content pulled from the JSON array and include it in the query.
            if (!empty($title) && !empty($content) && $category != 0 && empty($tags_to_verify)) {
                $update_blog = "UPDATE posts
                                  SET title = :title, content = :content, category_id = :category_id
                                WHERE post_id = :id;";

                pdo($pdo, $update_blog, ['id' => $id, 'title' => $title, 'content' => $content, 'category_id' => $category]);
                
            } elseif (isset($title) && isset($content) && $category != 0 && !empty($tags_to_verify)) {
                $update_blog = "UPDATE posts
                                  SET title = :title, content = :content, category_id = :category_id
                                WHERE post_id = :id;";

                pdo($pdo, $update_blog, [$title, $content, $category]);

                // For each and every tag, assign them to the current blog.
                foreach($tags_to_verify as $tag_id) {
                    $tag_id = $tag_id;

                    $add_post_tags = "UPDATE post_tags
                                          SET tag_id = :tag_id      
                                        WHERE post_id = :id;";
                    pdo($pdo, $add_post_tags, [$tag_id]);
                }
            }
            $pdo->commit();
            echo json_encode(array(
                'success' => 'Blog Updated',
            ));
        } catch(PDOException $e) {
            $pdo->rollBack();
            if ($e->errorInfo[1] == 1062) {
                $errors['warning'] = 'Article title already used';
                $errors = array_filter($errors);
                echo json_encode($errors);
            } else {
                echo json_encode(array(
                    'error' => array(
                        'message' => $e->getMessage(),
                        'code' => $e->getCode(),
                    ),
                ));
            }
        }
    }
    exit;
}

function deleteBlogPosts(PDO $pdo, array $value) {
    $id = filter_var($value['post_id'], FILTER_VALIDATE_INT);
    if (!$id) {
        echo json_encode(array(
            'Blog' => 'Blog not found',
        ));
        exit;
    }

    $blog = false;
    $sql = "SELECT p.post_id, p.title, p.content, c.category_name,  
                CASE
                  WHEN COUNT(t.tag_id) = 0 THEN JSON_ARRAY()
                    ELSE JSON_ARRAYAGG(t.tag_name)
                  END AS tags, p.created_at, p.updated_at
                  FROM posts              AS p
                    JOIN categories       AS c  ON c.category_id = p.category_id
                      LEFT JOIN post_tags AS pt ON p.post_id = pt.post_id
                      LEFT JOIN tags      AS t ON pt.tag_id = t.tag_id
                      WHERE p.post_id = :id;";
    
    $blog = pdo($pdo, $sql, [$id])->fetch();
    if (!$blog) {
        echo json_encode(array(
            'Blog' => "Blog not found",
        ));
        exit;
    }
    try {
        $pdo->beginTransaction();
        $sql = "DELETE FROM post_tags WHERE post_id = :id;";
        pdo($pdo, $sql, [$id]);
        $sql = "DELETE FROM posts WHERE post_id = :id;";
        pdo($pdo, $sql, [$id]);
        $pdo->commit();
        echo json_encode(array(
            'Success' => "The blog has been deleted",
        ));
    } catch(PDOException $e) {
        $pdo->rollBack();
        echo json_encode(
            array(
                'error' => array(
                    'message' => $e->getMessage(),
                    'code' => $e->getCode(),
                ),
            )
        );
    }
    exit;
}

function getAllBlogPosts(PDO $pdo) {
    // Build the query to pull all the blogs and it's details
    $query = "SELECT p.post_id, 
                     p.title, 
                     p.content, 
                     c.category_name, 
                     CASE
                        WHEN COUNT(t.tag_id) = 0 THEN JSON_ARRAY()
                        ELSE JSON_ARRAYAGG(t.tag_name)
                     END AS tags, 
                     p.created_at, 
                     p.updated_at
                FROM posts          AS p
                JOIN categories     AS c  ON c.category_id = p.category_id
                LEFT JOIN post_tags AS pt ON p.post_id = pt.post_id
                LEFT JOIN tags      AS t ON pt.tag_id = t.tag_id
               GROUP BY
                p.post_id,
                p.title,    
                p.content,
                p.category_id
               ORDER BY p.created_at DESC;";
    
    // Run the query, encode it in JSON and return the output to the browser
    $all_blogs = pdo($pdo, $query)->fetchAll();
    $output = json_encode($all_blogs);
    echo $output;
    exit;
}
?>