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
    //ako smo piknuli postojece, odmah predi u game_lobby

    function index(){
        $name = $_SESSION['username'];
        // $user = $ls->getUserByUsername($name);
        // $userId = $user->id;
        // $myQuacks = array();
        // $myQuacks = $ls->getAllQuacksByUser($userId);
        require_once __DIR__ . '/../view/lobby.php';
        //kad smo izasli iz ovoga smo ili na gamelobbiju ili u izborniku za stvaranje nove igre
    }
    function createGame(){
        //u izborniku za stvranje nove igre
        $name = $_SESSION['username'];
        require_once __DIR__ . '/../view/create_game.php';
        //kad izademo iz ovoga idemo u game lobby
    }
    function joinGameLobby(){
        //igrac se stavi u lobby u kojem moze birat tim
        //igrac sad ima game id negdje spremljen i stavi ga se u bazu lobija
        //js - klik na neki tim stavlja igraca u bazu za tu igru
        //iz lobbyja se ode ravno u igru
    }
}