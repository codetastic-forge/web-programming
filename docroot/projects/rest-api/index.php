<?php

require __DIR__ . '/controllers/blogs.php';
require __DIR__ . '/includes/database-connection.php';

header('Content-Type: application/json');


$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$segments = explode('/', $path);
$route_name = '/' . $segments[3];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// To retrieve all blogs, simply visit the endpoint '/blogs'.
if ($_SERVER['REQUEST_METHOD'] == "GET" && $route_name == '/blogs' && !isset($id)) {
    getAllBlogPosts($pdo);
}

// If the endpoint is 'blogs' that includes an ID. Retrieve the requested blog.
if ($_SERVER['REQUEST_METHOD'] == "GET" && $route_name == '/blogs' && isset($id)) {
    readBlogPosts($pdo, $id);
} 

// 
if ($_SERVER['REQUEST_METHOD'] == "POST" && $route_name == '/blogs') {
    $input = file_get_contents("php://input");
    $arguments = json_decode(
        json: $input,
        associative: true,
        flags: JSON_THROW_ON_ERROR,
    );
    
    createBlogPosts($pdo, $arguments);
}

if ($_SERVER['REQUEST_METHOD'] == "PUT" && $route_name == '/blogs') {
    $input = file_get_contents("php://input");
    $arguments = json_decode(
        json: $input,
        associative: true,
        flags: JSON_THROW_ON_ERROR,
    );
    
    updateBlogPosts($pdo, $arguments);
}

if ($_SERVER['REQUEST_METHOD'] == "DELETE" && $route_name == '/blogs') {
    $input = file_get_contents("php://input");
    $arguments = json_decode(
        json: $input,
        associative: true,
        flags: JSON_THROW_ON_ERROR,
    );

    deleteBlogPosts($pdo, $arguments);
}
?>