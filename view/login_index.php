<?php require_once __DIR__ . '/_header_default.php'; ?>
    <br>
<?php
if (isset($error))
    echo '<div class="incorrect">' . $error . '</div>';
?>
    <br>
    <head>
        <title>Login Screen</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #006400;
            }

            .container {
                margin: auto;
                width: 300px;
                padding: 20px;
                background-color: #228b22;
            }

            .container h2 {
                text-align: center;
                color: white;
            }

            .container label {
                display: block;
                margin-bottom: 10px;
                color: white;
            }

            .container input[type="text"],
            .container input[type="password"] {
                width: 100%;
                padding: 5px;
                margin-bottom: 10px;
                border-radius: 20%;
                background-color: #006400;
                color: white;
            }

            ::placeholder {
                color: white;
            }

            .container button {
                width: 100%;
                padding: 10px;
                background-color: #006400;
                color: white;
                border: none;
                cursor: pointer;
            }
        </style>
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
