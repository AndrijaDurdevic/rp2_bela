<!DOCTYPE html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bela</title>
    <link rel="stylesheet" href="../styles/all.css">
    <link rel="stylesheet" href="../styles/_header_user.css"></head>

<body>
<header class="header">
    <h1 class="headline">welcome <?php echo $_SESSION['username']; ?> !</h1>
    <button
            onclick="window.location.href='login.php?rt=login/logout';">Logout</button>
</header>
</body>
</html>
<br>
