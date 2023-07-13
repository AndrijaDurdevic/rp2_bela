<?php
require_once __DIR__ . '/../model/igra.class.php';
require_once __DIR__ . '/../model/spil.class.php';
require_once __DIR__ . '/../model/karta.class.php';
require_once __DIR__ . '/../model/partija.class.php';
require_once __DIR__ . '/../model/igra.class.php';

class lobbyController
{
    function createGame(){
        if(isset($_SESSION['username']))
        {
            $name = $_SESSION['username'];
            new Igra();
            require_once __DIR__ . '/../view/create_game.php';
        }
    }
    function createGame(){
        require_once __DIR__ . '/../view/create_game.php';
    }
}