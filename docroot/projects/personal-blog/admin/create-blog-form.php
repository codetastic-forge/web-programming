<!DOCTYPE html>
<html lang="en-US">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Shadows+Into+Light&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/styles.css">
    <title>Create Blog</title>
  </head>
  <body>
    <header>
        <h1>Create Blog</h1>
    </header>
    <main>
        <form action="../actions/blogs/create-blogs.php" method="POST">
            <p>
                <label for="name">Title:</label>
                <input type="text" id="title" name="title"/>
            </p>
            <p>
                <label for="content">Content:</label>
                <textarea id="content" name="content"></textarea>
            </p>
            <p>
                <button type="submit">Publish</button>
            </p>
        </form>
    </main>
  </body>
</html>