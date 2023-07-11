<!DOCTYPE html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quack</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="header-content">
            <h1>
                Quack!
            </h1>
        </div>
    </header>
    <body>
        <!-- <nav>
            <a href="sokoban.php" clas="hover">< Povratak na izbornik</a>
        </nav> -->
        <div class="top">
            <u1>
                <p> <?php echo $_SESSION['username'];?> </p>
                <p id='logout'> <a href="quack.php?rt=quack/logout">logout</a> </p>
            </u1>
        </div>
    <div class="navbar">
        <a href="/~andrdjur/dz2/quack.php?rt=quack/index"> My quacks </a>;
        <a href="/~andrdjur/dz2/quack.php?rt=quack/following"> Feed </a>;
        <a href="/~andrdjur/dz2/quack.php?rt=quack/followers"> Followers </a>;
        <a href="/~andrdjur/dz2/quack.php?rt=quack/search"> Search </a>;
        <a href="/~andrdjur/dz2/quack.php?rt=quack/mentions"> Mentions </a>;
    </div>
    <br>