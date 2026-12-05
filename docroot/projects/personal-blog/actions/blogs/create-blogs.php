<?php 
/**
 * Post Blog
 * 
 * Functionality that creates a blog and uploads it in the 'uploads' directory.
 * File content includes...
 * 
 * blog id
 * title
 * content
 * date of publication
 */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $i = 0;
    $upload_directory = "../../uploads/";
    foreach (new DirectoryIterator($upload_directory) as $blogInfo):
        if ($blogInfo->isDot()) continue;
        $i++;
    endforeach;
    $blog_unique_id = uniqid('blog_');
    $file = $blog_unique_id . ".json";
    $i++;
    $title           = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $content         = filter_var($_POST['content'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $file_contents = array(
        "blog_id"             => $i,
        "title"               => $title,
        "content"             => $content,
        "date_of_publication" => time(),
    );
    $json = json_encode($file_contents, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    file_put_contents($file, $json);
    $current_directory = getcwd();
    $upload_directory = "/var/www/docroot/projects/personal-blog/uploads";
    rename($current_directory . "/" . $file, $upload_directory . "/" . $file);
    header("Location: ../../", true, 301);
    exit;
}
?>