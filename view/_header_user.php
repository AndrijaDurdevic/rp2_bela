<!DOCTYPE html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bela</title>
    <link rel="stylesheet" href="bela.css">
</head>
<body>
<header>
    <div class="header-content">
        <h1>
            welcome <?php echo $_SESSION['username']; ?>
        </h1>
        <div class="top">
            <u1>
                <p id='logout'><a href="login.php?rt=login/logout">logout</a></p>
            </u1>
        </div>
    </div>
</header>
<body>

<br>