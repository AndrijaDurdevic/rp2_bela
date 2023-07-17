<?php
require_once __DIR__ . '/../model/igra.class.php';
require_once __DIR__ . '/../model/spil.class.php';
require_once __DIR__ . '/../model/karta.class.php';
require_once __DIR__ . '/../model/partija.class.php';
require_once __DIR__ . '/../model/igra.class.php';
require_once __DIR__ . '/../model/lobby.class.php';
require_once __DIR__ . '/../model/message.class.php';

class lobbyController
{
    function index(){
        if(!isset($_SESSION['username'])) $name = $_SESSION['username'];
        if($this->isInGame()) return;
        require_once __DIR__ . '/../view/lobby.php';
    }
    function natrag(){
        if(isset($_SESSION['id'])){
            Igra::izadi($_SESSION['id'], $_SESSION['username']);
            unset($_SESSION['id']);
        }
        require_once __DIR__ . '/../view/lobby.php';
    }
    function createGame(){
        if($this->isInGame()) return;

        //u izborniku za stvranje nove igre
        $name = $_SESSION['username'];
        require_once __DIR__ . '/../view/create_game.php';
        //kad izademo iz ovoga idemo u game lobby
    }
    function isInGame(){
        if(isset($_SESSION['id'])){
            if(Lobby::isInLobby($_SESSION['username'], $_SESSION['id'])){
                require_once __DIR__ . '/../view/game_lobby.php';
                return true;
            }
        }
        return false;
    }
    function createGameLobby(){
        if($this->isInGame()) return;

        $igra = new Igra($_POST['privatnost'], $_POST['dupla'], $_POST['max_bodova'], $_POST['max_pobjeda']);
        $_SESSION['id'] = $igra->getId();
        $lobby = new Lobby($_SESSION['id']);
        $lobby->dodajIgraca();

        require_once __DIR__ . '/../view/game_lobby.php';
    }

    function joinGameLobbyViaId($id){

    }
    function joinGameLobby(){
        if($this->isInGame()) return;

        //provjeri je li dostupna igra s tim id-em(postoji lobby i nije puna)
        if(isset($_POST['id'])){
            if(!Lobby::isAvailable($_POST['id'])){
                require_once __DIR__ . '/../view/lobby.php';
                return;
                //stavi id iz posta u session
            }
            $_SESSION['id'] = $_POST['id'];
        }
        else
            if(!Lobby::isAvailable($_SESSION['id'])){
                require_once __DIR__ . '/../view/lobby.php';
                return;
            }
        //stvori objekt tipa lobby sa zadanim id-em
        $lobby = new Lobby($_SESSION['id']);
        $lobby->dodajIgraca();

        //php ne da overridat pa ne znam bolje
        //da al ovo nam ne treba tu? sve ce ic preko ajaxa i js
        //$igra = new Igra(-1, -1, -1, -1, $_SESSION['id']);

        //$lobby->igraci;
        require_once __DIR__ . '/../view/game_lobby.php';
    }

    //long pooling funkcija koja ceka promjenu u bazi podataka za igrace u lobbiju
    //prima id, array s imenima koji se usporeduju s imena_igraca u tablici igra(tamo se drze informacije koje odgovaraju rasporedu u timove)
    //poziva static funkciju dohvati_raspored_igraca($id) iz lobby.class
    function awaitChange(){
        $stari_raspored = Lobby::dohvati_raspored_igraca($_SESSION['id']);
        $promjena = false;
        while(true) {
            $novi_raspored = Lobby::dohvati_raspored_igraca($_SESSION['id']);
            for($i = 0; $i < 4; $i++){
                if($stari_raspored != $novi_raspored){
                    $promjena = true;
                    break;
                }
            }
            if($promjena){
                $message = sprintf("novi raspored_igraca: igrac[0] = %s, igrac[1] = %s, igrac[2] = %s, igrac[3] = %s,", $novi_raspored[0], $novi_raspored[1], $novi_raspored[2], $novi_raspored[3]);
                echo json_encode(new Message($novi_raspored, $message));
                return;
            }
            usleep(100000);
        }
    }

    public function getPlayerTeams(){
        $raspored = Lobby::dohvati_raspored_igraca($_SESSION['id']);
        $message = sprintf("raspored_igraca: igrac[0] = %s, igrac[1] = %s, igrac[2] = %s, igrac[3] = %s", $raspored[0], $raspored[1], $raspored[2], $raspored[3]);
        echo json_encode(new Message($raspored, $message));
    }

    public function setTeam(){
        $username = $_SESSION['username'];
        $tim = $_POST['tim'];
        $raspored = Lobby::dohvati_raspored_igraca($_SESSION['id']);
        $igra = new Igra(-1, -1, -1, -1, $_SESSION['id']);
        //ako je igrac u drugom timu nemoj napraviti nista
        if($tim == 0){
            for($i = 1; $i < 4; $i += 2){
                if($raspored[$i] == $username){
                    $message = sprintf("raspored_igraca: igrac[0] = %s, igrac[1] = %s, igrac[2] = %s, igrac[3] = %s", $raspored[0], $raspored[1], $raspored[2], $raspored[3]);
                    echo json_encode(new Message($raspored, $message));
                    return;
                }
            }
            for($i = 0; $i < 4; $i += 2){
                if($raspored[$i] == $username){
                    $igra->makni_igraca($username);
                    $raspored = Lobby::dohvati_raspored_igraca($_SESSION['id']);
                    $message = sprintf("raspored_igraca: igrac[0] = %s, igrac[1] = %s, igrac[2] = %s, igrac[3] = %s", $raspored[0], $raspored[1], $raspored[2], $raspored[3]);
                    echo json_encode(new Message($raspored, $message));
                    return;
                }
            }
        }
        else{
            for($i = 0; $i < 4; $i += 2){
                if($raspored[$i] == $username){
                    $message = sprintf("raspored_igraca: igrac[0] = %s, igrac[1] = %s, igrac[2] = %s, igrac[3] = %s", $raspored[0], $raspored[1], $raspored[2], $raspored[3]);
                    echo json_encode(new Message($raspored, $message));
                    return;
                }
            }
            for($i = 1; $i < 4; $i += 2){
                if($raspored[$i] == $username){
                    $igra->makni_igraca($username);
                    $raspored = Lobby::dohvati_raspored_igraca($_SESSION['id']);
                    $message = sprintf("raspored_igraca: igrac[0] = %s, igrac[1] = %s, igrac[2] = %s, igrac[3] = %s", $raspored[0], $raspored[1], $raspored[2], $raspored[3]);
                    echo json_encode(new Message($raspored, $message));
                    return;
                }
            }
        }
        $igra->dodaj_igraca($username, $tim);
        $raspored = Lobby::dohvati_raspored_igraca($_SESSION['id']);
        $message = sprintf("raspored_igraca: igrac[0] = %s, igrac[1] = %s, igrac[2] = %s, igrac[3] = %s", $raspored[0], $raspored[1], $raspored[2], $raspored[3]);
        echo json_encode(new Message($raspored, $message));
        return;
    }

    public function setTeam0(){
        $_POST['tim'] = 0;
        $this->setTeam();
    }

    public function setTeam1(){
        $_POST['tim'] = 1;
        $this->setTeam();
    }

    public function getPublicGames()
    {
        $public_games = Lobby::getPublicGames();
        $message = sprintf("dobili igre");
        echo json_encode(new Message($public_games, $message));
    }

    //long pooling function
    public function awaitPublicGames()
    {
        $old_public_games = Lobby::getPublicGames();
        $change = false;
        while(true) {
            $new_public_games = Lobby::getPublicGames();
            if(count($new_public_games) != count($old_public_games)) $change = true;
            if($change){
                $message = sprintf("imamo novu igru!");
                echo json_encode(new Message($new_public_games, $message));
                return;
            }
            usleep(10000);
        }
    }
}