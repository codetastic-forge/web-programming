<?php
$upload_directory = "/var/www/docroot/core-modules/php/basics/file-uploads/uploads/";
$uploaded_file = $upload_directory . basename($_FILES['userfile']['name']);

echo "<pre>";
if (move_uploaded_file($_FILES['userfile']['tmp_name'], $uploaded_file)) {
    echo nl2br("File was valid, and successfully uploaded.\n");
} else {
    echo nl2br("Possible file upload attack!\n");
}

echo nl2br("Here is some debugging info.\n");
print_r($_FILES);
echo "</pre>";
?>