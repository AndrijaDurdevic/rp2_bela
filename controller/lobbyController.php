<?php
require_once __DIR__ . '/../model/igra.class.php';
require_once __DIR__ . '/../model/spil.class.php';
require_once __DIR__ . '/../model/karta.class.php';
require_once __DIR__ . '/../model/partija.class.php';
require_once __DIR__ . '/../model/igra.class.php';

class lobbyController
{
    function index(){
        if(isset($_SESSION['username']))
        {
            $name = $_SESSION['username'];
            // $user = $ls->getUserByUsername($name);
            // $userId = $user->id;
            // $myQuacks = array();
            // $myQuacks = $ls->getAllQuacksByUser($userId);
            require_once __DIR__ . '/../view/lobby.php';
        }
    }
    function createGame(){
        require_once __DIR__ . '/../view/create_game.php';
    }
}