<?php

require_once __DIR__ . '/app/database/db.class.php';

session_start();
function check($username, $password)
{
    $ls = new belaService();
    $userList = $ls->getAllUsers();

    foreach ($userList as $user) {
        if (($user->username === $username) && password_verify($password, $user->password_hash)) {
            header("Location: view/bela.html");
            return true;
        }
    }
    return false;
}

function registered($username)
{
    $ls = new belaService();
    return true;
}


if(isset($_POST['login']))
{
    if(isset($_POST['username']) && isset($_POST['password']))
    {
        if(check($_POST['username'], $_POST['password']))
        {
            if(registered($_POST['username']))
            {
                $_SESSION['username'] = $_POST['username'];
            }
            else
            {
                $title = 'Welcome';
                $error = "Check the email to finish your registration.";
                require_once __DIR__ . '/view/login.php';
            }
        }
        else
        {
            $title = 'Welcome';
            $error = "Given password does not match the username.";
            require_once __DIR__ . '/view/login.php';        }
    }
}
?>