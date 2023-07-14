<?php
require_once __DIR__ . '/../model/igra.class.php';
require_once __DIR__ . '/../model/spil.class.php';
require_once __DIR__ . '/../model/karta.class.php';
require_once __DIR__ . '/../model/partija.class.php';
require_once __DIR__ . '/../model/igra.class.php';
require_once __DIR__ . '/../model/lobby.class.php';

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
    function createGameLobby(){
        //$_POST['id'];
        //u postu opcije za kreiranje igre

        //imamo sve informacije za napravit novu igru -> tu se u konstruktoru stvaraju novi retci u tablicama

        //stvori igru

        //spremi njen id u SESSION

        //stvori tip objekta lobby

        //dodaj igraca u lobby

//        $igra = new Igra($_POST['privatnost'], $_POST['dupla'], $_POST['max_bodova'], $_POST['max_pobjeda']);
//        $id = $igra->getId();
//        $lobby = new Lobby($id);
//        $lobby->dodajIgraca();

        require_once __DIR__ . '/../view/game_lobby.php';
    }


    function joinGameLobby(){
        //provjeri je li dostupna igra s tim id-em(postoji lobby i nije puna)
        if(!Lobby::isAvailable($_POST['id'])){
            require_once __DIR__ . '/../view/lobby.php';
            return;
        }
        //stavi id iz posta u session
        $id = $_POST['id'];
        $_SESSION['id'] = $id;
        //stvori objekt tipa lobby sa zadanim id-em
        $lobby = new Lobby($id);
//        $lobby->dodajIgraca();

//        $igra = new Igra($id);
//
//        $igrac0 = $igra->getIgraci()[0];
//        $igrac1 = $igra->getIgraci()[1];
//        $igrac2 = $igra->getIgraci()[2];
//        $igrac3 = $igra->getIgraci()[3];

        //$lobby->igraci;
        require_once __DIR__ . '/../view/game_lobby.php';
    }

    function goToLobby (){

    }
}