<?php require_once __DIR__ . '/_header_default.php'; ?>
    <br>
    <?php 
        if(isset($error))
            echo '<div class="incorrect">' . $error . '</div>';
    ?>
    <br>
    <div>
        <form method="post" action="/~andrdjur/dz2/quack.php">
            <input type="text" name="username" placeholder="Username"><br><br>
            <input type="password" name="password" placeholder="Password"><br><br>
            <input type="submit" value="Log in" name="login">
        </form>
    </div>

<?php require_once __DIR__ . '/_footer.php'; ?>