<?php
require_once __DIR__ . '/../model/igra.class.php';
require_once __DIR__ . '/../model/spil.class.php';
require_once __DIR__ . '/../model/karta.class.php';
require_once __DIR__ . '/../model/partija.class.php';
require_once __DIR__ . '/../model/igra.class.php';

class lobbyController
{
    //sta sve mozemo u lobiju:
    //biramo izmedu nove partije i postojece
    //ako piknemo novu partiju, stavlja nas u formu za odabir postavki
    //iz nje prelazimo u game_lobby(stvara se novi redak u tablici games i lobby)
    //ako smo piknuli postojece,

    function index(){
        $name = $_SESSION['username'];
        // $user = $ls->getUserByUsername($name);
        // $userId = $user->id;
        // $myQuacks = array();
        // $myQuacks = $ls->getAllQuacksByUser($userId);
        require_once __DIR__ . '/../view/lobby.php';
    }
    function createGame(){
        $name = $_SESSION['username'];
        require_once __DIR__ . '/../view/create_game.php';
    }

    function joinGame(){
        if (isset($_POST['id'])){
            require_once __DIR__ . '/../view/game_lobby.php';
        }
    }
}