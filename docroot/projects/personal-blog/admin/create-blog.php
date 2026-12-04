<?php 
/**
 * Create a form with the following:
 * 
 * Title
 * date of publication (hidden)
 * content
 * 
 * Create backend logic for the following:
 * 
 * When submitted, create a JSON file that includes title, content, date of publication
 * write logic to upload JSON file to 'uploads' directory
 * write logic to iterate through the uploads directory
 * write logic to pull the title and date of publication on the dashboard
 */

    $file = "blog_id.json";
    $file_contents = array(
        "title"               => "My Article",
        "content"             => "Article Content",
        "date_of_publication" => time(),
    );
    $json = json_encode($file_contents, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    file_put_contents($file, $json);
    $current_directory = getcwd();
    $upload_directory = "/var/www/docroot/projects/personal-blog/uploads";
    rename($current_directory . "/" . $file, $upload_directory . "/" . $file);
?>