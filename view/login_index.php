<?php require_once __DIR__ . '/_header_default.php'; ?>
    <br>
<?php
if (isset($error))
    echo '<div class="incorrect">' . $error . '</div>';
?>
    <br>
    <head>
        <link>
        <link rel="stylesheet" href="styles/all.css">
    </head>
    <body>
    <div class="container">
        <h2>Login</h2>
        <form method="post" action="login.php">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" placeholder="Enter your username">

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter your password">
            <button type="submit" name="login">Log In</button>
        </form>

    </div>
    </body>
    </div>
    <br><br>
    <hr>
    <br><br>
    <div class="create">
        Don't have an account yet? <a href="login.php?rt=login/signup"> Create one here!</a>
    </div>
