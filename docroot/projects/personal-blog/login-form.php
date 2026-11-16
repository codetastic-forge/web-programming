<!DOCTYPE html>
<html lang="en-US">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
    <link rel="stylesheet" href="assets/styles.css"/>
    <title>My test page</title>
  </head>
  <body>
    <div class="login-form">
        <form action="<?php echo htmlspecialchars("action_page.php");?>" method="POST">
            <p>
                <label for="username">Username:</label>
                <input type="text" id="username" name="user_name" required />
            </p>
            <p>
                <label for="pwd">Password:</label>
                <input type="password" id="password" name="pass_word" required />
            </p>
            <p class="button">
                <button type="submit">Login</button>
            </p>
        </form>
    </div>
  </body>
</html>