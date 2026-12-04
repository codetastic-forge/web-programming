<!DOCTYPE html>
<html lang="en-US">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
    <title>Personal Blog</title>
    <link rel="stylesheet" href="assets/styles.css">
  </head>
  <body>
    <section>
        <header>
            <h1>Personal Blog</h1>
            <nav>
                <ul>
                    <li><a href="./login-form.php">Login</a></li>
                </ul>
            </nav>
        </header>
        <?php
        /**
         * Iterate through the 'blogs/uploads' directory and pull each
         * and every blog and add them to the blogs feed below.
         */
        $upload_directory = "./uploads/";
        foreach (new DirectoryIterator($upload_directory) as $blogInfo):
            if ($blogInfo->isDot()) continue;
            $current_file = $blogInfo->current();
            $json_contents = file_get_contents($upload_directory . $current_file);
            $blog = json_decode($json_contents, true);
        ?>
        <div class="blog-item">
            <h2><a href="#"><?php echo $blog['title']; ?></a></h2>
            <time datetime="<?php echo date("Y-m-d" ,$blog['date_of_publication']); ?>">
                <?php echo date("F j, Y", $blog['date_of_publication']); ?>
            </time>
        </div>
        <?php
        endforeach;
        ?>
    </section>
  </body>
</html>