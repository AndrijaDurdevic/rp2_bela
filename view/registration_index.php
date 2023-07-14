<?php if(isset($error))
    echo '<div class="incorrect">' . $error . '</div>';
?>
<br>
<div class="log">
    <form method="post" action="index.php?rt=login/signup">
        <input type="text" name="username" placeholder="Username"><br><br>
        <input type="password" name="password" placeholder="Password"><br><br>
        <input type="text" name="email" placeholder="Email"><br><br>
        <input type="submit" value="Sign Up" name="signup">
    </form>
</div>