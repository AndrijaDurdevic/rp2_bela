<?php

require_once __DIR__ . '/app/database/db.class.php';
require_once __DIR__ . '/model/belaService.class.php';
require_once __DIR__ . '/model/igra.class.php';

session_start();
function check($username, $password)
{
    $ls = new belaService();
    $user = $ls->getUserByUsername($username);
    if(!$user) return false;
    if (($user['username'] === $username) && password_verify($password, $user['password_hash'])) {
        return true;
    }
    return false;
}

function registered($username)
{
    $ls = new belaService();
    return $ls->has_registered($username);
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
                require_once __DIR__ . '/view/login_index.php';
            }
        }
        else
        {
            $title = 'Welcome';
            $error = "Given password does not match the username.";
            require_once __DIR__ . '/view/login_index.php';        }
    }
}

//vec je netko logiran
if(isset($_SESSION['username']))
{
    //ako je postavljen rt, dohvati
    if(isset($_GET['rt'])) $route = $_GET['rt'];
    else $route = 'game';

    //rastavi $route po znaku '/'
    $parts = explode( '/', $route);

    //prvi indeks oznacava tip kontrolera
    $controllerName = $parts[0] . 'Controller';
    //drugi indeks oznacava naredbu
    if(isset($parts[1])) $action = $parts[1];
    else $action = 'index';

    //nadi i otvori potreban fajl
    $controllerFileName = 'controller/' . $controllerName . '.php';
    require_once $controllerFileName;

    //stvori pripadni kontroler preko kojeg mozemo pristupati naredbama
    $con = new $controllerName;

    //ako kontroler nema trazenu naredbu
    if(!method_exists($con, $action))
        $action = 'index';

    //izvrsi naredbu
    $con->$action();
}
else
{
    unset($error);
    require_once __DIR__ . '/view/login_index.php';
    //posalji ga da se logira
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
                require_once __DIR__ . '/view/login_index.php';
            }
        }
        else
        {
            $title = 'Welcome';
            $error = "Given password does not match the username.";
            require_once __DIR__ . '/view/login_index.php';        }
    }
}
//$nova_igra = new Igra();